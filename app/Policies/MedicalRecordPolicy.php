<?php

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;

class MedicalRecordPolicy
{
    public function view(User $user, MedicalRecord $record): bool
    {
        return $user->isAdmin()
            || ($user->role === 'dokter' && $record->doctor_id === $user->id)
            || ($user->role === 'member' && $record->patient_id === $user->id);
    }
}
