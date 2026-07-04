<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('product_variants')) {
            Schema::create('product_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                $table->string('nama');
                $table->decimal('harga', 12, 2);
                $table->integer('stok')->default(0);
                $table->boolean('aktif')->default(true);
                $table->timestamps();

                $table->index(['product_id', 'aktif']);
                $table->unique(['product_id', 'nama']);
            });
        }

        Schema::table('cart_items', function (Blueprint $table) {
            if (!Schema::hasColumn('cart_items', 'product_variant_id')) {
                $table->foreignId('product_variant_id')
                    ->nullable()
                    ->after('produk_id')
                    ->constrained('product_variants')
                    ->nullOnDelete();
            }

        });

        // Ganti unique index agar satu produk bisa punya banyak varian berbeda di keranjang.
        if ($this->indexExists('cart_items', 'cart_items_keranjang_id_produk_id_unique')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropUnique('cart_items_keranjang_id_produk_id_unique');
            });
        }

        if (!$this->indexExists('cart_items', 'cart_items_unique_item_variant')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->unique(['keranjang_id', 'produk_id', 'product_variant_id'], 'cart_items_unique_item_variant');
            });
        }

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'product_variant_id')) {
                $table->foreignId('product_variant_id')
                    ->nullable()
                    ->after('produk_id')
                    ->constrained('product_variants')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('order_items', 'nama_varian')) {
                $table->string('nama_varian')->nullable()->after('nama_produk');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'nama_varian')) {
                $table->dropColumn('nama_varian');
            }

            if (Schema::hasColumn('order_items', 'product_variant_id')) {
                $table->dropConstrainedForeignId('product_variant_id');
            }
        });

        Schema::table('cart_items', function (Blueprint $table) {
            if (Schema::hasColumn('cart_items', 'product_variant_id')) {
                $table->dropConstrainedForeignId('product_variant_id');
            }
        });

        if ($this->indexExists('cart_items', 'cart_items_unique_item_variant')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropUnique('cart_items_unique_item_variant');
            });
        }

        if (!$this->indexExists('cart_items', 'cart_items_keranjang_id_produk_id_unique')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->unique(['keranjang_id', 'produk_id']);
            });
        }

        Schema::dropIfExists('product_variants');
    }

    /**
     * Cek apakah index tertentu ada pada tabel.
     */
    private function indexExists(string $table, string $indexName): bool
    {
        if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $indexName)) {
            return false;
        }

        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            $rows = DB::select("PRAGMA index_list('{$table}')");

            foreach ($rows as $row) {
                if (($row->name ?? null) === $indexName) {
                    return true;
                }
            }

            return false;
        }

        if ($driver === 'pgsql') {
            $result = DB::selectOne(
                'SELECT COUNT(1) AS total FROM pg_indexes WHERE schemaname = current_schema() AND tablename = ? AND indexname = ?',
                [$table, $indexName]
            );

            return (int) ($result->total ?? 0) > 0;
        }

        // MySQL/MariaDB fallback.
        $databaseName = DB::getDatabaseName();

        $result = DB::selectOne(
            'SELECT COUNT(1) AS total FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ?',
            [$databaseName, $table, $indexName]
        );

        return (int) ($result->total ?? 0) > 0;
    }
};
