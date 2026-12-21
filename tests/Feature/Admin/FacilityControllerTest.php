<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacilityControllerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_manage_facilities_shown_on_landing_page(): void
    {
        $admin = User::query()->where('email', 'admin@klik.unusa.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSeeText('Tambah fasilitas');

        $response = $this->post(route('admin.facilities.store'), [
            'name' => 'Ruang konsultasi baru',
            'name_en' => 'New consultation room',
            'sort_order' => 10,
        ]);

        $response->assertRedirect(route('admin.facilities.index'));
        $facility = Facility::query()->where('name', 'Ruang konsultasi baru')->firstOrFail();

        $this->assertDatabaseHas('facilities', [
            'id' => $facility->id,
            'name_en' => 'New consultation room',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Ruang konsultasi baru');

        $response = $this->put(route('admin.facilities.update', $facility), [
            'name' => 'Ruang konsultasi diperbarui',
            'name_en' => 'Updated consultation room',
            'sort_order' => 1,
        ]);

        $response->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseHas('facilities', [
            'id' => $facility->id,
            'name' => 'Ruang konsultasi diperbarui',
        ]);

        $response = $this->delete(route('admin.facilities.destroy', $facility));

        $response->assertRedirect();
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_doctor_cannot_open_facility_management(): void
    {
        $doctor = User::query()->where('email', 'dokter@klik.unusa.ac.id')->firstOrFail();

        $this->actingAs($doctor)
            ->get(route('admin.facilities.index'))
            ->assertForbidden();
    }

    public function test_admin_can_upload_replace_and_remove_facility_images(): void
    {
        Storage::fake('public');
        $admin = User::query()->where('email', 'admin@klik.unusa.ac.id')->firstOrFail();
        $facility = Facility::query()->create([
            'name' => 'Ruang tindakan bergambar',
            'sort_order' => 10,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.facilities.update', $facility), [
            'name' => $facility->name,
            'name_en' => '',
            'sort_order' => 10,
            'image' => UploadedFile::fake()->image('facility.jpg', 800, 600),
        ]);

        $response->assertRedirect();
        $facility->refresh();
        $imagePath = $facility->image_path;
        $this->assertNotNull($imagePath);
        Storage::disk('public')->assertExists($imagePath);
        $imageDimensions = getimagesizefromstring(Storage::disk('public')->get($imagePath));
        $this->assertSame(800, $imageDimensions[0]);
        $this->assertSame(450, $imageDimensions[1]);

        $this->post(route('admin.facilities.store'), [
            'name' => 'Ruang konsultasi bergambar',
            'sort_order' => 11,
            'image' => UploadedFile::fake()->image('consultation.jpg', 600, 800),
        ])->assertRedirect();
        $secondFacility = Facility::query()->where('name', 'Ruang konsultasi bergambar')->firstOrFail();
        $secondImagePath = $secondFacility->image_path;
        $this->assertNotNull($secondImagePath);
        $this->assertNotSame($imagePath, $secondImagePath);
        Storage::disk('public')->assertExists($secondImagePath);
        $secondImageDimensions = getimagesizefromstring(Storage::disk('public')->get($secondImagePath));
        $this->assertSame(0, $secondImageDimensions[0] * 9 - $secondImageDimensions[1] * 16);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($imagePath))
            ->assertSee(Storage::disk('public')->url($secondImagePath))
            ->assertSeeText('Ruang tindakan bergambar')
            ->assertSeeText('Ruang konsultasi bergambar')
            ->assertDontSee('images.unsplash.com/photo-1519494026892-80bbd2d6fd0d');

        $response = $this->put(route('admin.facilities.update', $facility), [
            'name' => $facility->name,
            'name_en' => '',
            'sort_order' => 10,
            'image' => UploadedFile::fake()->image('replacement.jpg', 1200, 800),
        ]);

        $response->assertRedirect();
        Storage::disk('public')->assertMissing($imagePath);
        $facility->refresh();
        $replacementPath = $facility->image_path;
        $this->assertNotNull($replacementPath);
        Storage::disk('public')->assertExists($replacementPath);
        $replacementDimensions = getimagesizefromstring(Storage::disk('public')->get($replacementPath));
        $this->assertSame(1200, $replacementDimensions[0]);
        $this->assertSame(675, $replacementDimensions[1]);

        $response = $this->put(route('admin.facilities.update', $facility), [
            'name' => $facility->name,
            'name_en' => '',
            'sort_order' => 10,
            'remove_image' => '1',
        ]);

        $response->assertRedirect();
        Storage::disk('public')->assertMissing($replacementPath);
        Storage::disk('public')->assertExists($secondImagePath);
        $this->assertDatabaseHas('facilities', [
            'id' => $facility->id,
            'image_path' => null,
        ]);
    }

    public function test_deleting_a_facility_removes_its_image(): void
    {
        Storage::fake('public');
        $admin = User::query()->where('email', 'admin@klik.unusa.ac.id')->firstOrFail();
        $facility = Facility::query()->create([
            'name' => 'Ruang gambar untuk dihapus',
            'image_path' => UploadedFile::fake()->image('facility.jpg')->store('clinic/facilities', 'public'),
            'sort_order' => 10,
        ]);
        $imagePath = $facility->image_path;

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect();

        Storage::disk('public')->assertMissing($imagePath);
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_facility_form_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $admin = User::query()->where('email', 'admin@klik.unusa.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Ruang invalid',
                'sort_order' => 1,
                'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('facilities', ['name' => 'Ruang invalid']);
    }
}
