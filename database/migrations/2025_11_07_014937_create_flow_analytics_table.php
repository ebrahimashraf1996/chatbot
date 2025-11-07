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
        Schema::create('flow_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flow_id')->constrained('flows')->cascadeOnDelete();
            $table->foreignId('flow_step_id')->nullable()->constrained('flow_steps')->nullOnDelete();
            $table->foreignId('conversation_id')->nullable()->constrained('conversations')->cascadeOnDelete();

            $table->string('event_type')->comment('
                step_reached, step_completed, step_failed,
                flow_started, flow_completed, flow_abandoned,
                action_executed, action_failed, condition_evaluated
            ');

            $table->integer('time_spent')->nullable()
                ->comment('Seconds spent on this step');

            $table->json('metadata')->nullable()
                ->comment('Additional event data');

            $table->timestamp('event_at');
            $table->timestamps();

            // Indexes for analytics queries
            $table->index(['flow_id', 'event_type', 'event_at']);
            $table->index(['flow_step_id', 'event_at']);
            $table->index('event_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flow_analytics');
    }
};
