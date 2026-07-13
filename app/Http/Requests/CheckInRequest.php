<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isKaryawan() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:Hadir,Izin,Sakit'],
        ];
    }
}
