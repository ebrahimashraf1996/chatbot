<?php

namespace App\Http\Requests\Api;

use App\Enums\Flow\FlowStepExpectedAnswerTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class FlowStepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic here
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        $rules = [
            'question_text' => $isUpdate ? 'sometimes|required|string' : 'required|string',
            'expected_answer_type' => $isUpdate ? 'sometimes|required|string' : 'required|string',
            'next_step_id' => 'nullable|exists:flow_steps,id',
            'is_start' => 'nullable|boolean',
            'is_end' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
            'delay_duration' => 'nullable|integer|min:0',
            'step_type' => 'nullable|string|in:question,action',
            'validation_rules' => 'nullable|array'
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'question_text.required' => 'Question text is required',
            'expected_answer_type.required' => 'Expected answer type is required',
            'next_step_id.exists' => 'The selected next step does not exist',
            'step_type.in' => 'Step type must be either question or action',
            'delay_duration.min' => 'Delay duration must be at least 0'
        ];
    }

    protected function prepareForValidation(): void
    {
        // Ensure is_start and is_end are boolean
        if ($this->has('is_start')) {
            $this->merge([
                'is_start' => filter_var($this->is_start, FILTER_VALIDATE_BOOLEAN)
            ]);
        }

        if ($this->has('is_end')) {
            $this->merge([
                'is_end' => filter_var($this->is_end, FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}
