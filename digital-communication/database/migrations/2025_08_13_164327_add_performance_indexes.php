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
        // Add indexes for better performance on location queries
        Schema::table('districts', function (Blueprint $table) {
            if (!Schema::hasIndex('districts', 'districts_province_id_index')) {
                $table->index('province_id');
            }
        });

        Schema::table('sectors', function (Blueprint $table) {
            if (!Schema::hasIndex('sectors', 'sectors_district_id_index')) {
                $table->index('district_id');
            }
        });

        Schema::table('cells', function (Blueprint $table) {
            if (!Schema::hasIndex('cells', 'cells_sector_id_index')) {
                $table->index('sector_id');
            }
        });

        Schema::table('villages', function (Blueprint $table) {
            if (!Schema::hasIndex('villages', 'villages_cell_id_index')) {
                $table->index('cell_id');
            }
        });

        // Add indexes for leaders table
        Schema::table('leaders', function (Blueprint $table) {
            if (!Schema::hasIndex('leaders', 'leaders_level_level_id_index')) {
                $table->index(['level', 'level_id']);
            }
            if (!Schema::hasIndex('leaders', 'leaders_full_name_index')) {
                $table->index('full_name');
            }
        });

        // Add indexes for residents table
        Schema::table('residents', function (Blueprint $table) {
            if (!Schema::hasIndex('residents', 'residents_village_id_index')) {
                $table->index('village_id');
            }
        });

        // Add indexes for other tables
        Schema::table('announcements', function (Blueprint $table) {
            if (!Schema::hasIndex('announcements', 'announcements_village_id_index')) {
                $table->index('village_id');
            }
            if (!Schema::hasIndex('announcements', 'announcements_created_at_index')) {
                $table->index('created_at');
            }
        });

        Schema::table('problem_reports', function (Blueprint $table) {
            if (!Schema::hasIndex('problem_reports', 'problem_reports_village_id_index')) {
                $table->index('village_id');
            }
            if (!Schema::hasIndex('problem_reports', 'problem_reports_status_index')) {
                $table->index('status');
            }
            if (!Schema::hasIndex('problem_reports', 'problem_reports_created_at_index')) {
                $table->index('created_at');
            }
        });

        Schema::table('ideas', function (Blueprint $table) {
            if (!Schema::hasIndex('ideas', 'ideas_village_id_index')) {
                $table->index('village_id');
            }
            if (!Schema::hasIndex('ideas', 'ideas_reviewed_at_index')) {
                $table->index('reviewed_at');
            }
            if (!Schema::hasIndex('ideas', 'ideas_created_at_index')) {
                $table->index('created_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes
        Schema::table('districts', function (Blueprint $table) {
            $table->dropIndexIfExists(['province_id']);
        });

        Schema::table('sectors', function (Blueprint $table) {
            $table->dropIndexIfExists(['district_id']);
        });

        Schema::table('cells', function (Blueprint $table) {
            $table->dropIndexIfExists(['sector_id']);
        });

        Schema::table('villages', function (Blueprint $table) {
            $table->dropIndexIfExists(['cell_id']);
        });

        Schema::table('leaders', function (Blueprint $table) {
            $table->dropIndexIfExists(['level', 'level_id']);
            $table->dropIndexIfExists(['full_name']);
        });

        Schema::table('residents', function (Blueprint $table) {
            $table->dropIndexIfExists(['village_id']);
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropIndexIfExists(['village_id']);
            $table->dropIndexIfExists(['created_at']);
        });

        Schema::table('problem_reports', function (Blueprint $table) {
            $table->dropIndexIfExists(['village_id']);
            $table->dropIndexIfExists(['status']);
            $table->dropIndexIfExists(['created_at']);
        });

        Schema::table('ideas', function (Blueprint $table) {
            $table->dropIndexIfExists(['village_id']);
            $table->dropIndexIfExists(['reviewed_at']);
            $table->dropIndexIfExists(['created_at']);
        });
    }
};
