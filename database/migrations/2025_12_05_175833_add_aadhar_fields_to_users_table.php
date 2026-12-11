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
            $table->string('aadhar')->nullable();

            // Verification status fields
            $table->boolean('is_aadhar_verified')->default(false);
            $table->timestamp('aadhar_verified_at')->nullable();

            // Who verified
            $table->enum('aadhar_verified_by', ['super-admin', 'admin', 'staff', 'none' ])
                ->default('none');
            $table->unsignedBigInteger('aadhar_verified_by_user_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'aadhar',
                'is_aadhar_verified',
                'aadhar_verified_at',
                'aadhar_verified_by',
                'aadhar_verified_by_user_id',
            ]);
        });
    }
};
