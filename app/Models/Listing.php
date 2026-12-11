<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Mindtwo\Appointment\Traits\HasAppointments;
use App\Models\Appointment;

class Listing extends Model
{
    //use HasAppointments;

    protected $fillable = ['vendor_id', 'category_id', 'custom_service_name', 'description', 
                            'featured_image','place_id',
                            'latitude', 'longitude', 'address', 'colony', 'area',
                            'pincode', 'state', 'city', 'status', 'youtube_links', 'experience', 'location_verified_by', 'location_verified_user_id','price'];
    
    // protected $casts = [
    //     'youtube_links' => 'array',
    // ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function subcategories()
    {
        return $this->belongsToMany(Subcategory::class, 'listing_subcategory', 'listing_id', 'subcategory_id');
    }

    public function portfolioImages()
    {
        return $this->hasMany(ListingPortfolioImage::class);
    }

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    //vijaya worked on 18-Dec-2025
   public function reviews()
    {
        return $this->hasMany(Reviews::class)
            ->where('is_approved', 1)
            ->whereNull('deleted_at');
    }

     public function analytics()
    {
        return $this->hasMany(ListingAnalytics::class);
    }

    /*public function appointments()
    {
        return $this->morphMany(Appointment::class, 'linkable');
    }*/

    public function vendorAvailabilities() //Balaji 26-Dec-2025
    {
        return $this->hasMany(\App\Models\VendorAvailability::class, 'vendor_id', 'vendor_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'invitee_id', 'vendor_id'); // Balaji 26-Dec-2025 added invitee_id removed vendor_id
    }


    public function portfolioImage()
    {
        return $this->hasOne(ListingPortfolioImage::class, 'listing_id');
    }
    //vijaya worked on 18-Dec-2025 end

    public function allReviews()
    {
        return $this->hasMany(Reviews::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(\App\Models\Reviews::class)
            ->where('is_approved', 1)
            ->whereNull('deleted_at');
    }
    
    public function getAverageRatingAttribute()
    {
        return round($this->approvedReviews()->avg('rating') ?? 0, 1);
    }

    public function getReviewsCountAttribute()
    {
        return $this->approvedReviews()->count();
    }
}
