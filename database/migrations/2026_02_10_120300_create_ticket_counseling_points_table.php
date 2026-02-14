<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_counseling_points', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->constrained('assessment_tickets')->onDelete('cascade');
            $table->text('point_text');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->boolean('is_completed')->default(false);
            $table->foreignUuid('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();

            $table->index(['ticket_id', 'priority', 'is_completed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_counseling_points');
    }
};
