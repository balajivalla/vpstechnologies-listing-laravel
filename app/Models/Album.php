<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model {
    protected $fillable = ['listing_id', 'featured_image', 'name'];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function photos() {
        return $this->hasMany(AlbumPhoto::class);
    }
}