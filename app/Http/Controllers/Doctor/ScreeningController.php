<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Screening;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class ScreeningController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $allowedPerPage = [10, 25, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $filteredBaseQuery = $this->filteredQuery($filters);
        $screenings = (clone $filteredBaseQuery)->latest()->paginate($perPage)->withQueryString();

        $screeningCount = (clone $filteredBaseQuery)->count();
        $waitingCount = (clone $filteredBaseQuery)->where('status', Screening::STATUS_WAITING)->count();
        $replyingCount = (clone $filteredBaseQuery)->where('status', Screening::STATUS_REPLYING)->count();
        $completedCount = (clone $filteredBaseQuery)->where('status', Screening::STATUS_COMPLETED)->count();

        $repliedDurations = (clone $filteredBaseQuery)
            ->whereNotNull('replied_at')
            ->get(['id', 'created_at', 'replied_at'])
            ->map(fn (Screening $s): ?int => $s->responseDurationSeconds())
            ->filter(fn (?int $sec): bool => $sec !== null);

        $repliedCount = $repliedDurations->count();
        $averageResponseDuration = $repliedCount > 0
            ? Consultation::formatDuration((int) round($repliedDurations->avg()))
            : '—';

        return view('doctor.screenings.index', [
            'screenings' => $screenings,
            'filters' => $filters,
            'perPage' => $perPage,
            'allowedPerPage' => $allowedPerPage,
            'screeningCount' => $screeningCount,
            'waitingCount' => $waitingCount,
            'replyingCount' => $replyingCount,
            'completedCount' => $completedCount,
            'repliedCount' => $repliedCount,
            'averageResponseDuration' => $averageResponseDuration,
        ]);
    }

    public function preview(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $rows = $this->formatRows($this->filteredQuery($filters)->latest()->get());

        return view('doctor.screenings.export-preview', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => now(),
            'doctorName' => $request->user()->name,
        ]);
    }

    public function reply(Request $request, Screening $screening): JsonResponse|RedirectResponse
    {
        if ($screening->status === Screening::STATUS_COMPLETED) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Skrining ini sudah berstatus Selesai.',
                ], 422);
            }

            return back()->with('toast', 'Skrining ini sudah berstatus Selesai.');
        }

        $screening->update([
            'status' => Screening::STATUS_REPLYING,
            'replied_by' => $request->user()->id,
            'replied_at' => $screening->replied_at ?? now(),
        ]);

        $waUrl = $screening->doctorWhatsappUrl($request->user()->name);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'status' => $screening->status,
                'status_label' => $screening->statusLabel(),
                'replied_by' => $request->user()->name,
                'replied_at' => $screening->replied_at?->format('d M Y H:i'),
                'wa_url' => $waUrl,
                'message' => 'Status skrining diubah menjadi Sedang Dibalas.',
            ]);
        }

        return redirect()->away($waUrl);
    }

    public function complete(Request $request, Screening $screening): RedirectResponse
    {
        if ($screening->status !== Screening::STATUS_REPLYING) {
            return back()->with('toast', 'Status hanya dapat diubah menjadi Selesai setelah masuk fase Sedang Dibalas.');
        }

        $screening->update([
            'status' => Screening::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        return back()->with('toast', 'Status skrining berhasil diubah menjadi Selesai.');
    }

    public function export(Request $request): Response
    {
        $filters = $this->extractFilters($request);
        $rows = $this->formatRows($this->filteredQuery($filters)->latest()->get());
        $fileName = 'laporan_skrining_' . now()->format('Ymd_His') . '.xls';

        $html = view('doctor.screenings.export-excel', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => now(),
            'doctorName' => $request->user()->name,
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    private function extractFilters(Request $request): array
    {
        return [
            'from' => $request->input('from'),
            'to' => $request->input('to'),
            'status' => $request->input('status'),
            'q' => trim((string) $request->input('q', '')),
        ];
    }

    private function filteredQuery(array $filters): Builder
    {
        $query = Screening::query()->with(['patient', 'repliedBy']);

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
            $query->where(function (Builder $q) use ($search): void {
                $q->where('recommendation', 'like', "%{$search}%")
                    ->orWhere('answers', 'like', "%{$search}%")
                    ->orWhereHas('patient', function (Builder $pq) use ($search): void {
                        $pq->where('name', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        return $query;
    }

    private function formatRows(Collection $screenings): Collection
    {
        return $screenings->values()->map(function (Screening $item, int $index): array {
            $ans = is_array($item->answers) ? $item->answers : [];
            $name = ! empty($ans['patient_name']) ? $ans['patient_name'] : ($item->patient?->name ?? 'Anonim');
            $nik = ! empty($ans['patient_nik']) ? $ans['patient_nik'] : ($item->patient?->nik ?? '—');
            $isOtherPatient = ($ans['patient_type'] ?? 'self') === 'other';
            $bpjs = array_key_exists('patient_bpjs', $ans)
                ? ($ans['patient_bpjs'] ?: '—')
                : ($isOtherPatient ? '—' : ($item->patient?->bpjs ?: '—'));
            $gender = ! empty($ans['patient_gender']) ? $ans['patient_gender'] : match (strtolower((string) $item->patient?->gender)) {
                'l', 'laki-laki' => 'Laki-laki',
                'p', 'perempuan' => 'Perempuan',
                default => '—',
            };
            $age = array_key_exists('patient_age', $ans) && $ans['patient_age'] !== null
                ? $ans['patient_age'] . ' th'
                : ($item->patient?->birth_date ? (now()->year - $item->patient->birth_date->year) . ' th' : '—');
            $phone = $item->normalizedPhone() ?? '—';
            $complaint = $ans['complaint'] ?? null;
            $duration = $ans['duration'] ?? null;

            if ($complaint === null) {
                $rec = (string) $item->recommendation;
                if (preg_match('/\(Durasi:\s*([^)]+)\)/i', $rec, $m)) {
                    $duration = $duration ?: trim($m[1]);
                    $rec = trim(str_replace($m[0], '', $rec));
                }
                $complaint = preg_replace('/^Keluhan:\s*/i', '', $rec);
            }

            return [
                'no' => $index + 1,
                'date' => $item->created_at->format('d M Y'),
                'time' => $item->created_at->format('H:i') . ' WIB',
                'name' => $name,
                'nik' => $nik,
                'bpjs' => $bpjs,
                'gender' => $gender,
                'age' => $age,
                'phone' => $phone,
                'complaint' => $complaint ?: '—',
                'duration' => $duration ?: '—',
                'status' => $item->status,
                'status_label' => $item->statusLabel(),
                'replied_by' => $item->repliedBy ? 'dr. ' . $item->repliedBy->name : '—',
                'replied_at' => $item->replied_at?->format('d M Y H:i') ?? '—',
                'response_duration' => $item->formattedResponseDuration() ?? 'Belum dibalas',
                'completed_at' => $item->completed_at?->format('d M Y H:i') ?? '—',
            ];
        });
    }
}
