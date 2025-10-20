<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');         // e.g. "COVID-19 Vaccination"
            $table->date('date');            // e.g. 2025-09-05
            $table->time('time');            // e.g. 09:00:00
            $table->string('location');      // e.g. "Health Post"
            $table->text('details');         // e.g. "Free vaccines available. Bring ID and card."
            $table->string('helpline')->nullable(); // e.g. "0788777666"
            $table->uuid('province_id')->nullable();
            $table->uuid('district_id')->nullable();
            $table->uuid('sector_id')->nullable();
            $table->uuid('cell_id')->nullable();
            $table->uuid('village_id')->nullable();

            $table->foreign('province_id')->references('id')->on('provinces')->nullOnDelete();
            $table->foreign('district_id')->references('id')->on('districts')->nullOnDelete();
            $table->foreign('sector_id')->references('id')->on('sectors')->nullOnDelete();
            $table->foreign('cell_id')->references('id')->on('cells')->nullOnDelete();
            $table->foreign('village_id')->references('id')->on('villages')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};