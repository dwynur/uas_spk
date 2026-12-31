<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*' => ['required', 'array'],
            'nilai.*.*' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}