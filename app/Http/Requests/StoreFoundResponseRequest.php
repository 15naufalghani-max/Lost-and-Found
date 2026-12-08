<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoundResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'found_location' => ['required', 'string', 'max:150'],
            'found_at' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'min:5', 'max:1000'],
            'photos' => ['required', 'array', 'min:1', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'contact_type' => ['required', 'in:whatsapp,line'],
            'contact_value' => ['required', 'string', 'min:3', 'max:100'],
            'pj_confirmed' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'found_location.required' => 'Lokasi ditemukan wajib dipilih.',
            'found_at.required' => 'Tanggal ditemukan wajib diisi.',
            'found_at.before_or_equal' => 'Tanggal ditemukan tidak boleh lewat dari hari ini.',
            'description.required' => 'Ciri barang yang ditemukan wajib diisi.',
            'description.min' => 'Ciri barang minimal 5 karakter.',
            'photos.required' => 'Unggah minimal 1 foto barang yang kamu temukan.',
            'photos.min' => 'Unggah minimal 1 foto barang yang kamu temukan.',
            'photos.max' => 'Maksimal 3 foto yang dapat diunggah.',
            'photos.*.image' => 'File foto harus berupa gambar.',
            'photos.*.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
            'contact_type.required' => 'Pilih jenis kontak (WhatsApp atau ID LINE).',
            'contact_value.required' => 'Kontak WhatsApp atau ID LINE wajib diisi.',
            'pj_confirmed.accepted' => 'Centang pernyataan penitipan barang ke PJ terlebih dahulu.',
        ];
    }
}
