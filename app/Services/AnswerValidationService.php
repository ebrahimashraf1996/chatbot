<?php

namespace App\Services;

use App\DTOs\ValidationResult;
use App\Enums\Flow\FlowStepExpectedAnswerTypeEnum;
use App\Models\FlowStep;
use Illuminate\Support\Facades\Log;

class AnswerValidationService
{
    /**
     * Validate user answer against flow step expected answer type
     *
     * @param FlowStep $step Current flow step
     * @param string $message User's message
     * @return ValidationResult
     */
    public function validate(FlowStep $step, string $message): ValidationResult
    {
        Log::debug('Validating answer', [
            'step_id' => $step->id,
            'expected_type' => $step->expected_answer_type->value,
            'message' => $message
        ]);

        $isValid = $this->performValidation($step, $message);

        if ($isValid) {
            return ValidationResult::valid();
        }

        $errorMessage = $this->getErrorMessage($step->expected_answer_type);

        return ValidationResult::invalid($errorMessage);
    }

    /**
     * Perform the actual validation based on answer type
     *
     * @param FlowStep $step
     * @param string $message
     * @return bool
     */
    private function performValidation(FlowStep $step, string $message): bool
    {
        return match ($step->expected_answer_type) {
            FlowStepExpectedAnswerTypeEnum::Number => $this->validateNumber($message),
            FlowStepExpectedAnswerTypeEnum::Choice => $this->validateChoice($step, $message),
            FlowStepExpectedAnswerTypeEnum::MultiChoices => $this->validateMultiChoices($step, $message),
            FlowStepExpectedAnswerTypeEnum::Text => $this->validateText($message),
            FlowStepExpectedAnswerTypeEnum::Date => $this->validateDate($message),
            FlowStepExpectedAnswerTypeEnum::Time => $this->validateTime($message),
            FlowStepExpectedAnswerTypeEnum::Phone => $this->validatePhone($message),
            FlowStepExpectedAnswerTypeEnum::Url => $this->validateUrl($message),
            FlowStepExpectedAnswerTypeEnum::Location => $this->validateLocation($message),
            FlowStepExpectedAnswerTypeEnum::File => $this->validateFile($message),
            FlowStepExpectedAnswerTypeEnum::End => true,
            default => false,
        };
    }

    /**
     * Validate numeric input
     */
    private function validateNumber(string $message): bool
    {
        return is_numeric($message);
    }

    /**
     * Validate choice (single selection from available options)
     */
    private function validateChoice(FlowStep $step, string $message): bool
    {
        $options = $step->answers->pluck('answer_value')->toArray();
        return in_array($message, $options);
    }

    /**
     * Validate multiple choices (multiple selections from available options)
     */
    private function validateMultiChoices(FlowStep $step, string $message): bool
    {
        $options = $step->answers->pluck('answer_value')->toArray();

        // Message can be a comma-separated string
        $choices = is_array($message) ? $message : explode(',', $message);
        $choices = array_map('trim', $choices);

        // All selected values must be from available options
        return !empty($choices) && count(array_diff($choices, $options)) === 0;
    }

    /**
     * Validate text input
     */
    private function validateText(string $message): bool
    {
        return !empty(trim($message));
    }

    /**
     * Validate date in YYYY-MM-DD format
     */
    private function validateDate(string $message): bool
    {
        return (bool)\DateTime::createFromFormat('Y-m-d', $message);
    }

    /**
     * Validate time in HH:MM or HH:MM:SS format
     */
    private function validateTime(string $message): bool
    {
        return (bool)\DateTime::createFromFormat('H:i', $message)
            || (bool)\DateTime::createFromFormat('H:i:s', $message);
    }

    /**
     * Validate phone number format
     */
    private function validatePhone(string $message): bool
    {
        return preg_match('/^\+?[0-9]{7,15}$/', $message) === 1;
    }

    /**
     * Validate URL format
     */
    private function validateUrl(string $message): bool
    {
        return filter_var($message, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate location (latitude,longitude format)
     */
    private function validateLocation(string $message): bool
    {
        // Accept any non-empty string for now
        // Can be enhanced to validate lat,long format
        return !empty(trim($message));
    }

    /**
     * Validate file (URL or file path)
     */
    private function validateFile(string $message): bool
    {
        return !empty($message) && (
            filter_var($message, FILTER_VALIDATE_URL) !== false
            || file_exists($message)
        );
    }

    /**
     * Get error message for a specific answer type
     *
     * @param FlowStepExpectedAnswerTypeEnum $type
     * @return string
     */
    public function getErrorMessage(FlowStepExpectedAnswerTypeEnum $type): string
    {
        return match ($type) {
            FlowStepExpectedAnswerTypeEnum::Number =>
                "❌ من فضلك أدخل رقمًا صحيحًا.",

            FlowStepExpectedAnswerTypeEnum::Choice =>
                "❌ اختيار غير صحيح. من فضلك اختر من الخيارات المتاحة.",

            FlowStepExpectedAnswerTypeEnum::MultiChoices =>
                "❌ بعض الاختيارات غير صحيحة. تأكد من اختيار القيم المسموحة فقط.",

            FlowStepExpectedAnswerTypeEnum::Text =>
                "❌ الرد النصي مطلوب.",

            FlowStepExpectedAnswerTypeEnum::Date =>
                "❌ من فضلك أدخل تاريخًا صحيحًا بالصيغة YYYY-MM-DD.",

            FlowStepExpectedAnswerTypeEnum::Time =>
                "❌ من فضلك أدخل وقتًا صحيحًا بالصيغة HH:MM أو HH:MM:SS.",

            FlowStepExpectedAnswerTypeEnum::Phone =>
                "❌ رقم الهاتف غير صالح. من فضلك أدخل رقمًا صحيحًا يبدأ بمفتاح الدولة إن لزم.",

            FlowStepExpectedAnswerTypeEnum::Url =>
                "❌ الرابط غير صالح. تأكد من إدخال عنوان URL صحيح.",

            FlowStepExpectedAnswerTypeEnum::Location =>
                "❌ الموقع غير صالح. استخدم الصيغة 'latitude,longitude' مثل: 30.12345,31.98765.",

            FlowStepExpectedAnswerTypeEnum::File =>
                "❌ الملف غير صالح أو غير موجود. من فضلك أرسل ملفًا صحيحًا أو رابطًا مباشرًا.",

            FlowStepExpectedAnswerTypeEnum::End =>
                "✅ تم الوصول إلى نهاية المحادثة.",

            default =>
                "❌ إجابة غير صالحة. حاول مرة أخرى.",
        };
    }
}
