<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class ItemFormRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $merged = [];

        if (! $this->filled('title') && $this->filled('name')) {
            $merged['title'] = trim((string) $this->input('name'));
        }

        if (! $this->filled('event_at') && $this->filled('occurred_at')) {
            $merged['event_at'] = $this->input('occurred_at');
        }

        if ($this->has('pj_confirmed')) {
            $merged['pj_confirmed'] = $this->boolean('pj_confirmed');
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * Shared validation rules for creating and updating an item report.
     *
     * @return array<string, mixed>
     */
    protected function itemRules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'type' => ['required', 'string', Rule::in(Item::TYPES)],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'location_detail' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'estimated_value' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'event_at' => ['nullable', 'date', 'before_or_equal:now'],
            'expires_at' => ['nullable', 'date', 'after:now'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'verification_question' => ['nullable', 'string', 'max:255'],
            'verification_answer' => ['nullable', 'string', 'max:255'],
            'contact_type' => ['nullable', 'string', 'in:whatsapp,line'],
            'contact_value' => ['nullable', 'string', 'max:100'],
            'pj_confirmed' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Nama barang wajib diisi.',
            'title.min' => 'Nama barang minimal 3 karakter.',
            'type.required' => 'Jenis laporan (hilang/ditemukan) wajib dipilih.',
            'type.in' => 'Jenis laporan harus lost atau found.',
            'category.required' => 'Kategori barang wajib diisi.',
            'location.required' => 'Lokasi kejadian wajib diisi.',
            'description.required' => 'Deskripsi barang wajib diisi.',
            'description.min' => 'Deskripsi barang minimal 10 karakter.',
            'estimated_value.integer' => 'Perkiraan nilai barang harus berupa angka (Rupiah, tanpa titik).',
            'estimated_value.min' => 'Perkiraan nilai barang tidak boleh negatif.',
            'estimated_value.max' => 'Perkiraan nilai barang maksimal Rp100.000.000.',
            'contact_type.in' => 'Jenis kontak harus WhatsApp atau ID LINE.',
            'event_at.date' => 'Format tanggal kejadian tidak valid.',
            'event_at.before_or_equal' => 'Tanggal kejadian tidak boleh di masa depan.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'photos.max' => 'Maksimal 3 foto yang dapat diunggah.',
            'photos.*.image' => 'Setiap file foto harus berupa gambar.',
            'photos.*.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
            'photos.*.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ];
    }
}
