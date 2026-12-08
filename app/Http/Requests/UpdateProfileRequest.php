<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        if ($this->has('username')) {
            $handle = ltrim(trim((string) $this->input('username')), '@');
            $merge['username'] = $handle !== '' ? $handle : null;
        }

        if ($this->has('whatsapp')) {
            $digits = preg_replace('/[\s-]+/', '', trim((string) $this->input('whatsapp'))) ?? '';
            $merge['whatsapp'] = $digits !== '' ? $digits : null;
        }

        if ($this->has('line_id')) {
            $line = trim((string) $this->input('line_id'));
            $merge['line_id'] = $line !== '' ? $line : null;
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'username' => [
                'nullable',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Z0-9._]+$/',
                Rule::unique('users', 'username')->ignore($this->user()?->id),
            ],
            'whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^(08|62)[0-9]{7,14}$/'],
            'line_id' => ['nullable', 'string', 'max:60', 'regex:/^\S+$/'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, atau garis bawah.',
            'username.unique' => 'Username ini sudah dipakai pengguna lain.',
            'whatsapp.regex' => 'Nomor WhatsApp harus diawali 08 atau 62 dan hanya berisi angka.',
            'line_id.regex' => 'ID LINE tidak boleh mengandung spasi.',
            'avatar.image' => 'Foto profil harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ];
    }
}
