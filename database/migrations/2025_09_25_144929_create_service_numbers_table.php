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
        Schema::create('service_numbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flow_id')->nullable()->constrained('flows')->nullOnDelete();
            $table->string('name');
            $table->string('phone_number')->unique();
            $table->time('in');
            $table->time('out');
            $table->string('status')->default('active')->comment("From ServiceNumberStatusEnum");
            $table->timestamps();

            $table->index('phone_number');
            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_numbers');
    }
};
