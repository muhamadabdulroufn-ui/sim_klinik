<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Screening;
use App\Support\ConsultationPdfBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->input('from');
        $dateTo = $request->input('to');

        $consultationQuery = Consultation::with(['patient', 'repliedBy'])->latest();
        $screeningQuery = Screening::query();

        if ($dateFrom) {
            $consultationQuery->whereDate('created_at', '>=', $dateFrom);
            $screeningQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $consultationQuery->whereDate('created_at', '<=', $dateTo);
            $screeningQuery->whereDate('created_at', '<=', $dateTo);
        }

        $repliedConsultations = (clone $consultationQuery)
            ->whereNotNull('replied_at')
            ->get(['id', 'created_at', 'replied_at']);

        $responseSummary = $this->summarizeResponseTimes($repliedConsultations);

        return view('doctor.reports.index', [
            'consultations' => $consultationQuery->take(50)->get(),
            'consultationCount' => (clone $consultationQuery)->count(),
            'ongoingCount' => (clone $consultationQuery)->where('status', Consultation::STATUS_ONGOING)->count(),
            'completedCount' => (clone $consultationQuery)->where('status', Consultation::STATUS_COMPLETED)->count(),
            'repliedCount' => $responseSummary['replied_count'],
            'averageResponseDuration' => $responseSummary['average_formatted'],
            'screeningCount' => (clone $screeningQuery)->count(),
            'screeningWaitingCount' => (clone $screeningQuery)->where('status', Screening::STATUS_WAITING)->count(),
            'screeningCompletedCount' => (clone $screeningQuery)->where('status', Screening::STATUS_COMPLETED)->count(),
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function replyConsultation(Request $request, Consultation $consultation): JsonResponse|RedirectResponse
    {
        if ($consultation->replied_at === null) {
            $consultation->update([
                'replied_by' => $request->user()->id,
                'replied_at' => now(),
            ]);
            $consultation->refresh();
        }

        $waUrl = $consultation->patientWhatsappUrl();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'wa_url' => $waUrl,
                'replied_at' => $consultation->replied_at?->format('d M Y, H:i'),
                'response_duration' => $consultation->formattedResponseDuration(),
            ]);
        }

        if ($waUrl) {
            return redirect()->away($waUrl);
        }

        return back()->with('status', 'Waktu balas dokter berhasil dicatat.');
    }

    public function updateConsultationStatus(Request $request, Consultation $consultation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . Consultation::STATUS_ONGOING . ',' . Consultation::STATUS_COMPLETED],
        ]);

        $attributes = ['status' => $validated['status']];

        if ($validated['status'] === Consultation::STATUS_COMPLETED && $consultation->replied_at === null) {
            $attributes['replied_by'] = $request->user()->id;
            $attributes['replied_at'] = now();
        }

        $consultation->update($attributes);

        return back()->with('status', $validated['status'] === Consultation::STATUS_COMPLETED
            ? 'Sesi konsultasi ditandai selesai.'
            : 'Status diubah menjadi masih konsultasi.');
    }

    public function export(Request $request, ConsultationPdfBuilder $pdfBuilder): Response
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $query = Consultation::with(['patient', 'repliedBy'])->latest();
        $screeningQuery = Screening::query();

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
            $screeningQuery->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
            $screeningQuery->whereDate('created_at', '<=', $to);
        }

        $items = $query->get();
        $total = $items->count();
        $completed = $items->where('status', Consultation::STATUS_COMPLETED)->count();
        $ongoing = $items->where('status', Consultation::STATUS_ONGOING)->count();
        $completionRate = $total > 0 ? round(($completed / $total) * 100, 1) . '%' : '0%';
        $periodLabel = ($from || $to) ? (($from ?: 'Awal') . ' s/d ' . ($to ?: 'Sekarang')) : 'Semua Periode';
        $responseSummary = $this->summarizeResponseTimes($items->whereNotNull('replied_at'));

        $pdfBinary = $pdfBuilder->build($items, [
            'period' => $periodLabel,
            'doctor' => auth()->user()?->name ?? 'Dokter Klinik',
            'exported_at' => now()->format('d/m/Y H:i') . ' WIB',
            'total' => $total,
            'completed' => $completed,
            'ongoing' => $ongoing,
            'rate' => $completionRate,
            'avg_response' => $responseSummary['average_formatted'],
            'screening_count' => $screeningQuery->count(),
        ]);

        $fileName = 'laporan_konsultasi_' . now()->format('Ymd_His') . '.pdf';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Content-Length' => strlen($pdfBinary),
        ]);
    }

    /**
     * @param  Collection<int, Consultation>  $repliedConsultations
     * @return array{replied_count: int, average_formatted: string}
     */
    private function summarizeResponseTimes(Collection $repliedConsultations): array
    {
        $durations = $repliedConsultations
            ->map(fn (Consultation $consultation): ?int => $consultation->responseDurationSeconds())
            ->filter(fn (?int $seconds): bool => $seconds !== null)
            ->values();

        if ($durations->isEmpty()) {
            return [
                'replied_count' => 0,
                'average_formatted' => '-',
            ];
        }

        $avgSeconds = (int) round($durations->avg());

        return [
            'replied_count' => $durations->count(),
            'average_formatted' => Consultation::formatDuration($avgSeconds),
        ];
    }
}
