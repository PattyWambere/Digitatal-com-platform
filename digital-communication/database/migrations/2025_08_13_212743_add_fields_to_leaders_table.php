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
        Schema::table('leaders', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('level_id');
            $table->uuid('created_by')->nullable()->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('created_by');
            $table->string('password_changed_at')->nullable()->after('last_login_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leaders', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'created_by', 'last_login_at', 'password_changed_at']);
        });
    }
};
