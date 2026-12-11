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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // User relationship
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Order relationship
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            
            $table->string('cf_payment_id')->unique();
            $table->string('method')->nullable();   // card, upi
            $table->decimal('amount', 10, 2);
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
