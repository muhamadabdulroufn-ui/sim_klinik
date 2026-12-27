<?php

namespace App\Support;

use App\Models\Consultation;
use Illuminate\Support\Collection;

class ConsultationPdfBuilder
{
    private const PAGE_W = 841.89; // A4 Landscape width (pt)
    private const PAGE_H = 595.28; // A4 Landscape height (pt)
    private const MARGIN_X = 35.44;

    /** @var array<int, string> */
    private array $pages = [];

    private int $currentPage = -1;

    /**
     * @param  Collection<int, Consultation>  $items
     * @param  array{period: string, doctor: string, exported_at: string, total: int, completed: int, ongoing: int, rate: string, avg_response?: string, screening_count?: int}  $meta
     */
    public function build(Collection $items, array $meta): string
    {
        $this->pages = [];
        $this->addPage();

        // Header banner
        $this->fillRect(self::MARGIN_X, 28, self::PAGE_W - (self::MARGIN_X * 2), 54, [0.059, 0.541, 0.494]);
        $this->text(self::MARGIN_X + 16, 49, 'KLIK PRATAMA UNUSA', 15, true, [1, 1, 1]);
        $this->text(self::MARGIN_X + 16, 67, 'Laporan Rekapitulasi Konsultasi Pasien', 10, false, [0.88, 0.98, 0.96]);

        $this->textRight(self::PAGE_W - self::MARGIN_X - 16, 48, 'Dicetak: ' . $meta['exported_at'], 9, false, [1, 1, 1]);
        $this->textRight(self::PAGE_W - self::MARGIN_X - 16, 65, 'Dokter: ' . $meta['doctor'] . '  |  Periode: ' . $meta['period'], 9, true, [1, 1, 1]);

        // 5 Summary Cards
        $cardsY = 94;
        $gap = 10;
        $usableW = self::PAGE_W - (self::MARGIN_X * 2);
        $cardW = ($usableW - ($gap * 4)) / 5;

        $summaryCards = [
            ['label' => 'TOTAL KONSULTASI', 'value' => (string) $meta['total'] . ' Pasien', 'bg' => [0.96, 0.97, 0.98], 'border' => [0.82, 0.86, 0.90], 'color' => [0.06, 0.09, 0.16]],
            ['label' => 'SUDAH SELESAI', 'value' => (string) $meta['completed'] . ' Pasien', 'bg' => [0.93, 0.99, 0.95], 'border' => [0.65, 0.91, 0.75], 'color' => [0.09, 0.46, 0.24]],
            ['label' => 'MASIH KONSULTASI', 'value' => (string) $meta['ongoing'] . ' Pasien', 'bg' => [1.0, 0.98, 0.92], 'border' => [0.96, 0.82, 0.48], 'color' => [0.70, 0.33, 0.04]],
            ['label' => 'RATA-RATA BALAS', 'value' => (string) ($meta['avg_response'] ?? '-'), 'bg' => [0.94, 0.99, 0.98], 'border' => [0.60, 0.88, 0.84], 'color' => [0.06, 0.54, 0.49]],
            ['label' => 'PASIEN SKRINING', 'value' => (string) ($meta['screening_count'] ?? 0) . ' Pasien', 'bg' => [0.95, 0.96, 1.0], 'border' => [0.75, 0.78, 0.96], 'color' => [0.26, 0.22, 0.79]],
        ];

        foreach ($summaryCards as $idx => $card) {
            $cx = self::MARGIN_X + ($idx * ($cardW + $gap));
            $this->box($cx, $cardsY, $cardW, 50, $card['bg'], $card['border']);
            $this->text($cx + 10, $cardsY + 18, $card['label'], 7, true, [0.38, 0.45, 0.54]);
            $this->text($cx + 10, $cardsY + 38, $card['value'], 12, true, $card['color']);
        }

        // Table Columns (total = 771 pt)
        $cols = [
            ['label' => 'No', 'w' => 24],
            ['label' => 'Waktu Masuk', 'w' => 74],
            ['label' => 'No. RM / NIK', 'w' => 86],
            ['label' => 'Nama Pasien', 'w' => 106],
            ['label' => 'Usia / JK', 'w' => 54],
            ['label' => 'No. WhatsApp', 'w' => 82],
            ['label' => 'Keluhan & Durasi', 'w' => 155],
            ['label' => 'Waktu Balas', 'w' => 90],
            ['label' => 'Status', 'w' => 100],
        ];

        $cursorY = 158;
        $this->drawTableHeader($cols, $cursorY);
        $cursorY += 24;

        if ($items->isEmpty()) {
            $this->box(self::MARGIN_X, $cursorY, $usableW, 36, [1, 1, 1], [0.86, 0.89, 0.92]);
            $this->text(self::MARGIN_X + 14, $cursorY + 22, 'Belum ada data konsultasi pasien pada periode yang dipilih.', 9, false, [0.4, 0.45, 0.52]);
        } else {
            foreach ($items->values() as $index => $item) {
                $rowH = 32;
                if ($cursorY + $rowH > self::PAGE_H - 46) {
                    $this->addPage();
                    $cursorY = 36;
                    $this->drawTableHeader($cols, $cursorY);
                    $cursorY += 24;
                }

                $bg = ($index % 2 === 1) ? [0.975, 0.985, 0.985] : [1, 1, 1];
                $this->box(self::MARGIN_X, $cursorY, $usableW, $rowH, $bg, [0.88, 0.91, 0.93]);

                $patient = $item->patient;
                $rmOrNik = $patient?->medical_record_number ?: ($patient?->nik ?: '-');
                $age = $patient?->birth_date ? $patient->birth_date->age . ' th' : '-';
                $gender = $patient?->gender === 'perempuan' ? 'P' : ($patient?->gender === 'laki-laki' ? 'L' : '-');
                $complaintRaw = trim(($item->duration ? '[' . $item->duration . '] ' : '') . ($item->complaint ?? '-'));
                $complaintLines = $this->wrapText($complaintRaw, 34, 2);
                $isCompleted = $item->status === Consultation::STATUS_COMPLETED;
                $replyDuration = $item->formattedResponseDuration() ?? 'Belum dibalas';

                $x = self::MARGIN_X;

                // 1. No
                $this->text($x + 6, $cursorY + 19, (string) ($index + 1), 8.5, false, [0.28, 0.33, 0.41]);
                $x += $cols[0]['w'];

                // 2. Waktu Masuk
                $this->text($x + 6, $cursorY + 14, $item->created_at->format('d/m/Y'), 8.5, true, [0.12, 0.16, 0.23]);
                $this->text($x + 6, $cursorY + 25, $item->created_at->format('H:i') . ' WIB', 7.5, false, [0.45, 0.50, 0.58]);
                $x += $cols[1]['w'];

                // 3. No. RM / NIK
                $this->text($x + 6, $cursorY + 19, $this->truncate($rmOrNik, 18), 8, false, [0.20, 0.25, 0.33]);
                $x += $cols[2]['w'];

                // 4. Nama Pasien
                $this->text($x + 6, $cursorY + 19, $this->truncate($patient?->name ?? 'Pasien Anonim', 21), 8.5, true, [0.06, 0.09, 0.16]);
                $x += $cols[3]['w'];

                // 5. Usia / JK
                $this->text($x + 6, $cursorY + 19, "{$age} / {$gender}", 8, false, [0.20, 0.25, 0.33]);
                $x += $cols[4]['w'];

                // 6. No. WhatsApp
                $this->text($x + 6, $cursorY + 19, $this->truncate($patient?->phone ?: '-', 16), 8.5, false, [0.06, 0.45, 0.40]);
                $x += $cols[5]['w'];

                // 7. Keluhan & Durasi
                if (count($complaintLines) === 1) {
                    $this->text($x + 6, $cursorY + 19, $complaintLines[0], 8, false, [0.18, 0.22, 0.28]);
                } else {
                    $this->text($x + 6, $cursorY + 14, $complaintLines[0], 8, false, [0.18, 0.22, 0.28]);
                    $this->text($x + 6, $cursorY + 25, $complaintLines[1], 8, false, [0.18, 0.22, 0.28]);
                }
                $x += $cols[6]['w'];

                // 8. Waktu Balas
                $this->text($x + 6, $cursorY + 19, $this->truncate($replyDuration, 18), 8, true, $item->replied_at ? [0.06, 0.54, 0.49] : [0.45, 0.50, 0.58]);
                $x += $cols[7]['w'];

                // 9. Status Konsultasi badge
                if ($isCompleted) {
                    $this->box($x + 6, $cursorY + 8, 88, 16, [0.86, 0.98, 0.90], [0.53, 0.90, 0.67]);
                    $this->text($x + 12, $cursorY + 19, 'Sesi Selesai', 8, true, [0.08, 0.44, 0.22]);
                } else {
                    $this->box($x + 6, $cursorY + 8, 88, 16, [1.0, 0.95, 0.82], [0.96, 0.78, 0.40]);
                    $this->text($x + 10, $cursorY + 19, 'Masih Konsultasi', 7.5, true, [0.65, 0.30, 0.04]);
                }

                $cursorY += $rowH;
            }
        }

        // Page footers
        $totalPages = count($this->pages);
        for ($i = 0; $i < $totalPages; $i++) {
            $this->currentPage = $i;
            $this->line(self::MARGIN_X, self::PAGE_H - 32, self::PAGE_W - self::MARGIN_X, self::PAGE_H - 32, [0.85, 0.88, 0.91]);
            $this->text(self::MARGIN_X, self::PAGE_H - 18, 'Dokumen Rahasia Medis - KLIK Pratama UNUSA Surabaya', 8, false, [0.45, 0.50, 0.58]);
            $this->textRight(self::PAGE_W - self::MARGIN_X, self::PAGE_H - 18, 'Halaman ' . ($i + 1) . ' dari ' . $totalPages, 8, false, [0.45, 0.50, 0.58]);
        }

        return $this->compilePdf();
    }

    /**
     * @param  array<int, array{label: string, w: int}>  $cols
     */
    private function drawTableHeader(array $cols, float $topY): void
    {
        $usableW = self::PAGE_W - (self::MARGIN_X * 2);
        $this->fillRect(self::MARGIN_X, $topY, $usableW, 24, [0.09, 0.14, 0.22]);
        $x = self::MARGIN_X;
        foreach ($cols as $col) {
            $this->text($x + 6, $topY + 15.5, strtoupper($col['label']), 7.5, true, [0.94, 0.96, 0.98]);
            $x += $col['w'];
        }
    }

    private function addPage(): void
    {
        $this->pages[] = '';
        $this->currentPage = count($this->pages) - 1;
    }

    private function fillRect(float $x, float $topY, float $w, float $h, array $rgb): void
    {
        $pdfY = self::PAGE_H - $topY - $h;
        $this->pages[$this->currentPage] .= sprintf(
            "%.3f %.3f %.3f rg %.2f %.2f %.2f %.2f re f\n",
            $rgb[0], $rgb[1], $rgb[2], $x, $pdfY, $w, $h
        );
    }

    private function box(float $x, float $topY, float $w, float $h, array $fillRgb, array $strokeRgb): void
    {
        $pdfY = self::PAGE_H - $topY - $h;
        $this->pages[$this->currentPage] .= sprintf(
            "0.6 w %.3f %.3f %.3f rg %.3f %.3f %.3f RG %.2f %.2f %.2f %.2f re B\n",
            $fillRgb[0], $fillRgb[1], $fillRgb[2],
            $strokeRgb[0], $strokeRgb[1], $strokeRgb[2],
            $x, $pdfY, $w, $h
        );
    }

    private function line(float $x1, float $topY1, float $x2, float $topY2, array $rgb): void
    {
        $y1 = self::PAGE_H - $topY1;
        $y2 = self::PAGE_H - $topY2;
        $this->pages[$this->currentPage] .= sprintf(
            "0.6 w %.3f %.3f %.3f RG %.2f %.2f m %.2f %.2f l S\n",
            $rgb[0], $rgb[1], $rgb[2], $x1, $y1, $x2, $y2
        );
    }

    private function text(float $x, float $baselineTopY, string $text, float $size, bool $bold, array $rgb): void
    {
        $pdfY = self::PAGE_H - $baselineTopY;
        $font = $bold ? '/F2' : '/F1';
        $encoded = $this->escapePdfText($text);
        $this->pages[$this->currentPage] .= sprintf(
            "BT %s %.2f Tf %.3f %.3f %.3f rg %.2f %.2f Td (%s) Tj ET\n",
            $font, $size, $rgb[0], $rgb[1], $rgb[2], $x, $pdfY, $encoded
        );
    }

    private function textRight(float $rightX, float $baselineTopY, string $text, float $size, bool $bold, array $rgb): void
    {
        $approxWidth = strlen($this->toWinAnsi($text)) * $size * ($bold ? 0.54 : 0.50);
        $this->text($rightX - $approxWidth, $baselineTopY, $text, $size, $bold, $rgb);
    }

    private function truncate(string $text, int $maxChars): string
    {
        $clean = preg_replace('/\s+/', ' ', trim($text)) ?? '';
        if (mb_strlen($clean) <= $maxChars) {
            return $clean;
        }

        return mb_substr($clean, 0, $maxChars - 1) . '...';
    }

    /**
     * @return array<int, string>
     */
    private function wrapText(string $text, int $lineChars, int $maxLines): array
    {
        $clean = preg_replace('/\s+/', ' ', trim($text)) ?? '-';
        if ($clean === '') {
            return ['-'];
        }

        $wrapped = explode("\n", wordwrap($clean, $lineChars, "\n", true));
        if (count($wrapped) > $maxLines) {
            $wrapped = array_slice($wrapped, 0, $maxLines);
            $wrapped[$maxLines - 1] = $this->truncate($wrapped[$maxLines - 1], $lineChars);
        }

        return $wrapped;
    }

    private function toWinAnsi(string $text): string
    {
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);

        return $converted !== false ? $converted : preg_replace('/[^\x20-\x7E]/', '?', $text);
    }

    private function escapePdfText(string $text): string
    {
        $ansi = $this->toWinAnsi($text);

        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $ansi);
    }

    private function compilePdf(): string
    {
        $objects = [];

        // 1: Catalog, 2: Pages, 3: Font Regular, 4: Font Bold
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $kids = [];
        $nextId = 5;

        foreach ($this->pages as $content) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $kids[] = "{$pageId} 0 R";

            $len = strlen($content);
            $objects[$contentId] = "<< /Length {$len} >>\nstream\n{$content}endstream";
            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                self::PAGE_W,
                self::PAGE_H,
                $contentId
            );
        }

        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . count($kids) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjects = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjects}\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i < $totalObjects; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$totalObjects} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
