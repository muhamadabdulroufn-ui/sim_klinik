<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\MedicalRecord;
use App\Models\Review;
use App\Models\Screening;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(): View
    {
        $rawWa = preg_replace('/\D+/', '', (string) Setting::get('whatsapp_number', ''));
        $whatsappNumber = ($rawWa !== '' && $rawWa !== '6281234567890') ? $rawWa : '6282141190600';

        return view('member.dashboard', [
            'records' => MedicalRecord::query()->with('doctor')->where('patient_id', auth()->id())->latest()->limit(10)->get(),
            'latestScreening' => Screening::query()->where('patient_id', auth()->id())->latest()->first(),
            'screeningCount' => Screening::query()->where('patient_id', auth()->id())->count(),
        ]);
    }

    public function profile(): View
    {
        return view('member.profile', [
            'user' => auth()->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
            'nik' => ['nullable', 'digits:16'],
            'bpjs' => ['nullable', 'string', 'max:30'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
        ]);

        $request->user()->update($validated);

        return redirect()->route('member.profile')->with('toast', 'Profil identitas Anda berhasil diperbarui.');
    }

    public function screening(): View
    {
        $whatsappNumber = Setting::get('whatsapp_number', '6281234567890');

        return view('member.screening', compact('whatsappNumber'));
    }

    public function storeScreening(Request $request): JsonResponse|RedirectResponse
    {
        $patientType = $request->input('patient_type', 'self') === 'other' ? 'other' : 'self';

        $rules = [
            'complaint_note' => ['required', 'string', 'max:2000'],
            'duration' => ['nullable', 'string', 'max:100'],
        ];

        if ($patientType === 'other') {
            $rules['other_name'] = ['required', 'string', 'max:255'];
            $rules['other_nik'] = ['required', 'digits:16'];
            $rules['other_birth_date'] = ['required', 'date', 'before_or_equal:today'];
            $rules['other_gender'] = ['required', Rule::in(['Laki-laki', 'Perempuan'])];
        }

        $validated = $request->validate($rules, [
            'complaint_note.required' => 'Keluhan wajib diisi sebelum melanjutkan skrining.',
            'other_nik.digits' => 'NIK pasien harus terdiri dari tepat 16 digit angka.',
        ]);

        $user = $request->user();
        $complaintNote = trim($validated['complaint_note']);
        $duration = trim((string) ($validated['duration'] ?? ''));

        if ($patientType === 'other') {
            $patientName = trim($validated['other_name']);
            $patientNik = trim($validated['other_nik']);
            $birthYear = (int) date('Y', strtotime($validated['other_birth_date']));
            $patientAge = max(0, now()->year - $birthYear);
            $patientGender = $validated['other_gender'];
            $patientBpjs = strcasecmp($patientName, trim($user->name)) === 0 ? $user->bpjs : null;
            $patientPhone = $user->phone;
        } else {
            $patientName = $user->name;
            $patientNik = $user->nik;
            $patientAge = $user->birth_date ? (now()->year - $user->birth_date->year) : null;
            $patientGender = match (strtolower((string) $user->gender)) {
                'l', 'laki-laki' => 'Laki-laki',
                'p', 'perempuan' => 'Perempuan',
                default => $user->gender ? ucfirst($user->gender) : null,
            };
            $patientBpjs = $user->bpjs;
            $patientPhone = $user->phone;
        }

        $recommendation = "Keluhan: {$complaintNote}";
        if ($duration !== '') {
            $recommendation .= " (Durasi: {$duration})";
        }
        $recommendation = Str::limit($recommendation, 252, '...');

        Screening::create([
            'patient_id' => $user?->id,
            'is_emergency' => false,
            'status' => Screening::STATUS_WAITING,
            'answers' => [
                'patient_type' => $patientType,
                'patient_name' => $patientName,
                'patient_nik' => $patientNik,
                'patient_gender' => $patientGender,
                'patient_age' => $patientAge,
                'patient_bpjs' => $patientBpjs,
                'patient_phone' => $patientPhone,
                'complaint' => $complaintNote,
                'duration' => $duration !== '' ? $duration : null,
            ],
            'recommendation' => $recommendation,
            'ip_address' => $request->ip(),
            'session_id' => session()->getId(),
        ]);

        session(['screening_completed' => true]);

        $targetRoute = $request->boolean('from_modal') ? 'member.dashboard' : 'member.screening.history';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Keluhan skrining berhasil disimpan ke riwayat Anda.',
                'redirect_url' => route($targetRoute),
            ]);
        }

        return redirect()->route($targetRoute)->with('toast', 'Keluhan skrining berhasil disimpan ke riwayat Anda.');
    }

    public function screeningHistory(Request $request): View
    {
        $filters = [
            'from' => $request->input('from'),
            'to' => $request->input('to'),
            'status' => $request->input('status'),
            'q' => trim((string) $request->input('q', '')),
        ];

        $query = Screening::query()
            ->with('repliedBy')
            ->where('patient_id', auth()->id());

        if (! empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        if (in_array($filters['status'], [Screening::STATUS_WAITING, Screening::STATUS_REPLYING, Screening::STATUS_COMPLETED], true)) {
            $query->where('status', $filters['status']);
        }

        if ($filters['q'] !== '') {
            $search = $filters['q'];
            $query->where(function ($q) use ($search): void {
                $q->where('recommendation', 'like', "%{$search}%")
                    ->orWhere('answers', 'like', "%{$search}%");
            });
        }

        $allowedPerPage = [10, 25, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $screenings = $query->latest()->paginate($perPage)->withQueryString();

        $whatsappNumber = Setting::get('whatsapp_number', '6281234567890');

        return view('member.screening-history', compact('screenings', 'whatsappNumber', 'filters', 'perPage', 'allowedPerPage'));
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
