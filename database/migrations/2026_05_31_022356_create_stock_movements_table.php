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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->integer('productId');
            $table->integer('userId')->nullable();
            $table->string('type'); // IN, OUT, ADJUST, SALE
            $table->integer('quantityDelta');
            $table->text('note')->nullable();
            $table->boolean('isSynced')->default(false);
            $table->bigInteger('createdAtEpochMs');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
