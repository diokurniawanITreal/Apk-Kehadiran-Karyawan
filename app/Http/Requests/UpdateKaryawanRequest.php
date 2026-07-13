<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKaryawanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $karyawan = $this->route('karyawan');

        return [
            'nik' => ['required', 'string', 'max:50', Rule::unique('karyawans', 'nik')->ignore($karyawan->id)],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($karyawan->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'divisi_id' => ['required', 'exists:divisis,id'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}
