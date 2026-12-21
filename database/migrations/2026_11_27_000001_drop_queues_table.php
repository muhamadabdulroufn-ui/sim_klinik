<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropForeign(['queue_id']);
            $table->dropUnique(['queue_id']);
            $table->dropColumn('queue_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['queue_id']);
            $table->dropColumn('queue_id');
        });

        Schema::dropIfExists('queues');
    }

    public function down(): void
    {
        // biarkan isi down() yang sudah ada
    }
};
