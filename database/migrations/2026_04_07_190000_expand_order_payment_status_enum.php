<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('orders') || !Schema::hasColumn('orders', 'status_pembayaran')) {
            return;
        }

        $driver = DB::getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement("ALTER TABLE orders MODIFY COLUMN status_pembayaran ENUM('menunggu','menunggu_verifikasi','dibayar','gagal','dibatalkan') NOT NULL DEFAULT 'menunggu'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('orders') || !Schema::hasColumn('orders', 'status_pembayaran')) {
            return;
        }

        $driver = DB::getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::table('orders')
            ->whereIn('status_pembayaran', ['menunggu_verifikasi', 'dibatalkan'])
            ->update(['status_pembayaran' => 'menunggu']);

        DB::statement("ALTER TABLE orders MODIFY COLUMN status_pembayaran ENUM('menunggu','dibayar','gagal') NOT NULL DEFAULT 'menunggu'");
    }
};
