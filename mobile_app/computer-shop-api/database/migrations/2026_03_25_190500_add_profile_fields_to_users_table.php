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
        Schema::table('users', function (Blueprint $table) {
            $table->string('firstname', 100)->nullable()->after('id');
            $table->string('lastname', 100)->nullable()->after('firstname');
            $table->string('firstname_lc', 100)->nullable()->after('lastname');
            $table->string('lastname_lc', 100)->nullable()->after('firstname_lc');
            $table->string('phone_number', 30)->nullable()->after('email');
            $table->string('profile_image')->nullable()->after('phone_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'firstname',
                'lastname',
                'firstname_lc',
                'lastname_lc',
                'phone_number',
                'profile_image',
            ]);
        });
    }
};
