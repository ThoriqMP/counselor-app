<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_answers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->constrained('assessment_tickets')->onDelete('cascade');
            $table->foreignUuid('question_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('question_option_id')->nullable()->constrained('question_options')->nullOnDelete();
            $table->text('value_text')->nullable();
            $table->integer('numeric_score')->nullable();
            $table->timestamps();

            $table->unique(['ticket_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_answers');
    }
};
