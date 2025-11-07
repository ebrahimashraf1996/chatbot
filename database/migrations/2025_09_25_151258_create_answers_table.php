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
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flow_step_id')->nullable()->constrained('flow_steps')->nullOnDelete();
            $table->foreignId('next_step_id')->nullable()->constrained('flow_steps')->nullOnDelete();
            $table->integer('answer_value');
            $table->string('answer_label');
            $table->string('status')->default('active')->comment("From AnswerStatusEnum
            active, inactive, disabled");
            $table->timestamps();

            $table->index('flow_step_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
