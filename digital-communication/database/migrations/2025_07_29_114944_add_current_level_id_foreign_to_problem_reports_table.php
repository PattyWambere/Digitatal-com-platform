<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('problem_reports', function (Blueprint $table) {
            // First check if column exists and foreign doesn't already exist
            if (!Schema::hasColumn('problem_reports', 'current_level_id')) return;

            // Add foreign key constraint
            $table->foreign('current_level_id')
                  ->references('id')->on('leaders')
                  ->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::table('problem_reports', function (Blueprint $table) {
            $table->dropForeign(['current_level_id']);
        });
    }
};
