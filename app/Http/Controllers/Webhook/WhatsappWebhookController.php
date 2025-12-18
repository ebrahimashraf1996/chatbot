<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Conversation;
use App\Models\Flow;
use App\Models\FlowStep;
use App\Models\Message;
use App\Models\ServiceNumber;
use App\Services\WhatsappMessageService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\FlowStepAction;
use Log;
use Twilio\Rest\Client;
use Twilio\TwiML\MessagingResponse;
use App\Enums\Flow\FlowStepExpectedAnswerTypeEnum;
use App\Enums\Flow\FlowStatusEnum;
use App\Enums\Flow\FlowStepActionTypeEnum;
use App\Enums\Conversation\ConversationStatusEnum;
use App\Enums\ServiceNumber\ServiceNumberStatusEnum;

class WhatsappWebhookController extends Controller
{
//    protected $account_sid;
//    protected $auth_token;
//    protected $reminder_sid;
//    protected $notification_sid;
//    protected $message_sid;
    protected $messageService;

    public function __construct()
    {
//        $this->account_sid = config('twillio.account_sid');
//        $this->auth_token = config('twillio.auth_token');
//        $this->reminder_sid = config('twillio.templates.reminder');
//        $this->notification_sid = config('twillio.templates.notification');
//        $this->message_sid = config('twillio.templates.message');

        $this->messageService = new WhatsappMessageService();
    }


    public function handle(Request $request)
    {
        $data = $request->data;
        $client_phone = $data['from'];     // المرسل مش احنا
        $body = trim($data['body']);     // الرسالة نفسها
        $our_phone = $data['to'];     // رقمنا المستقبل

        Log::info($request->all());
        Log::info("📩 رسالة جديدة من {$client_phone}: {$body}");

        if ($request->filled('event_type') && ($request->input('event_type') != 'message_received')) {
            Log::info("Wrong Event Type its :" . $request->input('event_type'));
            return;
        }
        if ($request->filled('data.type') && ($request->input('data.type') != 'chat')) {
            Log::info("Wrong Text Message .. We Only Accept Text Messages");
            return;
        }

        // 1) نجيب رقم الواتساب المستهدف
        $waNumber = ServiceNumber::with('flow')->where('phone_number', $our_phone)->first();
//        return $waNumber;
        if (!$waNumber) {
            Log::info("❌ Unknown number");
            return;
        }

        if ($waNumber->status != ServiceNumberStatusEnum::Active) {
            Log::info("❌ This Number is Out Of Service");
            return;
        }

        // 2) هل عنده Conversation Active؟
        $conversation = Conversation::where('user_phone', $client_phone)
            ->where('service_number_id', $waNumber->id)
            ->where('status', ConversationStatusEnum::Active)
            ->latest('created_at')
            ->first();

        if (!$conversation) {


//            $latest_finished_conversation = Conversation::where('user_phone', $client_phone)
//                ->where('service_number_id', $waNumber->id)
//                ->where('status', ConversationStatusEnum::Finished)
//                ->latest('finished_at')
//                ->first();

//            if ($latest_finished_conversation) {
//                $finishedAt = Carbon::parse($latest_finished_conversation->finished_at);
//
//                $diffInMinutes = $finishedAt->diffInMinutes(now());
//
//                if ($diffInMinutes < 1) {
//                    $resp = $this->sendMessage("يرجي الانتظار 5 دقائق حتي تتمكن من التواصل مرة اخري", $client_phone, $our_phone);
//                    return $resp;
//                }
//            }

            // 3) مفيش → نبدأ فلو جديد (Default Flow)
            $flow = $waNumber->flow;

            if (!$flow) {
//                $resp = new MessagingResponse();
                $this->messageService->sendMessage($client_phone, "❌ لا يوجد Flow افتراضي للرقم ده.");
                return true;
            }

            if ($flow->status != FlowStatusEnum::Active) {
//                $resp = new MessagingResponse();
                $this->messageService->sendMessage($client_phone, "⚠️ هذا الـ Flow تم تعطيله حالياً.");
                return true;
            }

            $firstStep = $flow->steps()
                ->with(['flow', 'nextStep', 'answers'])
                ->where('is_start', true)
                ->first();

            $conversation = Conversation::create([
                'user_phone' => $client_phone,
                'service_number_id' => $waNumber->id,
                'current_step_id' => $firstStep->id,
                'status' => ConversationStatusEnum::Active,
            ]);

            $message = $this->generateMessages($firstStep, true);

            Message::create([
                'conversation_id' => $conversation->id,
                'step_id' => $firstStep->id,
                'user_message' => $body,
                'bot_response' => $message,
            ]);
            $this->messageService->sendMessage($client_phone, $message);
//            $resp = $this->sendMessage($message, $client_phone, $our_phone);

            return true;
        }

        if ($body == 'إنهاء المحادثة') {
            $conversation->update(['status' => ConversationStatusEnum::Finished, 'finished_at' => now()]);

            $this->messageService->sendMessage($client_phone, "✅ شكرًا، تم إنهاء المحادثة.");
//            $resp = $this->sendMessage("✅ شكرًا، تم إنهاء المحادثة.", $client_phone, $our_phone);
            return true;
        }

        // 4) لو عنده Conversation Active → نكمل
        $currentStep = $conversation->currentStep;

        // ✅ هنا التحقق من نوع الإجابة
        if (!$this->validateAnswer($currentStep, $body)) {
            $this->messageService->sendMessage($client_phone, $this->getErrorMessage($currentStep));
//            $resp = $this->sendMessage($this->getErrorMessage($currentStep), $client_phone, $our_phone);
            return true;
        }

        // شيك علي ال Actions عشان تطبقها علي الرسالة الحالية قبل التحديث
        if ($currentStep->actions) {
            $actions = $currentStep->actions()->orderBy('order', 'asc')->get();
            foreach ($actions as $action) {
                $this->submitAction($action, $body, $conversation);
            }
        }


        // نعمل شيك علي الخطوة لو هي من نوع اختيارات
        if ($currentStep->expected_answer_type == FlowStepExpectedAnswerTypeEnum::Choice) {
            $answer = Answer::where('flow_step_id', $currentStep->id)
                ->where('answer_value', $body)
                ->first();

//            if (!$answer) {
//                $this->messageService->sendMessage($client_phone, "إجابة غير صالحة");
//
////                $resp = $this->sendMessage("إجابة غير صالحة", $client_phone, $our_phone);
//                return true;
//            }

            $nextStep = $answer->nextStep;
        } else {
            $nextStep = $currentStep->nextStep;

        }

        if ($nextStep) {


            // حدث الـ Conversation
            $conversation->update(['current_step_id' => $nextStep->id]);


            $message = $this->generateMessages($nextStep);

            // سجل في Conversation Log
            Message::create([
                'conversation_id' => $conversation->id,
                'step_id' => $nextStep->id,
                'user_message' => $body,
                'bot_response' => $message,
            ]);

            $this->messageService->sendMessage($client_phone, $message);

//            $resp = $this->sendMessage($message, $client_phone, $our_phone);

            if ($nextStep->is_end) {
                $conversation->update(['status' => ConversationStatusEnum::Finished, 'finished_at' => now()]);
            }

            return true;
        } else {
            // لو دي آخر خطوة → انهي المحادثة
            $conversation->update(['status' => ConversationStatusEnum::Finished, 'finished_at' => now()]);

            $this->messageService->sendMessage($client_phone, '✅ شكرًا، تم إنهاء المحادثة.');

//            $resp = $this->sendMessage("✅ شكرًا، تم إنهاء المحادثة.", $client_phone, $our_phone);
            return true;
        }
    }


    private function validateAnswer($step, $message): bool
    {
        Log::info($step);
        Log::info($message);

        switch ($step->expected_answer_type) {

            case FlowStepExpectedAnswerTypeEnum::Number:
                return is_numeric($message);

            case FlowStepExpectedAnswerTypeEnum::Choice:
                $options = $step->answers->pluck('answer_value')->toArray();
                return in_array($message, $options);

            case FlowStepExpectedAnswerTypeEnum::MultiChoices:

                $options = $step->answers->pluck('answer_value')->toArray();
                // الرسالة ممكن تكون string فيها قيم مفصولة بفواصل
                $choices = is_array($message) ? $message : explode(',', $message);
                $choices = array_map('trim', $choices);
                // لازم كل القيم المختارة تكون من ضمن الخيارات المسموحة
                return !empty($choices) && count(array_diff($choices, $options)) === 0;

            case FlowStepExpectedAnswerTypeEnum::Text:
                return !empty(trim($message));

            case FlowStepExpectedAnswerTypeEnum::Date:
                // تحقق أن التاريخ بصيغة صحيحة YYYY-MM-DD
                return (bool)\DateTime::createFromFormat('Y-m-d', $message);

            case FlowStepExpectedAnswerTypeEnum::Time:
                // تحقق أن الوقت بصيغة HH:MM أو HH:MM:SS
                return (bool)\DateTime::createFromFormat('H:i', $message)
                    || (bool)\DateTime::createFromFormat('H:i:s', $message);

            case FlowStepExpectedAnswerTypeEnum::Phone:
                // تحقق أن الرقم مكون من أرقام فقط وطوله مناسب
                return preg_match('/^\+?[0-9]{7,15}$/', $message);

            case FlowStepExpectedAnswerTypeEnum::Url:
                return filter_var($message, FILTER_VALIDATE_URL) !== false;

            case FlowStepExpectedAnswerTypeEnum::File:
                // نفترض إن الرسالة هنا ممكن تكون URL أو مسار ملف
                return !empty($message) && (filter_var($message, FILTER_VALIDATE_URL) || file_exists($message));

            case FlowStepExpectedAnswerTypeEnum::End:
                // الخطوة الأخيرة لا تحتاج تحقق، فهي دائماً صحيحة
                return true;

            default:
                return false;
        }
    }

    private function getErrorMessage($step): string
    {
        switch ($step->expected_answer_type) {
            case FlowStepExpectedAnswerTypeEnum::Number:
                return "❌ من فضلك أدخل رقمًا صحيحًا.";

            case FlowStepExpectedAnswerTypeEnum::Choice:
                return "❌ اختيار غير صحيح. من فضلك اختر من الخيارات المتاحة.";

            case FlowStepExpectedAnswerTypeEnum::MultiChoices:
                return "❌ بعض الاختيارات غير صحيحة. تأكد من اختيار القيم المسموحة فقط.";

            case FlowStepExpectedAnswerTypeEnum::Text:
                return "❌ الرد النصي مطلوب.";

            case FlowStepExpectedAnswerTypeEnum::Date:
                return "❌ من فضلك أدخل تاريخًا صحيحًا بالصيغة YYYY-MM-DD.";

            case FlowStepExpectedAnswerTypeEnum::Time:
                return "❌ من فضلك أدخل وقتًا صحيحًا بالصيغة HH:MM أو HH:MM:SS.";

            case FlowStepExpectedAnswerTypeEnum::Phone:
                return "❌ رقم الهاتف غير صالح. من فضلك أدخل رقمًا صحيحًا يبدأ بمفتاح الدولة إن لزم.";

            case FlowStepExpectedAnswerTypeEnum::Url:
                return "❌ الرابط غير صالح. تأكد من إدخال عنوان URL صحيح.";

            case FlowStepExpectedAnswerTypeEnum::Location:
                return "❌ الموقع غير صالح. استخدم الصيغة 'latitude,longitude' مثل: 30.12345,31.98765.";

            case FlowStepExpectedAnswerTypeEnum::File:
                return "❌ الملف غير صالح أو غير موجود. من فضلك أرسل ملفًا صحيحًا أو رابطًا مباشرًا.";

            case FlowStepExpectedAnswerTypeEnum::End:
                return "✅ تم الوصول إلى نهاية المحادثة.";

            default:
                return "❌ إجابة غير صالحة. حاول مرة أخرى.";
        }
    }

    public function generateMessages(FlowStep $step, $is_first = false)
    {
        $message = "{$step->question_text}\n";

        if ($step->expected_answer_type == FlowStepExpectedAnswerTypeEnum::Choice) {
            foreach ($step->answers as $answer) {
                $message .= "{$answer->answer_value} : {$answer->answer_label}\n";
            }
        }

        if ($is_first) {
            $message .= 'يمكنك إنهاء المحادثة عن طريق إرسال كلمة "إنهاء المحادثة"';
        }

        return $message;
    }
    private function submitAction(FlowStepAction $action, $body, Conversation $conversation)
    {
        switch ($action->action_type) {
            case FlowStepActionTypeEnum::SetVariable:
                $config = $action->action_config; // casted array
                $context = $conversation->context ?? [];

                if (!empty($config['key'])) {
                    // أضف القيمة الجديدة في الـ context
                    $context[$config['key']] = $body;
                }

                $conversation->context = $context;
                $conversation->save();
                break;

            case FlowStepActionTypeEnum::ApiCall:
                $config = $action->action_config;
                $context = $conversation->context ?? [];

//                $url = $config['api_url'] ?? null;
//                $bodyData = $config['body'] ?? [];
//                $payload = [];
//
//                // استبدال context.* بالقيم الحقيقية
//                foreach ($bodyData as $key => $value) {
//                    if (is_string($value) && str_starts_with($value, 'context.')) {
//                        $contextKey = str_replace('context.', '', $value);
//                        $payload[$key] = $context[$contextKey] ?? null;
//                    } else {
//                        $payload[$key] = $value;
//                    }
//                }
//
//                try {
//                    $client = new \GuzzleHttp\Client();
//                    $response = $client->post($url, ['json' => $payload]);
//                    $responseData = json_decode($response->getBody()->getContents(), true);
//
//                    if (!empty($config['store_response_in']['key'])) {
//                        $context[$config['store_response_in']['key']] = $responseData;
//                        $conversation->context = $context;
//                        $conversation->save();
//                    }
//                } catch (\Exception $e) {
//                    \Log::error('API Call failed for Conversation #' . $conversation->id . ': ' . $e->getMessage());
//                }
                break;

            case FlowStepActionTypeEnum::SendEmail:
                // Placeholder مبدأي
                \Log::info("Sending email for conversation #{$conversation->id}");
                break;

            case FlowStepActionTypeEnum::SendSms:
                // Placeholder مبدأي
                \Log::info("Sending SMS for conversation #{$conversation->id}");
                break;
        }
    }


//    public function sendMessage($message, $customer_phone, $our_phone)
//    {
//
//        $this->whats_app_service->sendMessage();
//
//        $sid = $this->account_sid;
//        $token = $this->auth_token;
//        $twilio = new Client($sid, $token);
//
//        return $twilio->messages
//            ->create($customer_phone, // to
//                array(
//                    "from" => $our_phone,
//                    "body" => $message
//                )
//            );
//    }

}
