<?php

namespace App\Http\Requests;

use App\Models\PracticeSite;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PracticeSiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Hanya prodi yang dicentang yang ikut divalidasi kuotanya.
    protected function prepareForValidation(): void
    {
        $selected = collect($this->input('programs', []))
            ->filter(fn ($row) => data_get($row, 'selected') === '1')
            ->mapWithKeys(fn ($row, $id) => [(int) $id => [
                'selected' => $id,
                'quota' => data_get($row, 'quota'),
            ]]);

        $this->merge(['programs' => $selected->all()]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(PracticeSite::TYPES))],
            'city' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string'],
            'phone' => ['nullable', 'string', 'max:20'],
            'services' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'programs' => ['required', 'array', 'min:1'],
            'programs.*.selected' => ['required', 'integer', 'exists:study_programs,id'],
            'programs.*.quota' => ['required', 'integer', 'between:1,200'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lahan praktik wajib diisi.',
            'name.max' => 'Nama lahan praktik paling panjang 150 karakter.',
            'type.required' => 'Jenis lahan wajib dipilih.',
            'type.in' => 'Jenis lahan tidak valid.',
            'city.required' => 'Kota atau kabupaten wajib diisi.',
            'city.max' => 'Kota atau kabupaten paling panjang 150 karakter.',
            'address.required' => 'Alamat wajib diisi.',
            'phone.max' => 'Telepon paling panjang 20 karakter.',
            'services.required' => 'Layanan wajib diisi.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'programs.required' => 'Minimal satu program studi harus dipilih.',
            'programs.min' => 'Minimal satu program studi harus dipilih.',
            'programs.*.selected.exists' => 'Program studi tidak ditemukan.',
            'programs.*.quota.required' => 'Kuota wajib diisi.',
            'programs.*.quota.integer' => 'Kuota harus berupa bilangan bulat.',
            'programs.*.quota.between' => 'Kuota harus antara 1 dan 200.',
        ];
    }
}
