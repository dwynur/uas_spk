<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', 'unique:kriterias,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'bobot' => ['required', 'numeric', 'gt:0', 'max:100'],
            'jenis' => ['required', 'in:benefit,cost'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}