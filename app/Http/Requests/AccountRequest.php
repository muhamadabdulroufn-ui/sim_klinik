<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'super_admin';
    }

    public function rules(): array
    {
        $account = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($account),
            ],
            'role' => ['required', Rule::in(['admin', 'dokter', 'member'])],
            'phone' => ['nullable', 'string', 'max:20'],
            'specialization' => ['nullable', 'string', 'max:120'],
            'active' => ['sometimes', 'boolean'],
            'password' => [$account ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],
            'nik' => [
                Rule::requiredIf($this->input('role') === 'member'),
                'nullable',
                'digits:16',
                Rule::unique('users', 'nik')->ignore($account),
            ],
            'bpjs' => ['nullable', 'digits:13'],
            'birth_place' => [Rule::requiredIf($this->input('role') === 'member'), 'nullable', 'string', 'max:120'],
            'birth_date' => [Rule::requiredIf($this->input('role') === 'member'), 'nullable', 'date', 'before_or_equal:today'],
            'address' => [Rule::requiredIf($this->input('role') === 'member'), 'nullable', 'string', 'max:2000'],
            'gender' => ['nullable', 'in:perempuan,laki-laki'],
        ];
    }
}
