<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('ideas', function (Blueprint $table) {
            // ✅ Add foreign key to resident_id
            if (!Schema::hasColumn('ideas', 'resident_id')) return;
            $table->foreign('resident_id')
                ->references('id')->on('residents')
                ->onDelete('cascade');

            // ✅ Add foreign key to village_id
            if (!Schema::hasColumn('ideas', 'village_id')) return;
            $table->foreign('village_id')
                ->references('id')->on('villages')
                ->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::table('ideas', function (Blueprint $table) {
            $table->dropForeign(['resident_id']);
            $table->dropForeign(['village_id']);
        });
    }
};

