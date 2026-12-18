<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('retur_barangs');
        Schema::create('retur_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedBigInteger('sale_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('product_name');
            $table->integer('qty')->default(1);
            $table->bigInteger('unit_price')->default(0);
            $table->bigInteger('refund_amount')->default(0);
            $table->string('solution_type')->default('REFUND_TUNAI'); // REFUND_TUNAI, TUKAR_BARANG
            $table->string('reason')->default('KEMASAN_RUSAK');      // KEMASAN_RUSAK, KADALUARSA, CACAT_PRODUK, SALAH_BELI, LAINNYA
            $table->string('stock_action')->default('RESTOCK');        // RESTOCK (masuk stok lagi), DISCARD_RUSAK (barang dibuang/rusak)
            $table->string('status')->default('SELESAI');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retur_barangs');
    }
};