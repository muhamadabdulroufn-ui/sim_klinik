<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveMedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'dokter';
    }

    public function rules(): array
    {
        return [
            'diagnosis' => ['required', 'string', 'max:255'],
            'therapy' => ['required', 'string', 'max:4000'],
            'note' => ['nullable', 'string', 'max:4000'],
            'blood_pressure' => ['nullable', 'string', 'max:16'],
            'pulse' => ['nullable', 'integer', 'between:20,250'],
            'temperature' => ['nullable', 'numeric', 'between:30,45'],
            'weight' => ['nullable', 'numeric', 'between:1,400'],
        ];
    }
}
