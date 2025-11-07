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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('user_phone');
            $table->foreignId('service_number_id')->constrained('service_numbers')->cascadeOnDelete();
            $table->foreignId('current_step_id')->nullable()->constrained('flow_steps')->nullOnDelete();
            $table->string('status')->default('active')->comment("From ConversationStatusEnum");
            $table->json('context')->nullable()
                ->comment('Stores variables like {customer_name, order_id, etc}');

            $table->dateTime('finished_at')->nullable();
            $table->timestamps();

            $table->index(['user_phone', 'status']);
            $table->index(['service_number_id', 'status']);
            $table->index('created_at');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
