<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingPortfolioImage extends Model
{
    protected $fillable = ['listing_id', 'file_path', 'user_id', 'file_name'];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    } 
}