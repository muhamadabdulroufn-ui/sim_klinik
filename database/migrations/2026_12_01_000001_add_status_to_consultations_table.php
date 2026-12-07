<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('consultations') && ! Schema::hasColumn('consultations', 'status')) {
            Schema::table('consultations', function (Blueprint $table): void {
                $table->string('status', 20)->default('ongoing')->after('whatsapp_url');
                $table->index('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('consultations') && Schema::hasColumn('consultations', 'status')) {
            Schema::table('consultations', function (Blueprint $table): void {
                $table->dropIndex(['status']);
                $table->dropColumn('status');
            });
        }
    }
};
