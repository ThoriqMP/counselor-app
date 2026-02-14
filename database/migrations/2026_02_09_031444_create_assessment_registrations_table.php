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
        Schema::create('assessment_registrations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('instrument_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('counselor_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'escalated'])->default('pending');
            $table->date('registration_date');
            $table->date('completion_date')->nullable();
            $table->integer('total_score')->nullable();
            $table->integer('max_score')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_registrations');
    }
};
