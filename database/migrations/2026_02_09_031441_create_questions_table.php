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
        Schema::create('questions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('content');
            $table->enum('type', ['likert', 'multiple_choice', 'essay']);
            $table->json('options')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('question_options', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('question_id')->constrained()->onDelete('cascade');
            $table->string('label');
            $table->string('value')->nullable();
            $table->integer('score')->nullable();
            $table->unsignedInteger('option_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['question_id', 'option_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('questions');
    }
};
