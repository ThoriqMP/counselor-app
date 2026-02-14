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
        Schema::table('assessment_tickets', function (Blueprint $table) {
            $table->string('pdf_path')->nullable()->after('max_score');
            $table->json('summary_data')->nullable()->after('pdf_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessment_tickets', function (Blueprint $table) {
            $table->dropColumn(['pdf_path', 'summary_data']);
        });
    }
};
