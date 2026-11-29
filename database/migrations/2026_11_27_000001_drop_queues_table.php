<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('medical_records') && Schema::hasColumn('medical_records', 'queue_id')) {
            Schema::table('medical_records', function (Blueprint $table): void {
                try {
                    $table->dropUnique(['queue_id']);
                } catch (\Throwable) {
                }
                $table->dropConstrainedForeignId('queue_id');
            });
        }

        if (Schema::hasTable('reviews') && Schema::hasColumn('reviews', 'queue_id')) {
            Schema::table('reviews', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('queue_id');
            });
        }

        Schema::dropIfExists('queues');
    }

    public function down(): void
    {
        //
    }
};
