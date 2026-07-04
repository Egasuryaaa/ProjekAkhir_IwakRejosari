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
        Schema::create('role_upgrade_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('requested_role'); // penjual_biasa, pengepul, pemilik_tambak

            // Status pengajuan
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Data toko / usaha
            $table->string('nama_toko')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('no_telepon')->nullable();

            // Informasi pribadi
            $table->string('nama_lengkap');
            $table->string('nik', 20)->nullable(); // Nomor KTP
            $table->string('foto_ktp')->nullable(); // Path file KTP

            // Alasan pengajuan
            $table->text('alasan_pengajuan')->nullable();

            // Admin review
            $table->text('catatan_admin')->nullable(); // Alasan approve/reject
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            // Index untuk query cepat
            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_upgrade_requests');
    }
};
