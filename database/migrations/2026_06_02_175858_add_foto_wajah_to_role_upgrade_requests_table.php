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
        Schema::table('role_upgrade_requests', function (Blueprint $table) {
            $table->string('foto_wajah')->nullable()->after('foto_ktp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('role_upgrade_requests', function (Blueprint $table) {
            $table->dropColumn('foto_wajah');
        });
    }
};
