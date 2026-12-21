<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('consultations')) {
            Schema::create('consultations', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
                $table->text('complaint');
                $table->string('duration', 60)->nullable();
                $table->text('whatsapp_url')->nullable();
                $table->timestamps();
                $table->index(['patient_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
