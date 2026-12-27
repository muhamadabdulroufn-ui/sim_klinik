<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['patient_id', 'complaint', 'duration', 'whatsapp_url', 'status', 'replied_by', 'replied_at'])]
class Consultation extends Model
{
    public const STATUS_ONGOING = 'ongoing';
    public const STATUS_COMPLETED = 'completed';

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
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

        return $seconds !== null ? self::formatDuration($seconds) : null;
    }

    public static function formatDuration(int $seconds): string
    {
        $seconds = max(0, $seconds);

        if ($seconds < 60) {
            return "{$seconds} detik";
        }

        $days = intdiv($seconds, 86400);
        $hours = intdiv($seconds % 86400, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $remSeconds = $seconds % 60;

        if ($days > 0) {
            return $hours > 0 ? "{$days} hari {$hours} jam" : "{$days} hari";
        }

        if ($hours > 0) {
            return $minutes > 0 ? "{$hours} jam {$minutes} menit" : "{$hours} jam";
        }

        return $remSeconds > 0 ? "{$minutes} menit {$remSeconds} detik" : "{$minutes} menit";
    }

    public function patientWhatsappUrl(): ?string
    {
        $rawPhone = preg_replace('/\D+/', '', (string) ($this->patient?->phone ?? ''));

        if ($rawPhone === '') {
            return null;
        }

        if (str_starts_with($rawPhone, '0')) {
            $rawPhone = '62' . substr($rawPhone, 1);
        } elseif (str_starts_with($rawPhone, '8')) {
            $rawPhone = '62' . $rawPhone;
        }

        $name = $this->patient?->name ?? 'Pasien';
        $text = "Halo {$name}, saya dokter dari KLIK Pratama UNUSA menindaklanjuti konsultasi Anda.";

        return 'https://wa.me/' . $rawPhone . '?text=' . rawurlencode($text);
    }
}
