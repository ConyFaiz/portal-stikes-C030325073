<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.max' => 'Nama program studi paling panjang 150 karakter.',
            'degree.required' => 'Jenjang wajib diisi.',
            'degree.max' => 'Jenjang paling panjang 150 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
        ];
    }
}
