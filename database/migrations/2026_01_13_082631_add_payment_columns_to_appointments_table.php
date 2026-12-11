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
            $table->decimal('first_payment', 10, 2)
                  ->nullable()
                  ->after('status');

            $table->decimal('final_payment', 10, 2)
                ->nullable()
                ->after('paid_at');

            $table->string('final_payment_status')
                ->default('pending')
                ->after('final_payment');

            $table->timestamp('final_payment_paid_at')
                ->nullable()
                ->after('final_payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'first_payment',
                'final_payment',
                'final_payment_status',
                'final_payment_paid_at',
            ]);
        });
    }
};
