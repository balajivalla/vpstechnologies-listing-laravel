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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('final_amount', 10, 2)
                ->nullable()
                ->after('amount');
            $table->enum('final_amount_pay_status', ['CREATED','PAID','ACTIVE','FAILED','EXPIRED','REFUNDED'])->default('CREATED');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['final_amount', 'final_amount_pay_status']);
        });
    }
};
