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
        Schema::create('vendor_availabilities', function (Blueprint $table) {
            $table->id();

            // Link to vendor (or any user role you use)
            $table->unsignedBigInteger('vendor_id');
            $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');

            // Day of week (0 = Sunday, 6 = Saturday)
            $table->unsignedTinyInteger('day_of_week')->nullable();

            $table->date('start_date');
            $table->date('end_date');

            // Start & End times for availability
            $table->time('start_time');
            $table->time('end_time');

            // Optional fields
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['vendor_id', 'day_of_week']);
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_availabilities');
    }
};
