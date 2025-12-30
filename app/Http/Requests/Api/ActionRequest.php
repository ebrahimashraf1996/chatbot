<?php

namespace App\Http\Requests\Api;

use App\Enums\Flow\FlowStepActionTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic here
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'action_type' => $isUpdate
                ? ['sometimes', 'required', new Enum(FlowStepActionTypeEnum::class)]
                : ['required', new Enum(FlowStepActionTypeEnum::class)],
            'action_config' => $isUpdate ? 'sometimes|required|array' : 'required|array',
            'order' => 'nullable|integer|min:0',
            'max_retries' => 'nullable|integer|min:0|max:10',
            'retry_delay' => 'nullable|integer|min:0|max:300',
            'is_active' => 'nullable|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'action_type.required' => 'Action type is required',
            'action_type.Illuminate\Validation\Rules\Enum' => 'Invalid action type',
            'action_config.required' => 'Action configuration is required',
            'action_config.array' => 'Action configuration must be an array',
            'max_retries.max' => 'Maximum retries cannot exceed 10',
            'retry_delay.max' => 'Retry delay cannot exceed 300 seconds'
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('action_config') && $this->has('action_type')) {
                $this->validateActionConfig($validator);
            }
        });
    }

    protected function validateActionConfig($validator): void
    {
        $actionType = FlowStepActionTypeEnum::from($this->action_type);
        $config = $this->action_config;

        switch ($actionType) {
            case FlowStepActionTypeEnum::SetVariable:
                if (!isset($config['variable_name']) || !isset($config['variable_value'])) {
                    $validator->errors()->add(
                        'action_config',
                        'SetVariable requires variable_name and variable_value in config'
                    );
                }
                break;

            case FlowStepActionTypeEnum::ApiCall:
                if (!isset($config['api_url'])) {
                    $validator->errors()->add('action_config', 'ApiCall requires api_url in config');
                } elseif (!filter_var($config['api_url'], FILTER_VALIDATE_URL)) {
                    $validator->errors()->add('action_config', 'ApiCall api_url must be a valid URL');
                }

                if (isset($config['method']) && !in_array(strtoupper($config['method']), ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'])) {
                    $validator->errors()->add(
                        'action_config',
                        'ApiCall method must be GET, POST, PUT, PATCH, or DELETE'
                    );
                }
                break;

            case FlowStepActionTypeEnum::SendEmail:
                if (!isset($config['to']) || !isset($config['subject']) || !isset($config['body'])) {
                    $validator->errors()->add(
                        'action_config',
                        'SendEmail requires to, subject, and body in config'
                    );
                } elseif (!filter_var($config['to'], FILTER_VALIDATE_EMAIL)) {
                    $validator->errors()->add('action_config', 'SendEmail to must be a valid email address');
                }
                break;

            case FlowStepActionTypeEnum::SendSms:
                if (!isset($config['to']) || !isset($config['message'])) {
                    $validator->errors()->add('action_config', 'SendSms requires to and message in config');
                }
                break;
        }
    }
}
