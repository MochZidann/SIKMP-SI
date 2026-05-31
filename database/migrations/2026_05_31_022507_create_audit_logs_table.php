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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('userId')->nullable();
            $table->string('action');
            $table->string('entity');
            $table->integer('entityId')->nullable();
            $table->text('detail')->nullable();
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
        Schema::dropIfExists('audit_logs');
    }
};
