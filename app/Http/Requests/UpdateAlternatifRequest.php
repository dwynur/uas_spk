<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAlternatifRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $alternatifId = $this->route('alternatif')?->id ?? $this->route('alternatif');

        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('alternatifs', 'kode')->ignore($alternatifId)],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'info_tambahan' => ['nullable', 'string', 'max:255'],
        ];
    }
}