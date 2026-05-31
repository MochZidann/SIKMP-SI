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
            $table->string('barcode')->nullable();
            $table->string('name');
            $table->string('category');
            $table->bigInteger('price');
            $table->bigInteger('purchasePrice')->default(0);
            $table->bigInteger('stock');
            $table->bigInteger('minimumStock')->default(0);
            $table->bigInteger('expiredDateEpochMs')->nullable();
            $table->string('imagePath')->nullable();
            $table->boolean('isSynced')->default(false);
            $table->bigInteger('createdAtEpochMs');
            $table->timestamps();

            $table->index('name');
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
