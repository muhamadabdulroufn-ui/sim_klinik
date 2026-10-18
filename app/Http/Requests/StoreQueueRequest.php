<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQueueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'member';
    }

    public function rules(): array
    {
        return [
            'complaint' => ['required', 'string', 'max:2000'],
            'payer' => ['required', Rule::in(['bpjs', 'umum'])],
            'date' => ['required', 'date', 'after_or_equal:today'],
        ];
    }
}
