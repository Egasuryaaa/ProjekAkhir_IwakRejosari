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
        if (!Schema::hasTable('orders') || !Schema::hasTable('users')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('payment_proof_uploaded_at');
            }

            if (!Schema::hasColumn('orders', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at');
            }

            try {
                $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
            } catch (\Throwable $e) {
                // Constraint already exists or cannot be applied in current state.
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            try {
                $table->dropForeign(['verified_by']);
            } catch (\Throwable $e) {
                // Ignore if FK does not exist.
            }

            $columnsToDrop = [];

            if (Schema::hasColumn('orders', 'verified_at')) {
                $columnsToDrop[] = 'verified_at';
            }

            if (Schema::hasColumn('orders', 'verified_by')) {
                $columnsToDrop[] = 'verified_by';
            }

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
