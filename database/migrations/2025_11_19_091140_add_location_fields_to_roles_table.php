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
        Schema::table('roles', function (Blueprint $table) {
            $table->unsignedBigInteger('state_id')->nullable()->after('guard_name');
            $table->unsignedBigInteger('city_id')->nullable()->after('state_id');
            $table->unsignedBigInteger('mandal_id')->nullable()->after('city_id');

            $table->foreign('state_id')->references('id')->on('states')->onDelete('set null');
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('set null');
            $table->foreign('mandal_id')->references('id')->on('mandals')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropForeign(['state_id']);
            $table->dropForeign(['city_id']);
            $table->dropForeign(['mandal_id']);

            $table->dropColumn(['state_id', 'city_id', 'mandal_id']);
        });
    }
};
