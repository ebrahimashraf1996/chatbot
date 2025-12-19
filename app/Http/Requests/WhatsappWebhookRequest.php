<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WhatsappWebhookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Public webhook endpoint
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'event_type' => ['required', 'string', 'in:message_received'],
            'data' => ['required', 'array'],
            'data.type' => ['required', 'string', 'in:chat'],
            'data.from' => ['required', 'string', 'regex:/^\+?[0-9]{7,15}(@c\.us)?$/'],
            'data.to' => ['required', 'string', 'regex:/^\+?[0-9]{7,15}(@c\.us)?$/'],
            'data.body' => ['required', 'string', 'max:4096'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'event_type.required' => 'Event type is required',
            'event_type.in' => 'Only message_received events are accepted',
            'data.required' => 'Message data is required',
            'data.type.required' => 'Message type is required',
            'data.type.in' => 'Only chat messages are supported',
            'data.from.required' => 'Sender phone number is required',
            'data.from.regex' => 'Invalid sender phone number format',
            'data.to.required' => 'Recipient phone number is required',
            'data.to.regex' => 'Invalid recipient phone number format',
            'data.body.required' => 'Message body is required',
            'data.body.max' => 'Message too long (maximum 4096 characters)',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('data')) {
            $data = $this->input('data');

            // Sanitize message body to prevent XSS and script injection
            if (isset($data['body'])) {
                $data['body'] = strip_tags(trim($data['body']));
            }

            // Normalize phone numbers - remove @c.us suffix from WhatsApp IDs
            if (isset($data['from'])) {
                $data['from'] = str_replace('@c.us', '', $data['from']);
            }

            if (isset($data['to'])) {
                $data['to'] = str_replace('@c.us', '', $data['to']);
            }

            $this->merge(['data' => $data]);
        }
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        \Illuminate\Support\Facades\Log::warning('Webhook validation failed', [
            'errors' => $validator->errors()->toArray(),
            'data' => $this->all()
        ]);

        parent::failedValidation($validator);
    }
}
