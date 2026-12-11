<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Traits\EmailNotificationTrait;

use Illuminate\Http\Request;
use App\Models\Listing;

use App\Models\User;
// Roopesh Krishna 28-Dec-2025 start
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
// Roopesh Krishna 28-Dec-2025 end

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ListingApprovalController extends Controller
{
    use AuthorizesRequests;
    use EmailNotificationTrait;

    public function index()
    {
        $listings = Listing::with('vendor', 'category')->orderBy('created_at', 'desc')->get();
        // Example: show only pending listings
        //$listings = Listing::orderBy('created_at', 'desc')->get();

        return view('admin.listings.index', compact('listings'));
    }

    // public function approve(Listing $listing)
    // {
    //     $listing->update(['status' => 'approved']);
    //     //dd("Approved");
    //     $user = auth()->user();
    //     $vendor = User::find($listing->vendor_id);

    //     $adminEmails = User::role('admin')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar
    //     $staffEmails = User::role('staff')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar
    //     //dd($adminEmails);

    //     $recipients = [];
    //     if ($user->hasRole('admin')) {
    //         // Admin approved: send to vendor and admin
    //         $recipients = array_merge($recipients, $adminEmails);
    //     } elseif ($user->hasRole('staff')) {
    //         // Staff approved: send to vendor, admin(s), and staff
    //         $recipients = array_merge($recipients, $adminEmails, $staffEmails);
    //     }

    //     // Remove duplicates just in case
    //     $recipients = array_unique($recipients);
    //     //dd($recipients);
    //     $emailData = [
    //         'subject'     => 'Listing Approved',
    //         'name'        => $vendor->name,
    //         'messageText' => "Your listing <b>'{$listing->custom_service_name}'</b> has been approved."
    //     ];

    //     // Send to Vendor
    //     $this->sendEmailNotification($vendor->email, $emailData['subject'], 'admin.emails.listing-status', $emailData);

    //     // Send to Admin or Admin or Staff
    //     foreach ($recipients as $email => $name) {
    //         //Mail::to($email)->send(new ListingApprovedMail($listing, $user));
    //         //dd($email);
    //         $sendingEmail = $this->sendEmailNotification($email, "Vendor's with name '{$vendor->name}' Listing has heen Approved", 'admin.emails.listing-status', [
    //             'subject'     => "Vendor Listing Approved",
    //             'name'        => $name,
    //             'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor with name <b>'{$vendor->name}'</b> has been approved."
    //         ]);

    //         //dd($sendingEmail);
    //     }
        
    //     //dd("Emails Sent");
    //     return redirect()->back(fallback: route('admin.listings.index'))
    //              ->with('success', 'Listing approved.');
    //     return back()->with('success', 'Listing approved.');
    // }

    // public function reject(Listing $listing)
    // {
    //     $listing->update(['status' => 'rejected']);
    //     //dd("Rejected");
    //     $user = auth()->user();
    //     $vendor = User::find($listing->vendor_id);

    //     $adminEmails = User::role('admin')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar
    //     $staffEmails = User::role('staff')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar
    //     //dd($adminEmails);

    //     $recipients = [];
    //     if ($user->hasRole('admin')) {
    //         // Admin approved: send to vendor and admin
    //         $recipients = array_merge($recipients, $adminEmails);
    //     } elseif ($user->hasRole('staff')) {
    //         // Staff approved: send to vendor, admin(s), and staff
    //         $recipients = array_merge($recipients, $adminEmails, $staffEmails);
    //     }

    //     // Remove duplicates just in case
    //     $recipients = array_unique($recipients);
    //     //$vendor = User::find($listing->vendor_id);
    //     //$adminEmail = config('mail.from.address');

    //     $emailData = [
    //         'subject'     => 'Listing Rejected',
    //         'name'        => $vendor->name,
    //         'messageText' => "Your listing <b>'{$listing->custom_service_name}'</b> has been rejected."
    //     ];

    //     // Send to Vendor
    //     $this->sendEmailNotification($vendor->email, $emailData['subject'], 'admin.emails.listing-status', $emailData);

    //     // Send to Admin or Admin or Staff
    //     foreach ($recipients as $email => $name) {
    //         //Mail::to($email)->send(new ListingApprovedMail($listing, $user));
    //         //dd($email);
    //         // $sendingEmail = $this->sendEmailNotification($email, "Vendor Listing Approved", 'admin.emails.listing-status', [
    //         //     'subject'     => "Vendor Listing Approved",
    //         //     'name'        => $name,
    //         //     'messageText' => "The listing '{$listing->custom_service_name}' of vendor with name '{$vendor->name}' has been approved."
    //         // ]);
    //         $sendingEmail = $this->sendEmailNotification($email, "Vendor's with name {$vendor->name}'s Listing has been Rejected", 'admin.emails.listing-status', [
    //             'subject'     => "Vendor Listing Rejected",
    //             'name'        => $name,
    //             'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor with name <b>'{$vendor->name}'</b> has been rejected."
    //         ]);

    //         //dd($sendingEmail);
    //     }

    //     return redirect()->back(fallback: route('admin.listings.index'))
    //              ->with('success', 'Listing rejected.');
    //     return back()->with('success', 'Listing rejected.');
    // }

    // Roopesh krishna 28-Dec-2025 start
    // public function approve(Listing $listing)
    // {
    //     $listing->update(['status' => 'approved']);

    //     $user = auth()->user();
    //     $vendor = User::find($listing->vendor_id);

    //     // 1️⃣ Create notification for vendor
    //     // Notification::create([
    //     //     'listing_id' => $listing->id,
    //     //     'vendor_id'  => $vendor->id,
    //     //     'message'    => "Your listing '{$listing->custom_service_name}' has been approved.",
    //     //     'is_read'    => false,
    //     // ]);
    //     Notification::create([
    //         'listing_id' => $listing->id,
    //         'vendor_id'  => $vendor->id,   // ONLY vendor
    //         'message'    => "Your listing '{$listing->custom_service_name}' has been approved.",
    //         'is_read'    => false,
    //         'type'       => 'approved',    // or 'rejected'
    //     ]);

    //     // 2️⃣ Email logic (same as before)
    //     $adminEmails = User::role('admin')->pluck('name', 'email')->toArray();
    //     $staffEmails = User::role('staff')->pluck('name', 'email')->toArray();

    //     $recipients = [];
    //     if ($user->hasRole('admin')) {
    //         $recipients = array_merge($recipients, $adminEmails);
    //     } elseif ($user->hasRole('staff')) {
    //         $recipients = array_merge($recipients, $adminEmails, $staffEmails);
    //     }

    //     $recipients = array_unique($recipients);

    //     $emailData = [
    //         'subject'     => 'Listing Approved',
    //         'name'        => $vendor->name,
    //         'messageText' => "Your listing <b>'{$listing->custom_service_name}'</b> has been approved."
    //     ];

    //     // Send email to vendor
    //     $this->sendEmailNotification($vendor->email, $emailData['subject'], 'admin.emails.listing-status', $emailData);

    //     // Send email to admin/staff
    //     foreach ($recipients as $email => $name) {
    //         $this->sendEmailNotification($email, "Vendor's listing '{$vendor->name}' approved", 'admin.emails.listing-status', [
    //             'subject' => "Vendor Listing Approved",
    //             'name' => $name,
    //             'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor <b>'{$vendor->name}'</b> has been approved."
    //         ]);
    //     }

    //     return redirect()->back(fallback: route('admin.listings.index'))
    //                     ->with('success', 'Listing approved and vendor notified.');
    // }

    // public function reject(Listing $listing)
    // {
    //     $listing->update(['status' => 'rejected']);

    //     $user = auth()->user();
    //     $vendor = User::find($listing->vendor_id);

    //     // 1️⃣ Create notification for vendor
    //     Notification::create([
    //         'listing_id' => $listing->id,
    //         'vendor_id'  => $vendor->id,   // ONLY vendor
    //         'message'    => "Your listing '{$listing->custom_service_name}' has been rejected.",
    //         'is_read'    => false,
    //         'type'       => 'rejected',    // or 'rejected'
    //     ]);

    //         // 2️⃣ Email logic (same as before)
    //         $adminEmails = User::role('admin')->pluck('name', 'email')->toArray();
    //         $staffEmails = User::role('staff')->pluck('name', 'email')->toArray();

    //         $recipients = [];
    //         if ($user->hasRole('admin')) {
    //             $recipients = array_merge($recipients, $adminEmails);
    //         } elseif ($user->hasRole('staff')) {
    //             $recipients = array_merge($recipients, $adminEmails, $staffEmails);
    //         }

    //         $recipients = array_unique($recipients);

    //         $emailData = [
    //             'subject'     => 'Listing Rejected',
    //             'name'        => $vendor->name,
    //             'messageText' => "Your listing <b>'{$listing->custom_service_name}'</b> has been rejected."
    //         ];

    //         // Send email to vendor
    //         $this->sendEmailNotification($vendor->email, $emailData['subject'], 'admin.emails.listing-status', $emailData);

    //         // Send email to admin/staff
    //         foreach ($recipients as $email => $name) {
    //             $this->sendEmailNotification($email, "Vendor's listing '{$vendor->name}' rejected", 'admin.emails.listing-status', [
    //                 'subject' => "Vendor Listing Rejected",
    //                 'name' => $name,
    //                 'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor <b>'{$vendor->name}'</b> has been rejected."
    //             ]);
    //         }

    //         return redirect()->back(fallback: route('admin.listings.index'))
    //                         ->with('success', 'Listing rejected and vendor notified.');
    // } 
    // Roopesh krishna 28-Dec-2025 end

    // Roopesh krishna 30-Dec-2025 start
    
    public function approve(Listing $listing)
    {
        $listing->update(['status' => 'approved']);
        $vendor = User::find($listing->vendor_id);
        $adminUser = auth()->user();

        // Notification for vendor
        Notification::create([
            'listing_id'  => $listing->id,
            'receiver_id' => $vendor->id,
            'creator_id'  => $adminUser->id,
            'type'        => 'approved',
            'is_read'     => false,
        ]);

        // Email to vendor
        $this->sendEmailNotification(
            $vendor->email,
            'Listing Approved',
            'admin.emails.listing-status',
            [
                'subject' => 'Listing Approved',
                'name'    => $vendor->name,
                'messageText' => "Your listing <b>'{$listing->custom_service_name}'</b> has been approved."
            ]
        );

        // Notify admin/staff if needed (optional)
        $recipients = User::role(['admin','staff'])->pluck('email')->toArray();
        foreach ($recipients as $email) {
            $this->sendEmailNotification(
                $email,
                "Vendor's listing '{$vendor->name}' approved",
                'admin.emails.listing-status',
                [
                    'subject' => 'Vendor Listing Approved',
                    'name'    => $vendor->name,
                    'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor <b>'{$vendor->name}'</b> has been approved."
                ]
            );
        }

        return redirect()->back()->with('success', 'Listing approved and vendor notified.');
    }


    public function reject(Listing $listing)
    {
        $listing->update(['status' => 'rejected']);
        $vendor = User::find($listing->vendor_id);
        $adminUser = auth()->user();

        // Notification for vendor
        Notification::create([
            'listing_id'  => $listing->id,
            'receiver_id' => $vendor->id,
            'creator_id'  => $adminUser->id,
            'type'        => 'rejected',
            'is_read'     => false,
        ]);

        // Email to vendor
        $this->sendEmailNotification(
            $vendor->email,
            'Listing Rejected',
            'admin.emails.listing-status',
            [
                'subject' => 'Listing Rejected',
                'name'    => $vendor->name,
                'messageText' => "Your listing <b>'{$listing->custom_service_name}'</b> has been rejected."
            ]
        );

        // Notify admin/staff if needed (optional)
        $recipients = User::role(['admin','staff'])->pluck('email')->toArray();
        foreach ($recipients as $email) {
            $this->sendEmailNotification(
                $email,
                "Vendor's listing '{$vendor->name}' rejected",
                'admin.emails.listing-status',
                [
                    'subject' => 'Vendor Listing Rejected',
                    'name'    => $vendor->name,
                    'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor <b>'{$vendor->name}'</b> has been rejected."
                ]
            );
        }

        return redirect()->back()->with('success', 'Listing rejected and vendor notified.');
    }

    
    // Roopesh krishna 30-Dec-2025 end

    public function toggleStatus(Listing $listing)
    {
        // Only admin or staff should be able to do this
        //dd("Hello");
        $this->authorize('approveReject', $listing);
        //dd("Hello");
        // Toggle logic
        if ($listing->status === 'approved') {
            $listing->status = 'rejected';
        } else {
            $listing->status = 'approved';
        }

        $listing->save();
        //dd($listing->status);
        $vendor = User::find($listing->vendor_id);
        $adminEmail = config('mail.from.address');

        $emailData = [
            'subject'     => 'Listing ' . ucfirst($listing->status),
            'name'        => $vendor->name,
            'messageText' => "Your listing '{$listing->title}' has been " . $listing->status . "."
        ];

        // Send to Vendor
        $this->sendEmailNotification($vendor->email, $emailData['subject'], 'admin.emails.listing-status', $emailData);

        // Send to Admin
        $this->sendEmailNotification($adminEmail, "Vendor Listing " . ucfirst($listing->status), 'emails.listing-status', [
            'subject'     => "Vendor Listing " . ucfirst($listing->status),
            'name'        => "Admin",
            'messageText' => "The listing '{$listing->title}' by {$vendor->name} has been " . $listing->status . "."
        ]);

        return back()->with('success', "Listing status changed to {$listing->status}.");
    }

    public function verifyLocation(Request $request, Listing $listing)
    {
        $user = auth()->user();

        $listing->location_verified_by = $user->hasRole('super-admin')
                                                ? 'super-admin'
                                                : ($user->hasRole('admin')
                                                    ? 'admin'
                                                    : 'staff');

        $listing->location_verified_by_user_id = $user->id;
        $listing->save();

        return back()->with('success', 'Location has been verified successfully!');
    }
}
