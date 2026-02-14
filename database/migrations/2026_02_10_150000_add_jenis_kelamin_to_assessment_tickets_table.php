<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assessment_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('assessment_tickets', 'jenis_kelamin')) {
                return;
            }

            $table->string('jenis_kelamin')->nullable()->after('birth_date');
        });
    }

    public function down(): void
    {
        Schema::table('assessment_tickets', function (Blueprint $table) {
            if (! Schema::hasColumn('assessment_tickets', 'jenis_kelamin')) {
                return;
            }

            $table->dropColumn('jenis_kelamin');
        });
    }
};
