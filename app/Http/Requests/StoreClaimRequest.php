<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClaimRequest extends FormRequest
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
            'answer' => ['required', 'string', 'min:2', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'contact_type' => ['required', 'in:whatsapp,line'],
            'contact_value' => ['required', 'string', 'min:3', 'max:100'],
            'proof_images' => ['nullable', 'array', 'max:3'],
            'proof_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'proof_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'agreement' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'answer.required' => 'Jawaban pertanyaan verifikasi wajib diisi.',
            'answer.min' => 'Jawaban verifikasi minimal 2 karakter.',
            'notes.max' => 'Keterangan tambahan maksimal 1000 karakter.',
            'contact_type.required' => 'Pilih jenis kontak (WhatsApp atau ID LINE).',
            'contact_type.in' => 'Jenis kontak harus WhatsApp atau ID LINE.',
            'contact_value.required' => 'Kontak WhatsApp atau ID LINE wajib diisi.',
            'contact_value.min' => 'Kontak minimal 3 karakter.',
            'proof_images.max' => 'Maksimal 3 foto bukti yang dapat diunggah.',
            'proof_images.*.image' => 'File bukti harus berupa gambar.',
            'proof_images.*.mimes' => 'Format foto bukti harus JPG, PNG, atau WEBP.',
            'proof_images.*.max' => 'Ukuran setiap foto bukti maksimal 2 MB.',
            'proof_images.*.uploaded' => 'Foto bukti gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'proof_image.image' => 'Bukti harus berupa gambar.',
            'proof_image.mimes' => 'Format gambar bukti harus JPG, PNG, atau WEBP.',
            'proof_image.max' => 'Ukuran gambar bukti maksimal 2 MB.',
            'agreement.accepted' => 'Centang pernyataan kepemilikan terlebih dahulu.',
        ];
    }
}