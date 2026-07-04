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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

            // Tidak di-FK-kan di migration ini karena domain fish_farm/collector ditambahkan belakangan.
            $table->unsignedBigInteger('fish_farm_id')->nullable();
            $table->unsignedBigInteger('collector_id')->nullable();

            $table->string('appointment_type')->nullable();
            $table->decimal('estimated_weight', 10, 2)->nullable();
            $table->decimal('berat_aktual', 10, 2)->nullable();
            $table->decimal('total_aktual', 14, 2)->nullable();
            $table->string('kualitas_ikan')->nullable();
            $table->text('catatan_selesai')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->decimal('price_per_kg', 12, 2)->nullable();
            $table->decimal('harga_final', 12, 2)->nullable();
            $table->decimal('total_final', 14, 2)->nullable();
            $table->text('whatsapp_summary')->nullable();
            $table->timestamp('whatsapp_sent_at')->nullable();

            $table->dateTime('tanggal_janji');
            $table->string('waktu_janji')->nullable();
            $table->string('tujuan')->nullable();
            $table->text('pesan_pemilik')->nullable();
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->text('catatan_collector')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
