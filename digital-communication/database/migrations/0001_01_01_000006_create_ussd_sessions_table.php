<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ussd_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('phone'); // User's phone number
            $table->string('session_id')->unique(); // USSD session identifier
            $table->string('current_step'); // Tracks registration/menu step
            $table->json('data')->nullable(); // Stores temporary user input
            $table->boolean('is_active')->default(true); // Session status
            $table->timestamps();

            $table->index('phone');
            $table->index('session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ussd_sessions');
    }
};
