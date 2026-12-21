<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['patient_id', 'complaint', 'duration', 'whatsapp_url', 'status'])]
class Consultation extends Model
{
    public const STATUS_ONGOING = 'ongoing';
    public const STATUS_COMPLETED = 'completed';

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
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
