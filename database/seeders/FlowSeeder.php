<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Flow;
use App\Models\FlowStep;
use App\Models\FlowStepAction;
use App\Models\ServiceNumber;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\ServiceNumber\ServiceNumberStatusEnum;
use App\Enums\Flow\FlowStatusEnum;
use App\Enums\Flow\FlowStepActionTypeEnum;
use App\Enums\Flow\FlowStepExpectedAnswerTypeEnum;
use App\Enums\Flow\FlowStepTypeEnum;
use App\Enums\Flow\AnswerStatusEnum;

class FlowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Flow
        $flow = Flow::create([
            'name' => 'Welcome Flow',
            'description' => 'Flow to welcome customers and guide them to sales or support',
            'status' => FlowStatusEnum::Active,
        ]);




        // Step 1: Welcome
        $step1 = FlowStep::create([
            'flow_id' => $flow->id,
            'question_text' => '👋 أهلاً بيك في شركة Smart & Value \n\n
            انت الآن تتواصل مع خدمة عملاء تطبيق بيت دواجن مصر\n\n
            أقدر اساعدك ازاي ؟',
            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::Choice,
            'next_step_id' => null,
            'is_start' => true,
            'order' => 1,
            'delay_duration' => 5,
            'step_type' => FlowStepTypeEnum::Question,
        ]);

        // Step 1 Options
        $answer1 = Answer::create([
            'flow_step_id' => $step1->id,
            'answer_value' => 1,
            'answer_label' => '🛒 طلب منتج',
            'status' => AnswerStatusEnum::Active,
            'next_step_id' => null,
        ]);

        // Step 1 Options
        $answer2 = Answer::create([
            'flow_step_id' => $step1->id,
            'answer_value' => 2,
            'status' => AnswerStatusEnum::Active,
            'answer_label' => '📦 متابعة الطلب',
            'next_step_id' => null,
        ]);
        // Step 1 Options
        $answer3 = Answer::create([
            'flow_step_id' => $step1->id,
            'answer_value' => 3,
            'status' => AnswerStatusEnum::Disabled,
            'answer_label' => '💬 التواصل مع ممثل خدمة العملاء',
            'next_step_id' => null,
        ]);
        // Step 1 Options
        $answer4 = Answer::create([
            'flow_step_id' => $step1->id,
            'answer_value' => 4,
            'status' => AnswerStatusEnum::Active,
            'answer_label' => 'ℹ️ استفسار عام',
            'next_step_id' => null,
        ]);



        $step2 = FlowStep::create([
            'flow_id' => $flow->id,
            'question_text' => 'اكتب رقم الطلب',
            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::Number,
            'next_step_id' => null,
            'is_start' => false,
            'order' => 2,
            'delay_duration' => 5,
            'step_type' => FlowStepTypeEnum::Question,
        ]);

        $answer2->update([
            'next_step_id' => $step2->id,
        ]);

        FlowStepAction::create([
            'flow_step_id' => $step2->id,
            'action_type' => FlowStepActionTypeEnum::SetVariable,
            'action_config' => json_encode([
                'key' => 'order_no',
                'label' => 'رقم الطلب'
            ]),
            'order' => 1,
            'max_retries' => 0,
            'retry_delay' => 5,
            'is_active' => true,
        ]);



        $step3 = FlowStep::create([
            'flow_id' => $flow->id,
            'question_text' => 'اكتب رقم التواصل',
            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::Phone,
            'next_step_id' => null,
            'is_start' => false,
            'order' => 3,
            'delay_duration' => 5,
            'step_type' => FlowStepTypeEnum::Action,
        ]);


        $step2->update([
            'next_step_id' => $step3->id,
        ]);


        FlowStepAction::create([
            'flow_step_id' => $step3->id,
            'action_type' => FlowStepActionTypeEnum::SetVariable,
            'action_config' => json_encode([
                'key' => 'phone_no',
                'label' => 'رقم التواصل'
            ]),
            'order' => 1,
            'max_retries' => 0,
            'retry_delay' => 5,
            'is_active' => true,
        ]);

        FlowStepAction::create([
            'flow_step_id' => $step3->id,
            'action_type' => FlowStepActionTypeEnum::ApiCall,
            'action_config' => json_encode([
                'api_url' => 'https://example.com/api/*',
                'body' => [
                    'phone_no' => 'context.phone_no',
                    'order_no' => 'context.order_no'
                ],
                'store_response_in' => [
                    'key' => 'order_info',
                    'label' => 'بيانات الطلب'
                ]
            ]),
            'order' => 2,
            'max_retries' => 2,
            'retry_delay' => 5,
            'is_active' => true,
        ]);


        $step4 = FlowStep::create([
            'flow_id' => $flow->id,
            'question_text' => 'بيانات طلبك :
            {context.order_info}
            شكرا لإستخدامك خدمة الرد الآلي',
            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::End,
            'next_step_id' => null,
            'is_end' => true,
            'order' => 3,
            'delay_duration' => 5,
            'step_type' => FlowStepTypeEnum::Question,
        ]);

        $step3->update([
            'next_step_id' => $step4->id,
        ]);

//        $endingTextStep = FlowStep::create([
//            'flow_id' => $flow->id,
//            'question_text' => 'شكرا لكم .. سيتم التواصل معكم في أقرب وقت ممكن',
//            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::End,
//            'next_step_id' => null,
//            'is_end' => true
//        ]);
//
//
//        $step3 = FlowStep::create([
//            'flow_id' => $flow->id,
//            'question_text' => 'من فضلك ادخل رقم الطلب',
//            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::Number,
//            'next_step_id' => $endingTextStep->id,
//        ]);
//
//        $step2->update([
//            'next_step_id' => $step3->id,
//        ]);
//
//
//
//
//        $step4 = FlowStep::create([
//            'flow_id' => $flow->id,
//            'question_text' => "يرجي التواصل علي الرقم التالي لتحديد أقرب فرع +201147232702 \n
//            شكرا لتواصلكم معنا !!",
//            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::Text,
//            'next_step_id' => null,
//            'is_end' => true
//        ]);
//
//        $step5 = FlowStep::create([
//            'flow_id' => $flow->id,
//            'question_text' => 'يرجي تحديد موضوع التواصل',
//            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::Choice,
//            'next_step_id' => null,
//        ]);
//
//        $step6 = FlowStep::create([
//            'flow_id' => $flow->id,
//            'question_text' => 'يرجي توضيح المشكلة بشكل تفصيلي',
//            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::Text,
//            'next_step_id' => $endingTextStep->id,
//
//        ]);
//
//        $step7 = FlowStep::create([
//            'flow_id' => $flow->id,
//            'question_text' => 'يرجي توضيح النشاط التجاري',
//            'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::Text,
//            'next_step_id' => $endingTextStep->id,
//        ]);
//
//
//        // Step 1 Options
//        $answer1 = Answer::create([
//            'flow_step_id' => $step1->id,
//            'answer_value' => 1,
//            'answer_label' => 'خدمة العملاء',
//            'next_step_id' => $step2->id,
//        ]);
//
//
//        // Step 1 Options
//        $answer2 = Answer::create([
//            'flow_step_id' => $step1->id,
//            'answer_value' => 2,
//            'answer_label' => 'قسم المبيعات',
//            'next_step_id' => $step4->id,
//        ]);
//        // Step 1 Options
//        $answer3 = Answer::create([
//            'flow_step_id' => $step1->id,
//            'answer_value' => 3,
//            'answer_label' => 'مجلس ادارة الشركة',
//            'next_step_id' => $step5->id,
//        ]);
//
//
//
//        // Step 5 Options
//        $answer4 = Answer::create([
//            'flow_step_id' => $step5->id,
//            'answer_value' => 1,
//            'answer_label' => 'شكوي عامة',
//            'next_step_id' => $step6->id,
//        ]);
//
//        // Step 5 Options
//        $answer5 = Answer::create([
//            'flow_step_id' => $step5->id,
//            'answer_value' => 2,
//            'answer_label' => 'طلب شراكة',
//            'next_step_id' => $step7->id,
//        ]);




        $serviceNumber = ServiceNumber::create([
            'flow_id' => $flow->id,
            'name' => 'رقم خدمة عملاء',
            'phone_number' => '+201149495639',
            'in' => '00:00:00',
            'out' => '23:59:59',
//            'service_type' => 'ultra_message',
//            'config' => json_encode([
//                'token' => '49gi4z96r24v3kmk',
//                'url' => 'https://api.ultramsg.com/instance149341/',
//                'instance' => 'instance149341',
//            ]),
            'status' => ServiceNumberStatusEnum::Active
        ]);

    }
}
