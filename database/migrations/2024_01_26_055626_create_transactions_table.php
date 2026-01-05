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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('tranCode')->nullable();
            $table->string('typeTran')->nullable();
            $table->string('remark')->nullable();
            $table->string('firstAmount')->nullable();
            $table->string('beforeAmount')->nullable();
            $table->string('afterAmount')->nullable();
            $table->string('detail')->nullable();
            $table->string('ipAddress')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
