<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampusProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_text' => ['required', 'string'],
            'head_name' => ['required', 'string', 'max:150'],
            'head_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'welcome' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'hero_title.required' => 'Judul hero wajib diisi.',
            'hero_title.max' => 'Judul hero paling panjang 150 karakter.',
            'hero_text.required' => 'Teks hero wajib diisi.',
            'head_name.required' => 'Nama ketua wajib diisi.',
            'head_name.max' => 'Nama ketua paling panjang 150 karakter.',
            'head_photo.image' => 'Foto ketua harus berupa gambar.',
            'head_photo.mimes' => 'Foto ketua harus berformat JPG, PNG, atau WebP.',
            'head_photo.max' => 'Ukuran foto ketua maksimal 2 MB.',
            'welcome.required' => 'Sambutan wajib diisi.',
            'vision.required' => 'Visi wajib diisi.',
            'mission.required' => 'Misi wajib diisi.',
        ];
    }
}
