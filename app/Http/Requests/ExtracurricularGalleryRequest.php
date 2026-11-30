<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Constants\StorageConstants;

class ExtracurricularGalleryRequest extends FormRequest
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
        $isUpdate = $this->route('gallery') !== null;

        return [
            'image' => $isUpdate
                ? 'nullable|image|mimes:' . StorageConstants::ALLOWED_IMAGE_MIMES . '|max:' . StorageConstants::MAX_IMAGE_SIZE_KB
                : 'required|image|mimes:' . StorageConstants::ALLOWED_IMAGE_MIMES . '|max:' . StorageConstants::MAX_IMAGE_SIZE_KB,

            'order' => 'required|integer|min:0',
        ];
    }
}
