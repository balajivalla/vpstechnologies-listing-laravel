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
            $table->string('event_address_line1')->after('location');
            $table->string('event_address_line2')->nullable()->after('event_address_line1');
            $table->string('event_area')->after('event_address_line2');
            $table->string('event_city')->after('event_area');
            $table->string('event_state')->after('event_city');
            $table->string('event_landmark')->nullable()->after('event_state');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['event_address_line1', 'event_address_line2', 
                                'event_area', 'event_city', 'event_state', 'event_landmark']);
        });
    }
};
