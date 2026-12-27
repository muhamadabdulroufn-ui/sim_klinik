<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['patient_id', 'is_emergency', 'status', 'replied_by', 'replied_at', 'completed_at', 'answers', 'recommendation', 'ip_address', 'session_id'])]
class Screening extends Model
{
    public const STATUS_WAITING = 'menunggu';
    public const STATUS_REPLYING = 'sedang_dibalas';
    public const STATUS_COMPLETED = 'selesai';

    protected function casts(): array
    {
        return [
            'is_emergency' => 'boolean',
            'answers' => 'array',
            'replied_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function repliedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    public function responseDurationSeconds(): ?int
    {
        if (! $this->replied_at || ! $this->created_at) {
            return null;
        }

        return max(0, (int) $this->created_at->diffInSeconds($this->replied_at));
    }

    public function formattedResponseDuration(): ?string
    {
        $seconds = $this->responseDurationSeconds();

        return $seconds !== null ? Consultation::formatDuration($seconds) : null;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_REPLYING => 'Sedang Dibalas',
            self::STATUS_COMPLETED => 'Selesai',
            default => 'Menunggu Balasan',
        };
    }

    public function normalizedPhone(): ?string
    {
        $answers = is_array($this->answers) ? $this->answers : [];
        $raw = trim((string) ($answers['patient_phone'] ?? $this->patient?->phone ?? ''));

        if ($raw === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public function doctorReplyMessage(string $doctorName): string
    {
        $answers = is_array($this->answers) ? $this->answers : [];
        $name = ! empty($answers['patient_name']) ? $answers['patient_name'] : ($this->patient?->name ?? 'Pasien');
        $complaint = $answers['complaint'] ?? null;
        $duration = $answers['duration'] ?? null;

        if ($complaint === null) {
            $rec = (string) $this->recommendation;
            if (preg_match('/\(Durasi:\s*([^)]+)\)/i', $rec, $m)) {
                $duration = $duration ?: trim($m[1]);
                $rec = trim(str_replace($m[0], '', $rec));
            }
            $complaint = preg_replace('/^Keluhan:\s*/i', '', $rec);
        }

        $lines = [
            "Halo {$name},",
            "Saya dr. {$doctorName} dari Klinik Pratama UNUSA.",
            '',
            'Menindaklanjuti hasil skrining Anda:',
            'Keluhan: ' . ($complaint ?: '-'),
        ];

        if ($duration) {
            $lines[] = "Durasi: {$duration}";
        }

        $lines[] = '';
        $lines[] = 'Ada yang bisa saya bantu lebih lanjut terkait kondisi tersebut?';

        return implode("\n", $lines);
    }

    public function doctorWhatsappUrl(string $doctorName): string
    {
        $phone = $this->normalizedPhone();
        $text = rawurlencode($this->doctorReplyMessage($doctorName));

        return $phone
            ? "https://wa.me/{$phone}?text={$text}"
            : "https://wa.me/?text={$text}";
    }
}
