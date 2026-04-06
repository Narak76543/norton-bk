<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up (): void
    {
        Schema::create('users', function (Blueprint $table) {

        $table->uuid('id')->primary();
        $table->string('username', 50)->unique();
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');

        // ភ្ជាប់ទៅកាន់ Role (Admin, Staff, etc.)
        $table->foreignId('role_id')->nullable()->constrained('roles')->onDelete('set null');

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
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
