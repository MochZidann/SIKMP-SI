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
    Schema::table('promos', function (Blueprint $table) {
      $table->string('type')->default('transaksi')->after('validUntilEpochMs');
      $table->unsignedBigInteger('product_id')->nullable()->after('type');
      $table->integer('min_purchase')->nullable()->after('product_id');

      $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('promos', function (Blueprint $table) {
      $table->dropForeign(['product_id']);
      $table->dropColumn(['type', 'product_id', 'min_purchase']);
    });
  }
};
