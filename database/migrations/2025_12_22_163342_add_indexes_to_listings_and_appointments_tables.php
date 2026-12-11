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
        /* Schema::table('listings_and_appointments_tables', function (Blueprint $table) {
            //
        }); */
        // listings table indexes
        Schema::table('listings', function (Blueprint $table) {
            $table->index('city', 'idx_listings_city');
            $table->index('category_id', 'idx_listings_category');
        });

        // appointments table indexes
        Schema::table('appointments', function (Blueprint $table) {
            $table->index(['start_date', 'end_date'], 'idx_appointments_dates');
            $table->index(['linkable_id', 'linkable_type'], 'idx_appointments_linkable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /* Schema::table('listings_and_appointments_tables', function (Blueprint $table) {
            //
        }); */
        Schema::table('listings', function (Blueprint $table) {
            $table->dropIndex('idx_listings_city');
            $table->dropIndex('idx_listings_category');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_appointments_dates');
            $table->dropIndex('idx_appointments_linkable');
        });
    }
};
