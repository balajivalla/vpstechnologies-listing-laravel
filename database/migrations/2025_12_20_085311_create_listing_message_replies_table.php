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
        Schema::create('listing_message_replies', function (Blueprint $table) {
            $table->id();
            // Parent message
            $table->foreignId('listing_message_id')
                  ->constrained('listing_messages')
                  ->cascadeOnDelete();

            // Who sent the reply (user or vendor)
            $table->foreignId('sender_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->text('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_message_replies');
    }
};
