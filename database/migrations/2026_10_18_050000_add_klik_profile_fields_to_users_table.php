<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 24)->default('member')->index();
            $table->boolean('active')->default(true)->index();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('bpjs', 13)->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();
            $table->string('gender', 16)->nullable();
            $table->string('medical_record_number', 32)->nullable()->unique();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nik']);
            $table->dropUnique(['medical_record_number']);
            $table->dropIndex(['role']);
            $table->dropIndex(['active']);
            $table->dropColumn([
                'role',
                'active',
                'nik',
                'bpjs',
                'birth_place',
                'birth_date',
                'address',
                'gender',
                'medical_record_number',
                'deleted_at',
            ]);
        });
    }
};
