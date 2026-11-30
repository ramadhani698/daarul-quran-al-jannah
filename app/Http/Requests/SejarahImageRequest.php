<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Constants\StorageConstants;

class SejarahImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'urutan' => ['nullable', 'integer', 'min:0'],
            'gambar' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'image',
                'mimes:' . StorageConstants::ALLOWED_IMAGE_MIMES,
                'max:' . StorageConstants::MAX_IMAGE_SIZE_KB,
            ],
        ];
    }

    /**


     * Dapatkan pesan kustom untuk aturan validasi yang ditentukan.


     *


     * @return array<string, string>


     */


    public function messages(): array
    {
        return [
            'gambar.required' => 'Gambar wajib dipilih.',
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.mimes'    => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'      => 'Ukuran gambar maksimal 10MB.',
            'urutan.integer'  => 'Urutan harus berupa angka.',
        ];
    }
}
