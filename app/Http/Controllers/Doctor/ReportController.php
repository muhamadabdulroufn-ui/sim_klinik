<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Support\ConsultationPdfBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->input('from');
        $dateTo = $request->input('to');

        $consultationQuery = Consultation::with('patient')->latest();

        if ($dateFrom) {
            $consultationQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $consultationQuery->whereDate('created_at', '<=', $dateTo);
        }

        return view('doctor.reports.index', [
            'consultations' => $consultationQuery->take(50)->get(),
            'consultationCount' => (clone $consultationQuery)->count(),
            'ongoingCount' => (clone $consultationQuery)->where('status', Consultation::STATUS_ONGOING)->count(),
            'completedCount' => (clone $consultationQuery)->where('status', Consultation::STATUS_COMPLETED)->count(),
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function updateConsultationStatus(Request $request, Consultation $consultation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . Consultation::STATUS_ONGOING . ',' . Consultation::STATUS_COMPLETED],
        ]);

        $consultation->update(['status' => $validated['status']]);

        return back()->with('status', $validated['status'] === Consultation::STATUS_COMPLETED
            ? 'Sesi konsultasi ditandai selesai.'
            : 'Status diubah menjadi masih konsultasi.');
    }

    public function export(Request $request, ConsultationPdfBuilder $pdfBuilder): Response
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $query = Consultation::with('patient')->latest();
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $items = $query->get();
        $total = $items->count();
        $completed = $items->where('status', Consultation::STATUS_COMPLETED)->count();
        $ongoing = $items->where('status', Consultation::STATUS_ONGOING)->count();
        $completionRate = $total > 0 ? round(($completed / $total) * 100, 1) . '%' : '0%';
        $periodLabel = ($from || $to) ? (($from ?: 'Awal') . ' s/d ' . ($to ?: 'Sekarang')) : 'Semua Periode';

        $pdfBinary = $pdfBuilder->build($items, [
            'period' => $periodLabel,
            'doctor' => auth()->user()?->name ?? 'Dokter Klinik',
            'exported_at' => now()->format('d/m/Y H:i') . ' WIB',
            'total' => $total,
            'completed' => $completed,
            'ongoing' => $ongoing,
            'rate' => $completionRate,
        ]);

        $fileName = 'laporan_konsultasi_' . now()->format('Ymd_His') . '.pdf';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Content-Length' => strlen($pdfBinary),
        ]);
    }
}
