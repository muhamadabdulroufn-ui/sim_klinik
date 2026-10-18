<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQueueRequest;
use App\Models\Queue;
use App\Models\MedicalRecord;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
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
}
