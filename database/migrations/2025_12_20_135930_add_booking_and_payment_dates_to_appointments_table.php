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
        Schema::table('appointments', function (Blueprint $table) {
            // when booking was requested
            $table->dateTime('booking_requested_on')
                  ->nullable()
                  ->after('created_at');

            // payment due date/time
            $table->dateTime('payment_due_on')
                  ->nullable()
                  ->after('booking_requested_on');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'booking_requested_on',
                'payment_due_on',
            ]);
        });
    }
};
