<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('flow_step_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flow_step_id')->constrained('flow_steps')->cascadeOnDelete();
            $table->string('action_type')
                ->comment('From FlowStepActionTypeEnum
                set_variable, api_call, send_email, send_sms');
            $table->json('action_config')->comment('
                set_variable : key_of_variable ex: password, password_confirmation, order_no
                                label_of_variable ex: كلمة المرور, تأكيد كلمة المرور, رقم الطلب
                api_call : api_url : https://example.com/api/*
                            body: request_key => variable_key
                            if the api failed The Conversation Will Be Ended
                send_email : email : example@email.com,
                            subject : Email Subject,
                            message : The Account With Phone Number {key_of_variable} Has an Issue
                                        With Order No. {key_of_variable},
                send_sms : phone_number : 011xxxxxx,
                            message : The Account With Phone Number {key_of_variable} Has an Issue
                                        With Customer Service .. Please Contact With Him Urgently
            ');
            $table->integer('order')->default(0);
            $table->integer('max_retries')->default(0);
            $table->integer('retry_delay')->default(5)
                ->comment('Seconds between retries');

            $table->boolean('is_active')->default(true);



            $table->index(['flow_step_id', 'order']);
            $table->index('is_active');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flow_step_actions');
    }
};
