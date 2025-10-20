<?php

// database/migrations/xxxx_xx_xx_create_location_leaders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('location_leaders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('level'); // province, district, sector, cell, village
            $table->uuid('location_id'); // e.g. village_id
            $table->uuid('leader_id'); // references leaders table
            $table->timestamps();

            $table->foreign('leader_id')->references('id')->on('leaders')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('location_leaders');
    }
};

