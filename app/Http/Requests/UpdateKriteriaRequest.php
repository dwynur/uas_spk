<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kriteriaId = $this->route('kriteria')?->id ?? $this->route('kriteria');

        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('kriterias', 'kode')->ignore($kriteriaId)],
            'nama' => ['required', 'string', 'max:150'],
            'bobot' => ['required', 'numeric', 'gt:0', 'max:100'],
            'jenis' => ['required', 'in:benefit,cost'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}