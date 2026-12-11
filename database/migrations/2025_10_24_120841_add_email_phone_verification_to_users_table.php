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
            //$table->string('phone')->nullable()->after('email');
            $table->boolean('is_email_verified')->default(false)->after('email');
            $table->boolean('is_phone_verified')->default(false)->after('phone');
            //$table->timestamp('email_verified_at')->nullable()->after('is_email_verified');
            $table->timestamp('phone_verified_at')->nullable()->after('is_phone_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                //'phone',
                'is_email_verified',
                'is_phone_verified',
                //'email_verified_at',
                'phone_verified_at',
            ]);
        });
    }
};
