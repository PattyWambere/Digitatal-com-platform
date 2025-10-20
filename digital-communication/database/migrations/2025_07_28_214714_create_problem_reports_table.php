<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('problem_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('resident_id')->constrained('residents')->onDelete('cascade');

            $table->foreignUuid('village_id')->constrained('villages')->onDelete('cascade');
            $table->string('problem_type');
            $table->string('time'); // e.g. Morning, Night, Always
            $table->string('location');
            $table->text('description');

            $table->enum('status', ['pending', 'escalated', 'resolved'])->default('pending');
            $table->enum('current_level', ['village', 'cell', 'sector', 'district'])->default('village');

            $table->uuid('current_level_id')->nullable(); // points to leaders table (to be added)
            $table->boolean('anonymous')->default(false); // did they share their name?

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('problem_reports');
    }
};

