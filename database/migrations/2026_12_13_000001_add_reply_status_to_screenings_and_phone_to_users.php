<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone', 25)->nullable()->after('email');
            });
        }

        Schema::table('screenings', function (Blueprint $table) {
            if (! Schema::hasColumn('screenings', 'status')) {
                $table->string('status', 24)->default('menunggu')->index()->after('is_emergency');
            }
            if (! Schema::hasColumn('screenings', 'replied_by')) {
                $table->foreignId('replied_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('screenings', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('replied_by');
            }
            if (! Schema::hasColumn('screenings', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('replied_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            if (Schema::hasColumn('screenings', 'replied_by')) {
                $table->dropConstrainedForeignId('replied_by');
            }
            $columns = array_filter([
                Schema::hasColumn('screenings', 'status') ? 'status' : null,
                Schema::hasColumn('screenings', 'replied_at') ? 'replied_at' : null,
                Schema::hasColumn('screenings', 'completed_at') ? 'completed_at' : null,
            ]);
            if ($columns) {
                $table->dropColumn($columns);
            }
        });

        if (Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }
    }
};
