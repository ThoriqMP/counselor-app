<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('domain_pekerjaan')->nullable()->after('is_active');
            $table->string('lokasi_kerja')->nullable()->after('domain_pekerjaan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['domain_pekerjaan', 'lokasi_kerja']);
        });
    }
};
