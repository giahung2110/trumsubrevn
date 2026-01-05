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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('username')->unique();
            $table->string('password');
            $table->text('api_token');
            $table->string('balanced');
            $table->string('deposited');
            $table->string('levelMember')->default('member');
            $table->string('roleMember')->default('customer');
            $table->string('statusAccount')->default('Active');
            $table->string('telegram_id');
            $table->string('telegram_status')->default('off');
            $table->text('avatar');
            $table->string('lastLogin');
            $table->string('ipAddress');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
