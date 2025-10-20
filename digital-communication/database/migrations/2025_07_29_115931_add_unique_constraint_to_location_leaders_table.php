<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('location_leaders', function (Blueprint $table) {
            // Add unique constraint to prevent duplicates
            $table->unique(['level', 'location_id'], 'unique_level_location');
        });
    }

    public function down(): void {
        Schema::table('location_leaders', function (Blueprint $table) {
            // Drop the unique constraint
            $table->dropUnique('unique_level_location');
        });
    }
};

