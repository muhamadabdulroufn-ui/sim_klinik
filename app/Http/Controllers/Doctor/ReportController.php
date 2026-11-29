<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Screening;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->input('from');
        $dateTo = $request->input('to');

        $screeningQuery = Screening::with('patient')->latest();
        $recordQuery = MedicalRecord::with('patient', 'doctor')->latest();

        if ($dateFrom) {
            $screeningQuery->whereDate('created_at', '>=', $dateFrom);
            $recordQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $screeningQuery->whereDate('created_at', '<=', $dateTo);
            $recordQuery->whereDate('created_at', '<=', $dateTo);
        }

        return view('doctor.reports.index', [
            'screenings' => $screeningQuery->take(50)->get(),
            'screeningCount' => $screeningQuery->count(),
            'records' => $recordQuery->take(50)->get(),
            'recordCount' => $recordQuery->count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $type = $request->input('type', 'screening');
        $from = $request->input('from');
        $to = $request->input('to');
        $fileName = "laporan_{$type}_" . now()->format('Ymd_His') . ".csv";

        return response()->streamDownload(function () use ($type, $from, $to) {
            $handle = fopen('php://output', 'w');
            // Add UTF-8 BOM
            fputs($handle, "\xEF\xBB\xBF");

            if ($type === 'screening') {
                fputcsv($handle, ['ID', 'Tanggal', 'Nama Pasien', 'NIK', 'Status', 'Arahan Rekomendasi']);
                $query = Screening::with('patient')->latest();
                if ($from) $query->whereDate('created_at', '>=', $from);
                if ($to) $query->whereDate('created_at', '<=', $to);

                foreach ($query->lazy() as $item) {
                    fputcsv($handle, [
                        $item->id,
                        $item->created_at->format('Y-m-d H:i'),
                        $item->patient?->name ?? 'Anonim',
                        $item->patient?->nik ?? '-',
                        $item->is_emergency ? 'Darurat (IGD)' : 'Normal',
                        $item->recommendation ?? '-',
                    ]);
                }
            } else {
                fputcsv($handle, ['ID', 'Tanggal', 'Nama Pasien', 'Dokter', 'Diagnosis', 'Terapi', 'Catatan']);
                $query = MedicalRecord::with('patient', 'doctor')->latest();
                if ($from) $query->whereDate('created_at', '>=', $from);
                if ($to) $query->whereDate('created_at', '<=', $to);

                foreach ($query->lazy() as $item) {
                    fputcsv($handle, [
                        $item->id,
                        $item->created_at->format('Y-m-d H:i'),
                        $item->patient?->name ?? 'Pasien dihapus',
                        $item->doctor?->name ?? '-',
                        $item->diagnosis ?? '-',
                        $item->therapy ?? '-',
                        $item->note ?? '-',
                    ]);
                }
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
