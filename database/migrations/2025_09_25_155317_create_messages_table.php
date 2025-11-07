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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->foreignId('step_id')->nullable()->constrained('flow_steps')->nullOnDelete();
            $table->text('user_message')->nullable();
            $table->text('bot_response')->nullable();
            $table->string('message_type')->default('text')
                ->comment('text, image, video, document, audio, location, contact, sticker');

            $table->string('media_url')->nullable();
            $table->timestamps();

            $table->index('conversation_id');
            $table->index('created_at');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
