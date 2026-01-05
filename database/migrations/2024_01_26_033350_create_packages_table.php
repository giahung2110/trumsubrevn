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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('objectType')->nullable();
            $table->string('objectId')->nullable();
            $table->text('name')->nullable();
            $table->text('details')->nullable();
            $table->text('getUID')->default('off');
            $table->integer('min')->nullable();
            $table->integer('max')->nullable();
            $table->string('member')->nullable();
            $table->string('collaborators')->nullable();
            $table->string('agency')->nullable();
            $table->string('distributor')->nullable();
            $table->string('status')->default('on');
            $table->string('visibility')->default('on');
            $table->string('quantity_status')->default('on');
            $table->string('reaction_status')->default('off');
            $table->text('reaction_data')->nullable();
            $table->string('comments_status')->default('off');
            $table->text('comments_data')->nullable();
            $table->string('minutes_status')->default('off');
            $table->text('minutes_data')->nullable();
            $table->text('providerToken')->nullable();
            $table->text('providerName')->nullable();
            $table->text('providerPayload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
