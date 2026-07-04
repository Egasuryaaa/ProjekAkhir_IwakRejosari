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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->integer('stok')->default(0);
            $table->foreignId('kategori_id')->constrained('categories');
            $table->foreignId('penjual_id')->constrained('users');
            $table->json('gambar')->nullable();
            $table->decimal('berat', 8, 2)->nullable();
            $table->enum('jenis_ikan', ['ikan air tawar', 'ikan air laut'])->default('ikan air tawar');
            $table->decimal('rating_rata', 2, 1)->default(0);
            $table->unsignedInteger('jumlah_ulasan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
