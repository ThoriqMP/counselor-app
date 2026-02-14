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
        Schema::create('escalations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('registration_id')->references('id')->on('assessment_registrations')->onDelete('cascade');
            $table->text('reason');
            $table->foreignUuid('schedule_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('status', ['pending', 'scheduled', 'completed'])->default('pending');
            $table->foreignUuid('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escalations');
    }
};
