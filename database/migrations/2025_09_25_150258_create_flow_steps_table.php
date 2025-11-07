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
        Schema::create('flow_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flow_id')->constrained('flows')->cascadeOnDelete();
            $table->foreignId('next_step_id')->nullable()->constrained('flow_steps')->nullOnDelete();

            $table->text('question_text');
            $table->string('expected_answer_type')->default('text')->comment("From FlowStepExpectedAnswerTypeEnum
            Text, Number, Choice, MultiChoices, Date, Time, Phone, Url, Location, File, End ");

            $table->boolean('is_start')->default(false);
            $table->boolean('is_end')->default(false);
            $table->integer('order')->default(0);
            $table->integer('delay_duration')->default(5);

            $table->string('step_type')->default('question')->comment('From FlowStepTypeEnum
                question, action');

            $table->json('validation_rules')->nullable()
                ->comment('Validation rules: {regex, min, max, etc}');

            $table->timestamps();

            $table->index(['flow_id', 'order']);
            $table->index('is_start');
            $table->index('step_type');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flow_steps');
    }
};
