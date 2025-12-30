<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Add performance indexes to optimize chatbot queries
     */
    public function up(): void
    {
        // Conversations table - optimize conversation lookups
        Schema::table('conversations', function (Blueprint $table) {
            // Composite index for finding active conversations
            $table->index(['user_phone', 'service_number_id', 'status', 'created_at'], 'conv_lookup_idx');

            // Index for finished conversations analytics
            $table->index(['status', 'finished_at'], 'conv_status_idx');
        });

        // Flow steps table - optimize flow step queries
        Schema::table('flow_steps', function (Blueprint $table) {
            // Index for finding start steps
            $table->index(['flow_id', 'is_start'], 'flow_start_step_idx');

            // Index for finding end steps
            $table->index(['flow_id', 'is_end'], 'flow_end_step_idx');
        });

        // Answers table - optimize answer lookups during choice validation
        Schema::table('answers', function (Blueprint $table) {
            // Composite index for finding answers by step and value
            $table->index(['flow_step_id', 'answer_value'], 'answer_lookup_idx');
        });

        // Flow step actions table - optimize action execution
        Schema::table('flow_step_actions', function (Blueprint $table) {
            // Composite index for fetching active actions in order
            $table->index(['flow_step_id', 'is_active', 'order'], 'action_execution_idx');
        });

        // Messages table - optimize message history queries
        Schema::table('messages', function (Blueprint $table) {
            // Index for fetching conversation history
            $table->index(['conversation_id', 'created_at'], 'message_history_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropIndex('conv_lookup_idx');
            $table->dropIndex('conv_status_idx');
        });

        Schema::table('flow_steps', function (Blueprint $table) {
            $table->dropIndex('flow_start_step_idx');
            $table->dropIndex('flow_end_step_idx');
        });

        Schema::table('answers', function (Blueprint $table) {
            $table->dropIndex('answer_lookup_idx');
        });

        Schema::table('flow_step_actions', function (Blueprint $table) {
            $table->dropIndex('action_execution_idx');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('message_history_idx');
        });
    }
};
