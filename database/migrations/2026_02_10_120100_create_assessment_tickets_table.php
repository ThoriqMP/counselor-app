<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('counselor_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignUuid('instrument_id')->nullable()->constrained()->nullOnDelete();

            $table->string('full_name');
            $table->date('birth_date');
            $table->text('address');
            $table->string('parent_name')->nullable();

            $table->string('access_code')->nullable()->unique();
            $table->uuid('access_token')->nullable()->unique();

            $table->enum('status', ['draft', 'pending', 'in_progress', 'completed', 'escalated'])->default('draft');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('total_score')->nullable();
            $table->integer('max_score')->nullable();

            $table->timestamps();

            $table->index(['counselor_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_tickets');
    }
};
