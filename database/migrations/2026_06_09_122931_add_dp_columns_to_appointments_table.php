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
        Schema::table('appointments', function (Blueprint $table) {
            $table->decimal('dp_amount', 12, 2)->default(10000)->after('status');
            $table->enum('dp_status', ['unpaid', 'pending', 'paid', 'forfeited', 'refunded'])->default('unpaid')->after('dp_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['dp_amount', 'dp_status']);
        });
    }
};
