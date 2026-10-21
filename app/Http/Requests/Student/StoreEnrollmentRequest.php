<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isSiswa() && auth()->user()->student !== null;
    }

    public function rules(): array
    {
        return [
            'samples'               => 'required|array|min:1|max:6',
            'samples.*.type'        => 'required|string|max:50',
            'samples.*.image'       => 'required|image|mimes:jpeg,png,webp|max:5120',
            'samples.*.descriptor'  => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'samples.required'      => 'Sampel wajah wajib diunggah.',
            'samples.min'           => 'Minimal 1 sampel wajah diperlukan.',
            'samples.max'           => 'Maksimal 6 sampel wajah.',
            'samples.*.image.image' => 'Setiap sampel harus berupa gambar.',
            'samples.*.image.max'   => 'Ukuran gambar maksimal 5MB.',
        ];
    }
}