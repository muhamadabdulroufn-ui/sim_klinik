<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::query()->orderBy('sort_order')->orderBy('id')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => new Facility()]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'name_en', 'sort_order']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request->file('image'));
        }

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('toast', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'name_en', 'sort_order']);
        $oldImagePath = $facility->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request->file('image'));
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $facility->update($data);

        if ($oldImagePath && $oldImagePath !== $facility->image_path) {
            $this->deleteImage($oldImagePath);
        }

        return redirect()->route('admin.facilities.index')->with('toast', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $imagePath = $facility->image_path;
        $facility->delete();

        if ($imagePath) {
            $this->deleteImage($imagePath);
        }

        return back()->with('toast', 'Fasilitas berhasil dihapus.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $source = imagecreatefromstring($image->get());

        if ($source === false) {
            throw new RuntimeException('Gambar fasilitas tidak dapat diproses.');
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $targetRatio = 16 / 9;

        if ($sourceWidth / $sourceHeight > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) floor($sourceHeight * $targetRatio);
            $cropX = (int) floor(($sourceWidth - $cropWidth) / 2);
            $cropY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) floor($sourceWidth / $targetRatio);
            $cropX = 0;
            $cropY = (int) floor(($sourceHeight - $cropHeight) / 2);
        }

        $cropped = imagecrop($source, [
            'x' => $cropX,
            'y' => $cropY,
            'width' => $cropWidth,
            'height' => $cropHeight,
        ]);
        imagedestroy($source);

        if ($cropped === false) {
            throw new RuntimeException('Gambar fasilitas gagal dipotong ke rasio 16:9.');
        }

        $outputScale = max(1, min(80, (int) floor(min($cropWidth / 16, $cropHeight / 9))));
        $outputWidth = $outputScale * 16;
        $outputHeight = $outputScale * 9;
        $jpegImage = imagecreatetruecolor($outputWidth, $outputHeight);
        $white = imagecolorallocate($jpegImage, 255, 255, 255);
        imagefill($jpegImage, 0, 0, $white);
        imagecopyresampled($jpegImage, $cropped, 0, 0, 0, 0, $outputWidth, $outputHeight, $cropWidth, $cropHeight);
        imagedestroy($cropped);

        ob_start();
        $encoded = imagejpeg($jpegImage, null, 88);
        $contents = ob_get_clean();
        imagedestroy($jpegImage);

        if (! $encoded || $contents === false) {
            throw new RuntimeException('Gambar fasilitas gagal dikonversi.');
        }

        $path = 'clinic/facilities/'.Str::random(40).'.jpg';

        if (! Storage::disk('public')->put($path, $contents)) {
            throw new RuntimeException('Gambar fasilitas gagal disimpan.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        if (Storage::disk('public')->exists($path) && ! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gambar fasilitas tidak dapat dihapus dari penyimpanan.');
        }
    }
}
