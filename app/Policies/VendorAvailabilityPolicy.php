<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VendorAvailability;

class VendorAvailabilityPolicy
{
    public function update(User $user, VendorAvailability $availability)
    {
        // Only allow the vendor who owns the availability to update
        return $user->id === $availability->vendor_id;
    }

    public function delete(User $user, VendorAvailability $availability)
    {
        return $user->id === $availability->vendor_id;
    }
}