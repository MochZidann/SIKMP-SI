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
        Schema::create('settings', function (Blueprint $table) {
            $table->id(); // Tetap gunakan ID 1
            $table->string('koperasiName')->default('');
            $table->text('koperasiAddress')->nullable();
            $table->string('koperasiPhone')->default('');
            $table->double('taxPercent')->default(0);
            $table->double('discountPercent')->default(0);
            $table->double('shuParameter')->default(0);
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->boolean('isSynced')->default(false);
            $table->bigInteger('updatedAtEpochMs');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
