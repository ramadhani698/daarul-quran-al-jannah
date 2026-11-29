<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Constants\OrganisasiConstants;

class OstdaquPositionRequest extends FormRequest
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
            'jabatan' => 'required|string|max:500',
            'nama' => 'required|string|max:500',
            'icon' => 'required|string|max:50',
            'tipe' => 'required|in:' . implode(',', OrganisasiConstants::ALL_TIPES),
            'urutan' => 'required|integer|min:0',
            'aktif' => 'boolean',
        ];
    }
}
