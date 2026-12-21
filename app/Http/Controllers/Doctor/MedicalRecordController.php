<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveMedicalRecordRequest;
use App\Models\MedicalRecord;
use App\Models\Queue;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    public function index(): View
    {
        return view('doctor.records.index', [
            'records' => MedicalRecord::query()
                ->with(['patient', 'doctor'])
                ->where('doctor_id', auth()->id())
                ->when(request('q'), fn ($query, $search) => $query->whereHas('patient', fn ($patient) => $patient
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('medical_record_number', 'like', "%{$search}%")))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function store(SaveMedicalRecordRequest $request, Queue $queue): RedirectResponse
    {
        abort_unless($queue->doctor_id === $request->user()->id && $queue->status === 'diperiksa', 403);

        DB::transaction(function () use ($request, $queue): void {
            $data = $request->validated();
            MedicalRecord::query()->updateOrCreate(
                ['queue_id' => $queue->id],
                [
                    'patient_id' => $queue->patient_id,
                    'doctor_id' => $request->user()->id,
                    'complaint' => $queue->complaint,
                    'vitals' => [
                        'blood_pressure' => $data['blood_pressure'] ?? null,
                        'pulse' => $data['pulse'] ?? null,
                        'temperature' => $data['temperature'] ?? null,
                        'weight' => $data['weight'] ?? null,
                    ],
                    'diagnosis' => $data['diagnosis'],
                    'therapy' => $data['therapy'],
                    'note' => $data['note'] ?? null,
                ],
            );
            $queue->update(['status' => 'selesai']);
        });

        return redirect()->route('doctor.records.index')->with('toast', 'Rekam medis tersimpan dan antrean selesai.');
    }
}
