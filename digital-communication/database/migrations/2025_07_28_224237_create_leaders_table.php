<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leaders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('full_name');
            $table->string('phone')->unique();
            $table->string('password');
            $table->enum('level', ['province', 'village', 'cell', 'sector', 'district']);
            $table->uuid('level_id'); // Links to province_id, village_id, cell_id, etc.
            $table->timestamps();

            $table->index(['level', 'level_id']); // For fast lookup
            $table->unique(['level', 'level_id']); // Ensure one leader per location
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leaders');
    }
};
