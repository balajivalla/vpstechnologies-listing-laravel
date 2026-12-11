<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlbumPhoto extends Model {
    protected $fillable = ['album_id', 'listing_id', 'file_path', 'user_id', 'is_featured', 'temp_album_name'];

    public function album() {
        return $this->belongsTo(Album::class);
    }
}