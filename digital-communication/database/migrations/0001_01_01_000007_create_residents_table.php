<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('full_name');
            $table->string('national_id', 16)->unique();
            $table->string('phone')->unique();
            $table->string('password');
            $table->string('language', 20)->default('English'); // or 'Ikinyarwanda'
            $table->boolean('is_approved')->default(false);
            $table->foreignUuid('province_id')->constrained('provinces')->onDelete('cascade');
            $table->foreignUuid('district_id')->constrained('districts')->onDelete('cascade');
            $table->foreignUuid('sector_id')->constrained('sectors')->onDelete('cascade');
            $table->foreignUuid('cell_id')->constrained('cells')->onDelete('cascade');
            $table->foreignUuid('village_id')->constrained('villages')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
