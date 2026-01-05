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
        Schema::create('gateways', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('bankCode')->nullable();
            $table->string('accountName')->nullable();
            $table->string('accountNo')->nullable();
            $table->string('logo')->nullable();
            $table->string('minCharge')->nullable();
            $table->string('password')->nullable();
            $table->string('token')->nullable();
            $table->string('status')->default('on');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gateways');
    }
};
