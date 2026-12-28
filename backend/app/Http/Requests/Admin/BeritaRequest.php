<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BeritaRequest extends FormRequest
{
    /** Otorisasi sudah dijaga middleware auth:sanctum dan admin pada route. */
    public function authorize(): bool
    {
        return true;
    }

    /** Dari multipart, nilai boolean sering terkirim sebagai teks ("true", "1"); samakan menjadi boolean. */
    protected function prepareForValidation(): void
    {
        $normal = [];

        foreach (['is_terbit', 'is_utama', 'hapus_gambar'] as $kunci) {
            if ($this->has($kunci)) {
                $normal[$kunci] = filter_var($this->input($kunci), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            }
        }

        $this->merge($normal);
    }

    public function rules(): array
    {
        $berita = $this->route('berita');

        return [
            'judul' => $berita
                ? ['sometimes', 'required', 'string', 'max:255']
                : ['required', 'string', 'max:255'],

            'slug' => [
                'nullable', 'string', 'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('beritas', 'slug')->ignore($berita?->id),
            ],

            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['nullable', 'string', 'max:100000'],
            'is_terbit' => ['sometimes', 'boolean'],
            'is_utama' => ['sometimes', 'boolean'],
            'diterbitkan_pada' => ['nullable', 'date'],

            'gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hapus_gambar' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'judul' => 'judul',
            'ringkasan' => 'ringkasan',
            'isi' => 'isi berita',
            'gambar' => 'gambar',
            'diterbitkan_pada' => 'tanggal terbit',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'max' => 'Kolom :attribute terlalu panjang (maksimal :max).',
            'slug.regex' => 'Alamat berita hanya boleh huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Alamat berita sudah dipakai berita lain.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 5 MB.',
        ];
    }
}