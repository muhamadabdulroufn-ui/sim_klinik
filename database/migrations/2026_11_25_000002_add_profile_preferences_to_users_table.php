<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'specialization')) {
                $table->string('specialization', 120)->nullable()->after('role');
            }
            if (! Schema::hasColumn('users', 'preferred_locale')) {
                $table->string('preferred_locale', 5)->default('id')->after('active');
            }
            if (! Schema::hasColumn('users', 'preferred_theme')) {
                $table->string('preferred_theme', 10)->default('light')->after('preferred_locale');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $cols = array_filter(
                ['phone', 'specialization', 'preferred_locale', 'preferred_theme'],
                fn (string $col) => Schema::hasColumn('users', $col),
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
