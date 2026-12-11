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
            $table->boolean('is_aadhar_rejected')->default(false);
            $table->text('aadhar_rejection_reason')->nullable();
            $table->timestamp('aadhar_rejected_at')->nullable();
            $table->unsignedBigInteger('aadhar_rejected_by_user_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_aadhar_rejected',
                'aadhar_rejection_reason',
                'aadhar_rejected_at',
                'aadhar_rejected_user_id',
            ]);
        });
    }
};
