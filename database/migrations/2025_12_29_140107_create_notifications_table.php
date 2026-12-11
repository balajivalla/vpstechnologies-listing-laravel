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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            
            // The user who will receive the notification (admin)
            $table->unsignedBigInteger('vendor_id');
            
            // The user who created the listing (vendor)
            $table->unsignedBigInteger('creator_id')->nullable();
            
            // Related listing
            $table->unsignedBigInteger('listing_id')->nullable();
            
            $table->string('type')->nullable(); // e.g., listing_created, listing_status
            $table->boolean('is_read')->default(false);
            
            $table->timestamps();

            // Foreign keys
            $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('listing_id')->references('id')->on('listings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
