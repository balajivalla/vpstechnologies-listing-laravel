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
        Schema::table('listings', function (Blueprint $table) {
            $table->string('place_id')->nullable()->after('featured_image');
            $table->decimal('latitude', 21, 18)->nullable()->after('place_id');
            $table->decimal('longitude', 21, 18)->nullable()->after('latitude');
            $table->string('address')->nullable()->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['place_id', 'latitude', 'longitude', 'address']);
        });
    }
};
