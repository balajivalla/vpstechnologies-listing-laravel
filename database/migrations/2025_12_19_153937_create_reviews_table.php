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
       Schema::create('reviews', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
              ->constrained('users')
              ->cascadeOnDelete();

        $table->foreignId('vendor_id')
              ->constrained('users')
              ->cascadeOnDelete();

        $table->foreignId('listing_id')
              ->constrained('listings')
              ->cascadeOnDelete();

        $table->tinyInteger('rating'); 
        $table->text('review');

        $table->boolean('is_approved')->default(false);
        $table->timestamps();
    });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
