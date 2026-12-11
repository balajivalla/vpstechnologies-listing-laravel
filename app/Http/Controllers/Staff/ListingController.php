<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;

use App\Traits\EmailNotificationTrait;

class ListingController extends Controller
{
    use EmailNotificationTrait;

    public function index()
    {
        // Only pending or all, depending on your need
        $listings = Listing::with('vendor', 'category')
            ->latest()
            ->get();

        return view('staff.listings.index', compact('listings'));
    }

    public function show(Listing $listing)
    {
        return view('staff.listings.show', compact('listing'));
    }

    public function approve(Listing $listing)
    {
        if (!auth()->user()->hasRole('staff')) {
            abort(403, 'Unauthorized action.');
        }

        $listing->status = 'approved';
        $listing->save();
        
        $user = auth()->user();
        $vendor = User::find($listing->vendor_id);
        $adminEmails = User::role('admin')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar
        $staffEmails = User::role('staff')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar

        $recipients = [];
        if ($user->hasRole('admin')) {
            // Admin approved: send to vendor and admin
            $recipients = array_merge($recipients, $adminEmails);
        } elseif ($user->hasRole('staff')) {
            // Staff approved: send to vendor, admin(s), and staff
            $recipients = array_merge($recipients, $adminEmails, $staffEmails);
        }
        
        // Remove duplicates just in case
        $recipients = array_unique($recipients);
        //dd($recipients);
        
        $emailData = [
            //'subject'     => 'Listing Approved by Staff with name ' . auth()->user()->name,
            'subject'     => 'Your Listing has been Approved',
            'name'        => $vendor->name,
            'messageText' => "Your listing '{$listing->custom_service_name}' has been approved."
        ];

        // Send to Vendor
        $this->sendEmailNotification($vendor->email, $emailData['subject'], 'admin.emails.listing-status', $emailData);
        
        
        // Send to Admin or Admin or Staff
        foreach ($recipients as $email => $name) {
            //Mail::to($email)->send(new ListingApprovedMail($listing, $user));
            //dd($email);
            // $sendingEmail = $this->sendEmailNotification($email, "Vendor Listing Approved", 'admin.emails.listing-status', [
            //     'subject'     => "Vendor Listing Approved",
            //     'name'        => $name,
            //     'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor with name <b>'{$vendor->name}'</b> has been approved."
            // ]);
            $this->sendEmailNotification($email, "Vendor's Listing with name '{$listing->custom_service_name}' has been Approved by Staff with name " . auth()->user()->name, 'admin.emails.listing-status', [
                'subject'     => "Vendor's Listing with vendor name '{$vendor->name}' has been Approved by Staff with name " . auth()->user()->name,
                'name'        => $name,
                'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor with name <b>'{$vendor->name}'</b> has been approved."
            ]);

            //dd($sendingEmail);
        }
        // Send to Admin
        

        return back()->with('success', "Listing approved successfully.");
    }

    public function reject(Listing $listing, Request $request)
    {
        if (!auth()->user()->hasRole('staff')) {
            abort(403, 'Unauthorized action.');
        }

        $listing->status = 'rejected';
        
        // Optional: store reason for rejection
        if ($request->filled('reason')) {
            $listing->rejection_reason = $request->input('reason');
        }

        $listing->save();
        
        $user = auth()->user();
        $vendor = User::find($listing->vendor_id);
        $adminEmails = User::role('admin')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar
        $staffEmails = User::role('staff')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar
        //dd($adminEmails);

        $recipients = [];
        if ($user->hasRole('admin')) {
            // Admin approved: send to vendor and admin
            $recipients = array_merge($recipients, $adminEmails);
        } elseif ($user->hasRole('staff')) {
            // Staff approved: send to vendor, admin(s), and staff
            $recipients = array_merge($recipients, $adminEmails, $staffEmails);
        }

        // Remove duplicates just in case
        $recipients = array_unique($recipients);
        //$vendor = User::find($listing->vendor_id);
        //$adminEmail = config('mail.from.address');
        
        $emailData = [
            'subject'     => 'Ohh! Your Listing has been Rejected',
            'name'        => $vendor->name,
            'messageText' => "Your listing '{$listing->custom_service_name}' has been rejected."
        ];

        // Send to Vendor
        $this->sendEmailNotification($vendor->email, $emailData['subject'], 'admin.emails.listing-status', $emailData);

        // Send to Admin or Admin or Staff
        foreach ($recipients as $email => $name) {
            //Mail::to($email)->send(new ListingApprovedMail($listing, $user));
            //dd($email);
            // $sendingEmail = $this->sendEmailNotification($email, "Vendor Listing Rejected", 'admin.emails.listing-status', [
            //     'subject'     => "Vendor Listing Rejected",
            //     'name'        => $name,
            //     'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor with name <b>'{$vendor->name}'</b> has been rejected."
            // ]);
            $this->sendEmailNotification($email, "Vendor Listing with name '{$listing->custom_service_name}' has been Rejected by Staff with name " . auth()->user()->name, 'admin.emails.listing-status', [
                'subject'     => "Vendor Listing with name '{$listing->custom_service_name}' has been Rejected by Staff with name " . auth()->user()->name,
                'name'        => "Admin",
                'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor with name <b>'{$vendor->name}'</b> has been rejected."
            ]);

            //dd($sendingEmail);
        }
        
        
        return back()->with('success', "Listing rejected successfully.");
    }

    public function toggleStatus(Listing $listing)
    {
        // Optional: role/permission check
        if (!auth()->user()->hasRole('staff')) {
            abort(403, 'Unauthorized action.');
        }

        $listing->status = $listing->status === 'approved' ? 'rejected' : 'approved';
        $listing->save();

        return back()->with('success', "Listing status changed to {$listing->status}.");
    }
}