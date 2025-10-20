<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sectors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('sector');
            $table->foreignUuid('district_id')->constrained('districts')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['sector', 'district_id']);
            $table->index('sector');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sectors');
    }
};
