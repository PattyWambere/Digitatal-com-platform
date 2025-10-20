<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cells', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('cell');
            $table->foreignUuid('sector_id')->constrained('sectors')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['cell', 'sector_id']);
            $table->index('cell');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cells');
    }
};
