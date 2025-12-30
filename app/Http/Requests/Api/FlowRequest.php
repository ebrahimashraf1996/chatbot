<?php

namespace App\Http\Requests\Api;

use App\Enums\Flow\FlowStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class FlowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic here
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'name' => $isUpdate ? 'sometimes|required|string|max:255' : 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['nullable', new Enum(FlowStatusEnum::class)],
            'is_active' => 'nullable|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Flow name is required',
            'name.max' => 'Flow name cannot exceed 255 characters',
            'status.Illuminate\Validation\Rules\Enum' => 'Invalid flow status'
        ];
    }
}
