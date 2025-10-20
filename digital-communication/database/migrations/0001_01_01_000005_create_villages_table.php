<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('villages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('village');
            $table->foreignUuid('cell_id')->constrained('cells')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['village', 'cell_id']);
            $table->index('village');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('villages');
    }
};
