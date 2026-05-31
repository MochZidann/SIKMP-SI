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
        Schema::create('sales', function (Blueprint $table) {    $table->id();
            $table->string('transactionId')->unique();
            $table->integer('cashierId')->nullable();
            $table->bigInteger('subtotal');
            $table->bigInteger('discount');
            $table->bigInteger('tax');
            $table->bigInteger('total');
            $table->string('paymentMethod')->default('TUNAI');
            $table->string('status')->default('SUCCESS');
            $table->boolean('isSynced')->default(false);
            $table->bigInteger('createdAtEpochMs');
            $table->timestamps();

            $table->index('createdAtEpochMs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
