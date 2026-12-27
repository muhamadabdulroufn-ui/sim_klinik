<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('consultations')) {
            Schema::table('consultations', function (Blueprint $table): void {
                if (! Schema::hasColumn('consultations', 'replied_by')) {
                    $table->foreignId('replied_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
                }

                if (! Schema::hasColumn('consultations', 'replied_at')) {
                    $table->timestamp('replied_at')->nullable()->after('replied_by');
                    $table->index('replied_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('consultations')) {
            Schema::table('consultations', function (Blueprint $table): void {
                if (Schema::hasColumn('consultations', 'replied_at')) {
                    $table->dropIndex(['replied_at']);
                    $table->dropColumn('replied_at');
                }

                if (Schema::hasColumn('consultations', 'replied_by')) {
                    $table->dropConstrainedForeignId('replied_by');
                }
            });
        }
    }
};
