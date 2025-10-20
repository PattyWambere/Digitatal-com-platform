<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('districts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('district');
            $table->foreignUuid('province_id')->constrained('provinces')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['district', 'province_id']);
            $table->index('district');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('districts');
    }
};
