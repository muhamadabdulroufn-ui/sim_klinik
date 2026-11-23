<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQueueRequest;
use App\Models\MedicalRecord;
use App\Models\Queue;
use App\Models\Review;
use App\Models\Screening;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('member.dashboard', [
            'queues' => auth()->user()->patientQueues()->with('doctor')->latest('date')->latest('id')->limit(10)->get(),
            'records' => MedicalRecord::query()->with('doctor')->where('patient_id', auth()->id())->latest()->limit(10)->get(),
        ]);
    }

    public function storeQueue(StoreQueueRequest $request): RedirectResponse
    {
        $queue = DB::transaction(function () use ($request): Queue {
            $queue = Queue::create([
                'patient_id' => $request->user()->id,
                'number' => 'A'.Str::upper(Str::random(8)),
                'complaint' => $request->validated('complaint'),
                'payer' => $request->validated('payer'),
                'status' => 'menunggu',
                'date' => $request->validated('date'),
            ]);
            $queue->update(['number' => 'A'.str_pad((string) $queue->id, 6, '0', STR_PAD_LEFT)]);

            return $queue;
        });

        return redirect()->route('member.dashboard')->with('toast', "Pendaftaran berhasil. Nomor antrean Anda {$queue->number}.");
    }

    public function screening(): View
    {
        return view('member.screening');
    }

    public function storeScreening(Request $request): RedirectResponse
    {
        $answers = json_decode($request->input('answers', '[]'), true);
        $isEmergency = is_array($answers) && in_array('yes', $answers, true);

        Screening::create([
            'patient_id' => $request->user()?->id,
            'is_emergency' => $isEmergency,
            'answers' => $answers,
            'recommendation' => $isEmergency
                ? 'Kondisi gawat darurat terindikasi. Segera menuju IGD terdekat atau hubungi 119.'
                : 'Tidak terindikasi darurat. Silakan melanjutkan konsultasi atau kunjungan klinik.',
            'ip_address' => $request->ip(),
            'session_id' => session()->getId(),
        ]);

        session(['screening_completed' => true]);

        if ($isEmergency) {
            return redirect()->route('member.dashboard')->with('toast', 'Hasil skrining: Mohon segera menuju IGD jika kondisi darurat.');
        }

        return redirect()->route('member.dashboard')->with('toast', 'Skrining berhasil disimpan.');
    }

    public function consultation(): View
    {
        $whatsappNumber = Setting::get('whatsapp_number', '6281234567890');

        return view('member.consultation', compact('whatsappNumber'));
    }

    public function reviews(): View
    {
        $reviews = Review::query()
            ->where('patient_id', auth()->id())
            ->latest()
            ->get();

        return view('member.reviews', compact('reviews'));
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'staff_friendliness' => ['nullable', 'integer', 'min:1', 'max:5'],
            'cleanliness' => ['nullable', 'integer', 'min:1', 'max:5'],
            'wait_time' => ['nullable', 'integer', 'min:1', 'max:5'],
            'doctor_quality' => ['nullable', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        Review::create([
            'patient_id' => $request->user()->id,
            'rating' => $validated['rating'],
            'staff_friendliness' => $validated['staff_friendliness'] ?? null,
            'cleanliness' => $validated['cleanliness'] ?? null,
            'wait_time' => $validated['wait_time'] ?? null,
            'doctor_quality' => $validated['doctor_quality'] ?? null,
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()->route('member.reviews')->with('toast', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
}
