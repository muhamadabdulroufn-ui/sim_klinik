<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['patient_id', 'is_emergency', 'answers', 'recommendation', 'ip_address', 'session_id'])]
class Screening extends Model
{
    protected function casts(): array
    {
        return [
            'is_emergency' => 'boolean',
            'answers' => 'array',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}
