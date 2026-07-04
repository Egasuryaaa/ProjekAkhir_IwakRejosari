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
        Schema::create('collector_pricings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collector_id')->constrained('collectors')->onDelete('cascade');
            $table->string('jenis_ikan', 100);
            $table->enum('ukuran', ['kecil', 'sedang', 'besar', 'jumbo']);
            $table->decimal('harga_per_kg', 12, 2);
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['collector_id', 'jenis_ikan', 'ukuran'], 'collector_pricings_unique_collector_fish_size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collector_pricings');
    }
};
