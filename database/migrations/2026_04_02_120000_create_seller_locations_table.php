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
        Schema::create('seller_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->string('nama_usaha');
            $table->text('deskripsi')->nullable();
            $table->text('alamat_lengkap');
            $table->string('provinsi');
            $table->string('kota');
            $table->string('kecamatan');
            $table->string('kode_pos', 10);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('aktif')->default(true);
            $table->json('jam_operasional')->nullable();
            $table->string('telepon', 20);
            $table->json('foto')->nullable();
            $table->enum('jenis_penjual', ['nelayan', 'pembudidaya', 'grosir', 'ritel'])->default('ritel');

            $table->timestamps();

            $table->index(['aktif', 'jenis_penjual']);
            $table->index(['provinsi', 'kota', 'kecamatan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_locations');
    }
};
