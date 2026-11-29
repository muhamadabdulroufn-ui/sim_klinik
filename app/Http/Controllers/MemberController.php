<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\MedicalRecord;
use App\Models\Review;
use App\Models\Screening;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(): View
    {
        $rawWa = preg_replace('/\D+/', '', (string) Setting::get('whatsapp_number', ''));
        $whatsappNumber = ($rawWa !== '' && $rawWa !== '6281234567890') ? $rawWa : '6282141190600';

        return view('member.dashboard', [
            'recentScreenings' => Screening::query()->where('patient_id', auth()->id())->latest()->limit(10)->get(),
            'consultations' => Consultation::query()->where('patient_id', auth()->id())->latest()->limit(10)->get(),
            'reviews' => Review::query()->where('patient_id', auth()->id())->latest()->get(),
            'whatsappNumber' => $whatsappNumber,
        ]);
    }

    public function screening(): View
    {
        $rawWa = preg_replace('/\D+/', '', (string) Setting::get('whatsapp_number', ''));
        $whatsappNumber = ($rawWa !== '' && $rawWa !== '6281234567890') ? $rawWa : '6282141190600';
        $recentScreenings = Screening::query()
            ->where('patient_id', auth()->id())
            ->latest()
            ->limit(5)
            ->get();

        return view('member.screening', compact('whatsappNumber', 'recentScreenings'));
    }

    public function storeScreening(Request $request)
    {
        $rawAnswers = $request->input('answers', '[]');
        $answers = is_array($rawAnswers) ? $rawAnswers : json_decode((string) $rawAnswers, true);
        $isEmergency = (bool) $request->boolean('is_emergency')
            || (is_array($answers) && in_array('yes', $answers, true));

        $screening = Screening::create([
            'patient_id' => $request->user()?->id,
            'is_emergency' => $isEmergency,
            'answers' => $answers ?? [],
            'recommendation' => $request->input('recommendation') ?: ($isEmergency
                ? 'Kondisi gawat darurat terindikasi. Segera menuju IGD terdekat atau hubungi 119.'
                : 'Tidak terindikasi darurat. Silakan melanjutkan konsultasi atau kunjungan klinik.'),
            'ip_address' => $request->ip(),
            'session_id' => session()->getId(),
        ]);

        session(['screening_completed' => true]);

        if ($request->expectsJson()) {
            return response()->json(['id' => $screening->id, 'is_emergency' => $isEmergency], 201);
        }

        if ($isEmergency) {
            return redirect()->route('member.dashboard')->with('toast', 'Hasil skrining: Mohon segera menuju IGD jika kondisi darurat.');
        }

        return redirect()->route('member.dashboard')->with('toast', 'Skrining berhasil disimpan.');
    }

    public function consultation(): View
    {
        $whatsappNumber = Setting::get('whatsapp_number', '6281234567890');
        $consultations = Consultation::query()
            ->where('patient_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get();

        return view('member.consultation', compact('whatsappNumber', 'consultations'));
    }

    public function storeConsultation(Request $request)
    {
        $validated = $request->validate([
            'complaint' => ['required', 'string', 'max:2000'],
            'duration' => ['nullable', 'string', 'max:60'],
            'whatsapp_url' => ['nullable', 'string', 'max:4000'],
        ]);

        $consultation = Consultation::create([
            'patient_id' => $request->user()->id,
            'complaint' => $validated['complaint'],
            'duration' => $validated['duration'] ?? null,
            'whatsapp_url' => $validated['whatsapp_url'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['id' => $consultation->id], 201);
        }

        return back()->with('toast', 'Riwayat konsultasi berhasil disimpan.');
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

        if ($request->input('redirect_to') === 'dashboard') {
            return redirect()->route('member.dashboard', ['tab' => 'reviews'])->with('toast', 'Terima kasih! Ulasan Anda berhasil dikirim.');
        }

        return redirect()->route('member.reviews')->with('toast', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
}
