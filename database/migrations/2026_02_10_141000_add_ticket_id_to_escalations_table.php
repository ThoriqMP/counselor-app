<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $sudahAda = Schema::hasColumn('escalations', 'ticket_id');
            if ($sudahAda) {
                return;
            }

            Schema::rename('escalations', 'escalations_old');

            Schema::create('escalations', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('registration_id')->nullable()->references('id')->on('assessment_registrations')->onDelete('cascade');
                $table->foreignUuid('ticket_id')->nullable()->constrained('assessment_tickets')->onDelete('cascade');
                $table->text('reason');
                $table->foreignUuid('schedule_id')->nullable()->constrained()->onDelete('set null');
                $table->string('status')->default('pending');
                $table->foreignUuid('created_by')->references('id')->on('users')->onDelete('cascade');
                $table->timestamps();

                $table->index('ticket_id');
            });

            DB::statement('
                INSERT INTO escalations (id, registration_id, ticket_id, reason, schedule_id, status, created_by, created_at, updated_at)
                SELECT id, registration_id, NULL, reason, schedule_id, status, created_by, created_at, updated_at
                FROM escalations_old
            ');

            Schema::drop('escalations_old');

            return;
        }

        Schema::table('escalations', function (Blueprint $table) {
            if (! Schema::hasColumn('escalations', 'ticket_id')) {
                $table->foreignUuid('ticket_id')->nullable()->after('registration_id')->constrained('assessment_tickets')->onDelete('cascade');
                $table->index('ticket_id');
            }

            if (Schema::hasColumn('escalations', 'registration_id')) {
                $table->uuid('registration_id')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            if (! Schema::hasColumn('escalations', 'ticket_id')) {
                return;
            }

            Schema::rename('escalations', 'escalations_new');

            Schema::create('escalations', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('registration_id')->references('id')->on('assessment_registrations')->onDelete('cascade');
                $table->text('reason');
                $table->foreignUuid('schedule_id')->nullable()->constrained()->onDelete('set null');
                $table->enum('status', ['pending', 'scheduled', 'completed'])->default('pending');
                $table->foreignUuid('created_by')->references('id')->on('users')->onDelete('cascade');
                $table->timestamps();
            });

            DB::statement('
                INSERT INTO escalations (id, registration_id, reason, schedule_id, status, created_by, created_at, updated_at)
                SELECT id, registration_id, reason, schedule_id, status, created_by, created_at, updated_at
                FROM escalations_new
                WHERE registration_id IS NOT NULL
            ');

            Schema::drop('escalations_new');

            return;
        }

        Schema::table('escalations', function (Blueprint $table) {
            if (Schema::hasColumn('escalations', 'ticket_id')) {
                $table->dropConstrainedForeignId('ticket_id');
                $table->dropColumn('ticket_id');
            }
        });
    }
};
