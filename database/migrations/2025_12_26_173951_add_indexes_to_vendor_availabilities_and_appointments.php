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
        Schema::table('vendor_availabilities', function (Blueprint $table) {
            $table->index(
                ['vendor_id', 'start_date', 'start_time', 'end_time'],
                'idx_va_slot'
            );
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->index(
                ['invitee_id', 'start_date', 'start_time', 'end_time'],
                'idx_appt_slot'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_availabilities', function (Blueprint $table) {
            $table->dropIndex('idx_va_slot');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_appt_slot');
        });
    }
};
