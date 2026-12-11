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
        Schema::create('album_photos', function (Blueprint $table) {
            $table->id();
            //$table->unsignedBigInteger('album_id')->nullable();
            //$table->unsignedBigInteger('user_id');
            $table->foreignId('album_id')->nullable()->constrained('albums')->onDelete('cascade');
            $table->unsignedBigInteger('listing_id')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('file_path'); // path in S3/local
            $table->boolean('is_featured')->default(false);
            $table->string('temp_album_name')->nullable();
            $table->timestamps();

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('album_photos');
    }
};
