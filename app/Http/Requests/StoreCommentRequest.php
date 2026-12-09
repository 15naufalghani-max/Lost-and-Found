<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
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
            'body' => [
                'required',
                'string',
                'min:2',
                'max:1000', // batas kasar total teks (termasuk spasi)
                // Maksimal 150 karakter; spasi, enter, dan tab tidak ikut dihitung.
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && mb_strlen(preg_replace('/\s+/u', '', $value)) > 150) {
                        $fail('Komentar maksimal 150 karakter (spasi tidak dihitung).');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.min' => 'Komentar minimal 2 karakter.',
            'body.max' => 'Komentar terlalu panjang.',
        ];
    }
}
