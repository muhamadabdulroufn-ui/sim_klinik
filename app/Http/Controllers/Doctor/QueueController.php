<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    public function index(): View
    {
        $status = request('status');
        abort_if($status && ! in_array($status, ['menunggu', 'diperiksa', 'selesai'], true), 422);

        return view('doctor.queues.index', [
            'queues' => Queue::query()
                ->with(['patient', 'doctor'])
                ->whereDate('date', request('date', today()->toDateString()))
                ->where(function ($query): void {
                    $query->whereNull('doctor_id')->orWhere('doctor_id', auth()->id());
                })
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when(request('q'), fn ($query, $search) => $query->whereHas('patient', fn ($patient) => $patient
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('medical_record_number', 'like', "%{$search}%")))
                ->orderByRaw("CASE status WHEN 'menunggu' THEN 1 WHEN 'diperiksa' THEN 2 ELSE 3 END")
                ->orderBy('created_at')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function call(Queue $queue): RedirectResponse
    {
        DB::transaction(function () use ($queue): void {
            $lockedQueue = Queue::query()->whereKey($queue->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedQueue->status === 'menunggu', 409, 'Antrean ini sudah dipanggil.');
            abort_unless($lockedQueue->doctor_id === null || $lockedQueue->doctor_id === auth()->id(), 403);

            $lockedQueue->update(['doctor_id' => auth()->id(), 'status' => 'diperiksa']);
        });

        return redirect()->route('doctor.queues.exam', $queue)->with('toast', "Pasien {$queue->number} dipanggil.");
    }

    public function exam(Queue $queue): View
    {
        abort_unless($queue->doctor_id === auth()->id() && $queue->status === 'diperiksa', 403);

        return view('doctor.queues.exam', [
            'queue' => $queue->load(['patient', 'medicalRecord']),
            'history' => $queue->patient->medicalRecordsAsPatient()->with('doctor')->latest()->limit(5)->get(),
        ]);
    }
}
