<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('users') || Schema::hasColumn('users', 'roles_display')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('roles_display', 500)
                ->nullable()
                ->after('phone')
                ->comment('Comma-separated roles for database visibility');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'roles_display')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('roles_display');
        });
    }
};
