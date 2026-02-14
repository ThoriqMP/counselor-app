<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (Schema::hasColumn('questions', 'bobot')) {
                return;
            }

            $table->decimal('bobot', 8, 4)->default(1)->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (! Schema::hasColumn('questions', 'bobot')) {
                return;
            }

            $table->dropColumn('bobot');
        });
    }
};
