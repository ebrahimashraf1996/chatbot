<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic here
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'answer_value' => $isUpdate ? 'sometimes|required|string|max:255' : 'required|string|max:255',
            'answer_label' => 'nullable|string|max:255',
            'next_step_id' => 'nullable|exists:flow_steps,id'
        ];
    }

    public function messages(): array
    {
        return [
            'answer_value.required' => 'Answer value is required',
            'answer_value.max' => 'Answer value cannot exceed 255 characters',
            'answer_label.max' => 'Answer label cannot exceed 255 characters',
            'next_step_id.exists' => 'The selected next step does not exist'
        ];
    }
}
