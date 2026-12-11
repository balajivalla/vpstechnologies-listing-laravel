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
        Schema::table('notifications', function (Blueprint $table) {
            // Roopesh Krishna 30-Dec-2025 start
            $table->unsignedBigInteger('appointment_id')->nullable()->after('listing_id');
            // Roopesh Krishna 30-Dec-2025 end
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Roopesh Krishna 30-Dec-2025 start
            $table->dropColumn('appointment_id');
            // Roopesh Krishna 30-Dec-2025 end
        });
    }
};
