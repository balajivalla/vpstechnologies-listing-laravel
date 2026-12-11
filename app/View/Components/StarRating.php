<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StarRating extends Component
{
    public float $rating;

    public function __construct($rating)
    {
        $this->rating = (float) $rating;
    }

    public function render()
    {
        return view('components.star-rating');
    }
}