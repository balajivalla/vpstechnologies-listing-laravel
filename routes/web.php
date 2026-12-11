<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Staff\StaffDashboardController;

//Balaji listing admin, vendor, user and staff users in admin dashboard
use App\Http\Controllers\Admin\UserController;

//Balaji creating and listing services lists
use App\Http\Controllers\ListingController;
use App\Http\Controllers\Admin\ListingApprovalController;
use App\Http\Controllers\Vendor\ListingController as VendorListingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;

use Illuminate\Support\Facades\Http;

use App\Http\Controllers\LocationController;
use App\Http\Controllers\Vendor\AlbumController;
use App\Http\Controllers\Api\Public\LocationController as ApiLocationController;



use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Vendor\VendorAvailabilityController;
use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Staff\StaffAppointmentController;

use App\Http\Controllers\Vendor\VendorOpeningHourController;

use App\Http\Controllers\Admin\RoleManagementController;
use App\Http\Controllers\Admin\PermissionModuleController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\Admin\VendorController;

// Front-End
use App\Http\Controllers\FrontEnd\Vendor\VendorProfileController;
// Roopesh krishna 17-Dec-2025 start
use App\Http\Controllers\FrontEnd\Vendor\HomeController;
// Roopesh krishna 17-Dec-2025 end

use App\Services\BeamsService;

use App\Http\Controllers\Vendor\VendorStatisticsController;
use App\Http\Controllers\Vendor\VendorMessageController;
use App\Http\Controllers\User\UserMessageController;

//vijaya added on 19-DEC-2025 start
use App\Http\Controllers\FrontEnd\ReviewController;

use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Vendor\SearchController;
//vijaya added on 19-DEC-2025 end
// Roopesh krishna 28-Dec-2025 start
use App\Models\Notification;
// Roopesh krishna 28-Dec-2025 end

use App\Http\Controllers\CashfreePaymentController;
use App\Http\Controllers\Admin\OrderRefundController;

use App\Http\Controllers\Api\Auth\AuthenticatedSessionController;

// Route::get('/', function () {
//     return view('welcome');
// })->name('/');
// Roopesh Krishna 10-Dec-2025 start
// Route::get('/', function () {
//     return view('front-end.home');
// })->name('/');
Route::get('/', [HomeController::class, 'index'])->name('/');
// Roopesh Krishna 10-Dec-2025 end

Route::get('/api/v1/reverse-geocode', [ApiLocationController::class, 'reverse']);



// Route::middleware(['web'])->group(function () {

//     // CSRF cookie endpoint (for Next.js)
//     // Route::get('/csrf-cookie', function () {
//     //     return response()->json(['csrf' => true]);
//     // });

//     // Login (SESSION based)
//     Route::post('/api/v1/login', [AuthenticatedSessionController::class, 'store']);

//     // Logout
//     Route::post('/api/v1/logout', [AuthenticatedSessionController::class, 'destroy']);
// });

/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/

/*Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});*/

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

require __DIR__.'/auth.php';


//Balaji auth middleware for different user roles logging check
// Route::middleware(['auth', 'role:admin'])->get('/admin/dashboard', function () {
//     return view('admin.dashboard.admin'); // or just return 'Admin Dashboard';
// });

// routes/web.php
Route::middleware(['auth', 'role:super-admin|admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/admins', [UserController::class, 'admins'])->name('admins');
    Route::get('/users', [UserController::class, 'users'])->name('users');
    Route::get('/vendors', [UserController::class, 'vendors'])->name('vendors');
    Route::get('/staff', [UserController::class, 'staff'])->name('staff');
});

// Route::middleware(['auth', 'role:vendor'])->get('/vendor/dashboard', function () {
//     return view('dashboards.vendor');
// });

Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
    //Route::view('/dashboard', 'dashboards.vendor')->name('dashboard');
});

// Route::middleware(['auth', 'role:user'])->get('/user/dashboard', function () {
//     return view('dashboards.user');
// });

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
    //Route::view('/dashboard', 'dashboards.vendor')->name('dashboard');

    // example listing management routes
    //Route::resource('listings', \App\Http\Controllers\Staff\ListingController::class);
    Route::get('listings', [\App\Http\Controllers\Staff\ListingController::class, 'index'])->name('listings.index');
    //Route::get('listings/{listing}', [\App\Http\Controllers\Staff\ListingController::class, 'show'])->name('listings.show');
    Route::post('listings/{listing}/approve', [\App\Http\Controllers\Staff\ListingController::class, 'approve'])->name('listings.approve');
    Route::post('listings/{listing}/reject', [\App\Http\Controllers\Staff\ListingController::class, 'reject'])->name('listings.reject');
    Route::patch('listings/{listing}/toggle-status', [\App\Http\Controllers\Staff\ListingController::class, 'toggleStatus'])
         ->name('listings.toggle-status');


    Route::get('listings/{listing}', [\App\Http\Controllers\Vendor\ListingController::class, 'show'])->name('listings.show');
});

Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');
//Balaji auth middleware for different user roles logging check end


//Balaji creating and listing services lists
Route::middleware(['auth'])->group(function () {
    //Route::post('/vendor/listings', [VendorListingController::class, 'store'])->name('vendor.listings.store');
});

Route::middleware(['auth', 'role:super-admin|admin'])->prefix('admin')->group(function () {
    Route::get('/listings', [ListingApprovalController::class, 'index'])->name('admin.listings.index');
    Route::post('/listings/{listing}/approve', [ListingApprovalController::class, 'approve'])->name('admin.listings.approve');
    Route::post('/listings/{listing}/reject', [ListingApprovalController::class, 'reject'])->name('admin.listings.reject');

    Route::get('listings/{listing}', [\App\Http\Controllers\Vendor\ListingController::class, 'show'])->name('admin.listings.show');
});

// Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->group(function () {
//     Route::get('/listings', [VendorListingController::class, 'index'])->name('vendor.listings.index');
// });
Route::prefix('vendor')->middleware(['auth', 'role:vendor'])->name('vendor.')->group(function () {
    Route::resource('listings', VendorListingController::class);
});

// Route::middleware(['auth', 'role:super-admin|admin|staff'])->group(function () {
    Route::resource('categories', CategoryController::class);
// });

Route::middleware(['auth', 'role:super-admin|admin|staff'])->group(function () {
    Route::resource('subcategories', SubCategoryController::class);
});


//Balaji creating and listing services lists end




// routes/web.php
Route::middleware(['auth', 'role:admin|staff|vendor'])->group(function () {
    //Route::get('/subcategories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'getSubcategories']);
    Route::get('/subcategories_vendor/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'getSubcategories'])->name('subcategories.get');
    // routes/web.php
    Route::get('/get-location/{pincode}', [LocationController::class, 'getLocation']);
});

Route::post('/vendor/listings/{listing}/portfolio-upload', [VendorListingController::class, 'portfolioUpload'])
    ->name('vendor.listings.portfolio.upload')
    ->middleware(['auth', 'role:vendor']);
Route::delete('/vendor/listings/portfolio-delete/{id}', [VendorListingController::class, 'portfolioDelete'])
    ->name('vendor.listings.portfolio.delete');

/*Route::prefix('vendor')->name('vendor.')->middleware(['auth'])->group(function () {
    // Album photo upload
    Route::post('/albums/upload', [AlbumController::class, 'albumPhotoUpload'])->name('albums.upload');

    // Delete a single photo
    Route::delete('/albums/photo-delete/{photo}', [AlbumController::class, 'deletePhoto'])->name('albums.photo.delete');

    // Optionally delete entire album
    Route::delete('/albums/{album}', [AlbumController::class, 'deleteAlbum'])->name('albums.delete');
});*/

// Album CRUD
Route::prefix('vendor/albums')->middleware('auth')->group(function () {
    Route::post('/upload', [AlbumController::class, 'albumPhotoUpload'])->name('vendor.albums.upload');
    Route::delete('/photo-delete/{photo}', [AlbumController::class, 'deletePhoto'])->name('vendor.albums.photo.delete');
    Route::delete('/delete/{album_id}', [AlbumController::class, 'deleteAlbum'])->name('vendor.albums.delete');
    // routes/web.php
    Route::post('/upload-photo', [AlbumController::class, 'uploadPhotoWhileEdit'])
        ->name('vendor.albums.uploadPhoto');
    // routes/web.php
    Route::delete('delete-photo/{photo}', [AlbumController::class, 'deletePhoto'])
        ->name('vendor.albums.deletePhoto');
});

// Vendor routes
Route::middleware(['auth', 'role:vendor|admin|staff'])->group(function () {
    Route::get('vendor/availabilities', [VendorAvailabilityController::class, 'index'])->name('vendor.availabilities.index');
    Route::post('vendor/availabilities', [VendorAvailabilityController::class, 'store'])->name('vendor.availabilities.store');
    Route::get('vendor/availabilities/{availability}/edit', [VendorAvailabilityController::class, 'edit'])->name('vendor.availabilities.edit');
    Route::put('vendor/availabilities/{availability}', [VendorAvailabilityController::class, 'update'])->name('vendor.availabilities.update');
    Route::delete('vendor/availabilities/{availability}', [VendorAvailabilityController::class, 'destroy'])->name('vendor.availabilities.destroy');
    Route::get('/vendor/availabilities/show', [VendorAvailabilityController::class, 'show'])->name('vendor.availabilities.show');
});


// Admin/Staff - View all vendor availabilities
Route::get('/admin/availabilities', [App\Http\Controllers\Admin\AvailabilityController::class, 'index'])
    ->name('admin.availabilities.index')
    ->middleware(['auth', 'role:super-admin|admin']);
Route::get('/staff/availabilities', [App\Http\Controllers\Staff\AvailabilityController::class, 'index'])
    ->name('staff.availabilities.index')
    ->middleware(['auth', 'role:staff']);


Route::middleware(['auth', 'role:vendor'])->prefix('vendor/opening-hours')->group(function () {
    Route::get('fullcalendar', [VendorOpeningHourController::class, 'fullCalendar'])->name('vendor.opening-hours.fullcalendar');
    Route::post('store', [VendorOpeningHourController::class, 'storeInterval'])->name('vendor.opening-hours.storeInterval');
    Route::post('update', [VendorOpeningHourController::class, 'updateInterval'])->name('vendor.opening-hours.updateInterval');
    Route::delete('interval/{id}', [VendorOpeningHourController::class, 'destroy_animated_calendar'])->name('vendor.opening-hours.deleteInterval');
});

Route::middleware(['auth'])->prefix('vendor')->name('vendor.')->group(function () {
    /*Route::get('opening-hours/fullcalendar', [VendorOpeningHourController::class, 'fullCalendar'])
        ->name('opening-hours.fullcalendar');

    Route::post('opening-hours/fullcalendar/update', [VendorOpeningHourController::class, 'updateInterval'])
        ->name('opening-hours.updateInterval');

    Route::delete('opening-hours/fullcalendar/delete/{id}', [VendorOpeningHourController::class, 'deleteInterval'])
        ->name('opening-hours.deleteInterval');*/
    
    Route::resource('opening-hours', VendorOpeningHourController::class);
});


/*Route::get('vendor/opening-hours/calendar', [VendorOpeningHourController::class, 'calendar'])
     ->name('vendor.opening-hours.calendar');*/

Route::middleware(['auth'])->prefix('admin/roles')->group(function () {
    Route::get('/', [RoleManagementController::class, 'index'])->name('roles.index');
    Route::get('/create', [RoleManagementController::class, 'create'])->name('roles.create');
    Route::post('/store', [RoleManagementController::class, 'store'])->name('roles.store');
    Route::get('/{role}/edit', [RoleManagementController::class, 'edit'])->name('roles.edit');
    Route::post('/{role}/update', [RoleManagementController::class, 'update'])->name('roles.update');
    Route::post('/{role}/delete', [RoleManagementController::class, 'destroy'])->name('roles.destroy');

    // Permissions
    Route::get('/{role}/permissions', [RoleManagementController::class, 'editPermissions'])->name('roles.permissions');
    Route::post('/{role}/permissions', [RoleManagementController::class, 'updatePermissions'])->name('roles.permissions.update');

    // AJAX endpoints for drag-drop & reparenting
    Route::post('/ajax/reorder', [RoleManagementController::class, 'ajaxReorder'])->name('roles.ajax.reorder');
    Route::post('/ajax/set-parent', [RoleManagementController::class, 'ajaxSetParent'])->name('roles.ajax.setParent');
    Route::post('/ajax/remove-parent', [RoleManagementController::class, 'ajaxRemoveParent'])->name('roles.ajax.removeParent');

    
});

    Route::get('/get-cities/{state_id}', [AdminLocationController::class, 'getCities']);
    Route::get('/get-mandals/{city_id}', [AdminLocationController::class, 'getMandals']);

Route::prefix('admin')->middleware(['auth', 'role:super-admin|admin'])->group(function () {

    // Show all modules + Add new module form
    Route::get('/permissions/modules', [PermissionModuleController::class, 'index'])
         ->name('permissions.modules.index');

    // Add new module
    Route::post('/permissions/modules', [PermissionModuleController::class, 'store'])
         ->name('permissions.modules.store');

});



// Appointment Routes
// CUSTOMER side appointment booking and viewing routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/appointments', [AppointmentController::class, 'userAppointments'])->name('user.appointments.index');
    Route::get('listings/{listing}/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('listings/{listing}/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('user.appointments.cancel');
});

// VENDOR side appointment related
Route::middleware(['auth', 'role:vendor'])->group(function () {
    //Route::get('vendor/appointments', [VendorAppointmentController::class, 'index'])->name('vendor.appointments.index');
});

// Admin appointment routes
Route::middleware(['auth', 'role:super-admin|admin'])->group(function () {
    Route::get('admin/appointments', [AdminAppointmentController::class, 'index'])->name('admin.appointments.index');
    Route::get('admin/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('admin.appointments.show');
});

// Vendor appointment routes
Route::middleware(['auth', 'role:vendor'])->group(function () {
    Route::get('/vendor/appointments', [AppointmentController::class, 'vendorAppointments'])
        ->name('vendor.appointments.index');
    
    Route::get('/vendor/appointments/{appointment}', [AppointmentController::class, 'vendorAppointmentShow'])
                ->name('vendor.appointments.show');
});

// Super-admin, Admin and Staff can view all appointments
Route::middleware(['auth', 'role:super-admin|admin'])->group(function () {
    Route::get('/admin/appointments', [AppointmentController::class, 'adminAppointments'])
        ->name('admin.appointments.index');
});

/* // Pusher Beams authentication endpoint
Route::get('/pusher/beams/auth', function () {
    $beams = new \Pusher\PushNotifications\PushNotifications([
        "instanceId" => env("PUSHER_BEAMS_INSTANCE_ID"),
        "secretKey"  => env("PUSHER_BEAMS_SECRET_KEY"),
    ]);

    return $beams->generateToken("user-" . auth()->id());
}); */

Route::middleware(['auth'])->group(function () {

    // Beams token endpoint — returns a token string used by setUserId tokenProvider
    Route::get('/pusher/beams/auth', function () {
        // Remove dd(), it stops execution
        // dd('Generating Beams token. Auth Id: ' . auth()->id());

        $userIdentifier = 'user-' . auth()->id();

        // Generate token
        $token = BeamsService::generateTokenForUserId($userIdentifier);

        // FIX: Return the real JWT string, not nested array
        return response()->json([
            'token' => $token['token']   // <-- Correct
        ]);
    })->name('pusher.beams.auth');

    // Test publish route (developer-only) — be sure to secure or remove in production
    Route::get('/test-beams/{id}', function ($id) {
        $res = \App\Services\BeamsService::sendToUser(
            (int)$id,
            'Test Push',
            'This is a test message from backend',
            url('/')
        );
        return response()->json($res);
    })->middleware('can:admin-only'); // or restrict to admin/dev
});

// vendor calendar page
Route::middleware(['auth','role:vendor'])->get('/vendor/calendar', [AppointmentController::class, 'vendorCalendar'])
    ->name('vendor.calendar');
// events JSON
Route::middleware(['auth','role:vendor'])->get('/vendor/calendar/events', [AppointmentController::class, 'vendorCalendarEvents'])
    ->name('vendor.calendar.events');
// vendor actions
Route::middleware(['auth','role:vendor'])->post('/vendor/appointments/{id}/approve', [AppointmentController::class,'vendorApprove'])->name('vendor.appointments.approve');
Route::middleware(['auth','role:vendor'])->post('/vendor/appointments/{id}/decline', [AppointmentController::class,'vendorDecline'])->name('vendor.appointments.decline');

//Staff appointment routes
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('staff/appointments', [AdminAppointmentController::class, 'index'])->name('staff.appointments.index');
    Route::get('staff/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('staff.appointments.show');
});

// Location Verification Route for Verified Professional
Route::post('/listings/{listing}/verify-location', 
    [ListingApprovalController::class, 'verifyLocation']
)->name('admin.listings.verifyLocation')->middleware('role:super-admin|admin|staff');

// Vendor Profile Email and Phone OTP Verification Routes for Verified Professionals
Route::middleware(['auth', 'role:vendor'])->group(function () {

    Route::post('/vendor/profile/send-email-otp', [ProfileController::class, 'sendEmailOtp'])
        ->name('vendor.sendEmailOtp');

    Route::post('/vendor/profile/verify-email-otp', [ProfileController::class, 'verifyEmailOtp'])
        ->name('vendor.verifyEmailOtp');

    Route::post('/vendor/profile/send-phone-otp', [ProfileController::class, 'sendPhoneOtp'])
        ->name('vendor.sendPhoneOtp');

    Route::post('/vendor/profile/verify-phone-otp', [ProfileController::class, 'verifyPhoneOtp'])
        ->name('vendor.verifyPhoneOtp');
});

// Super-Admin, Admin, Staff to do Aadhar Verification Route for Vendors
Route::post('/admin/vendor/{user}/verify-aadhar',
    [ProfileController::class, 'verifyAadhar'])
    ->name('admin.verifyAadhar')
    ->middleware('role:super-admin|admin|staff');

Route::middleware(['auth', 'role:super-admin|admin|staff'])
    ->prefix('admin/vendors')
    ->name('admin.vendors.')
    ->group(function () {

        Route::get('/vendors-list', [VendorController::class, 'index'])->name('index');
        Route::get('/{vendor}', [VendorController::class, 'show'])->name('show');
        Route::post('/{vendor}/verify-aadhar', [VendorController::class, 'verifyAadhar'])
            ->name('verifyAadhar');
        Route::post('/{vendor}/reject-aadhar', [VendorController::class, 'rejectAadhar'])->name('rejectAadhar');
});

  //vijaya added on 19-DEC-2025 start
    Route::middleware(['auth'])->prefix('vendor')->name('vendor.')->group(function () {
    
        Route::resource('statistics', VendorStatisticsController::class);
    });


    Route::post('/reviews/store', [ReviewController::class, 'store'])
        ->name('reviews.store')
        ->middleware('auth');

        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
    ->name('reviews.destroy')
    ->middleware('auth');

    Route::get('/admin/reviews', [AdminReviewController::class, 'index'])
        ->name('admin.reviews.index')
        ->middleware(['auth', 'role:super-admin|admin']);

    Route::post('/admin/reviews/{id}/approve', [AdminReviewController::class, 'approve'])
        ->name('admin.reviews.approve')
        ->middleware(['auth', 'role:super-admin|admin']);

    Route::delete('/admin/reviews/{id}/reject', [AdminReviewController::class, 'reject'])
        ->name('admin.reviews.reject')
        ->middleware(['auth', 'role:super-admin|admin']);

//vijaya added on 19-DEC-2025 end

// Roopesh krishna 19-Dec-2025 start
//Route::view('/search', 'front-end.search')->name('search'); Balaji 28-Dec-2025 commented
// Roopesh krishna 19-Dec-2025 end

Route::get('/listing/{listing}/contact', [AppointmentController::class, 'contact'])
    ->name('appointments.contact');

Route::middleware('auth')->group(function () {
    Route::post('/listing/{listing}/message',
        [AppointmentController::class, 'sendMessage']
    )->name('appointments.message');
});

Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->group(function () {

    Route::get(
        '/appointments/{appointmentUid}/messages',
        [VendorMessageController::class, 'showBookingMessages']
    )->name('vendor.appointments.messages');

    Route::post(
        '/messages/{listingMessage}/reply',
        [VendorMessageController::class, 'reply']
    )->name('vendor.messages.reply');

    Route::get('/messages', [VendorMessageController::class, 'index'])->name('vendor.messages.index');

    Route::get('/messages/{appointment:uid}', [VendorMessageController::class, 'show'])
                                                        ->name('vendor.messages.show');

});

Route::middleware(['auth'])
    ->prefix('user')
    ->group(function () {

        Route::get(
            '/appointments/{appointmentUid}/messages',
            [UserMessageController::class, 'showBookingMessages']
        )->name('user.appointments.messages');

        Route::post(
            '/messages/{listingMessage}/reply',
            [UserMessageController::class, 'reply']
        )->name('user.messages.reply');

        Route::get('messages', [UserMessageController::class, 'index'])
            ->name('user.messages.index');

        Route::get('messages/{appointment:uid}', [UserMessageController::class, 'show'])
            ->name('user.messages.show');

        // Route::post('messages/{message}/reply', [UserMessageController::class, 'reply'])
        //     ->name('user.messages.reply');
    });


// Roopesh Krishna 23-Dec-2025 start
Route::get('/legal/privacy-policy', function () {
    return view('front-end.legal.privacy-policy');
})->name('privacy.policy');

Route::get('/legal/terms-conditions', function () {
    return view('front-end.legal.terms');
})->name('terms.conditions');

Route::get('/legal/cancellation-refund', function () {
    return view('front-end.legal.cancellation-refund');
})->name('cancellation.refund');

Route::get('/support/help-center', function () {
    return view('front-end.support.help-center');
})->name('help.center');

Route::get('/about/our-story', function () {
    return view('front-end.about.our-story');
})->name('our.story');

Route::get('/about/how-it-works', function () {
    return view('front-end.about.how-it-works');
})->name('how.it.works');
// Roopesh Krishna 23-Dec-2025 end

//Balaji 25-Dec-2025 start
Route::post('/store-location', function (\Illuminate\Http\Request $request) {
    session([
        'user_lat' => $request->lat,
        'user_lng' => $request->lng,
    ]);

    return response()->json([
        'ok' => true,
        'session_id' => session()->getId(),
        'all' => session()->all(),
    ]);
})->name('store.location');
Route::post('/clear-location', function () {
    session()->forget(['user_lat', 'user_lng']);
    return response()->json(['cleared' => true]);
})->name('clear.location');

// Route::get('/session-test', function () {
//     session(['test_key' => 'working']);
//     return session()->all();
// });
/* Route::post('/reverse-geocode', [LocationController::class, 'reverse'])
    ->name('reverse.geocode'); */
//Balaji 25-Dec-2025 end
//Balaji 28-Dec-2025 start
/* Route::post('/set-user-location', function (Request $request) {
    session([
        'user_lat' => $request->lat,
        'user_lng' => $request->lng,
        'user_colony' => $request->colony,
        'user_city' => $request->city,
    ]);

    return response()->json(['ok' => true]);
}); */
//Balaji 28-Dec-2025 end

// Roopesh Krishna 28-Dec-2025 start
Route::get('/admin/notifications/{notification}/read', function (Notification $notification) {

    // Mark this notification as read
    if (!$notification->is_read) {
        $notification->update(['is_read' => true]);
    }

    // Redirect to the listing show page
    return redirect()->route('admin.listings.show', $notification->listing_id);

})->name('admin.notifications.read');




Route::get('/vendor/notifications/{notification}/read', function (Notification $notification) {
    // Only mark if belongs to logged-in vendor
    if ($notification->vendor_id === auth()->id() && !$notification->is_read) {
        $notification->update(['is_read' => true]);
    }

    // Redirect to listing show page
    return redirect()->route('vendor.listings.show', $notification->listing_id);
})->name('vendor.notifications.read');

Route::get('/vendor/notifications/mark-all-read', 
    [App\Http\Controllers\Vendor\ListingController::class, 'markAllRead']
)->name('vendor.notifications.markAllRead');

// For Footer pages

Route::get('/professionals/community', function () {
    return view('front-end.professionals.community');
})->name('community');

Route::get('/professionals/join-pro', function () {
    return view('front-end.professionals.join-pro');
})->name('join.pro');

Route::get('/support/safety', function () {
    return view('front-end.support.safety');
})->name('safety');

Route::get('/legal/accessability', function () {
    return view('front-end.legal.accessability');
})->name('accessability');


// Roopesh Krishna 28-Dec-2025 end

// Roopesh Krishna 30-Dec-2025 start
Route::get('/vendor/notifications/{notification}/read', function (Notification $notification) {
    // Only mark if belongs to logged-in vendor
    if ($notification->receiver_id === auth()->id() && !$notification->is_read) {
        $notification->update(['is_read' => true]);
    }

    // Determine where to redirect
    if ($notification->type === 'message') {
        return redirect()->route('vendor.messages.show', $notification->id ?? $notification->appointment_uid);
    }

    if ($notification->listing_id) {
        return redirect()->route('vendor.listings.show', $notification->listing_id);
    }

    // Fallback to notifications page
    return redirect()->route('vendor.notifications.index');
})->name('vendor.notifications.read');
// Roopesh Krishna 30-Dec-2025 end

Route::get('/cashfree/payment', function () {
    return view('cashfree.index');
})->name('cashfree.index');
Route::post('cashfree/create-order/{listing}', [CashfreePaymentController::class, 'createOrder'])->name('cashfree.create-order');
Route::post('cashfree/pay/{order_id}', [CashfreePaymentController::class, 'payOrder'])->name('cashfree.pay');
Route::any('cashfree/callback', [CashfreePaymentController::class, 'callback'])->name('cashfree.callback');
Route::post('/cashfree/webhook', [CashfreePaymentController::class, 'webhook'])->name('cashfree.webhook');
Route::post('/admin/orders/{order}/refund', [OrderRefundController::class, 'refund']);
Route::get('/api/order-status/{orderId}', [CashfreePaymentController::class, 'orderStatus']);
Route::get('/booking/success/{orderId}/{appointment_id}', function ($orderId, $appointment_id) {
    return view('cashfree.success', compact('orderId', 'appointment_id'));
})->name('booking.success');
Route::get('/booking/failed/{orderId}/{appointment_id}', function ($orderId, $appointment_id) {
    return view('cashfree.failed', compact('orderId', 'appointment_id'));
})->name('booking.failed');

// Editable Region start

// Editable Region end
//vijaya added on 08-JAN-2025 start
Route::get('/autosuggest/services', [SearchController::class, 'serviceSuggest'])
    ->name('autosuggest.services');

Route::get('/autosuggest/locations', [SearchController::class, 'locationSuggest'])
    ->name('autosuggest.locations');
//vijaya added on 08-JAN-2025 ends

    //vijaya added on 20-DEC-2025 start


Route::post('/reverse-geocode', [LocationController::class, 'reverse'])
    ->name('reverse.geocode');

Route::post('/set-user-location', function (\Illuminate\Http\Request $request) {
    session([
        'user_lat'    => $request->lat,
        'user_lng'    => $request->lng,
        'user_colony' => $request->colony,
        'user_city'   => $request->city,
    ]);

    return response()->json(['ok' => true]);
})->name('set.user.location');
// Search page (always first)
Route::get('/search', [SearchController::class, 'index'])->name('search');

// SERVICE + LOCATION (must contain "-in-")
Route::get('/{service}-in-{location}', [SearchController::class, 'seoSearch'])
    ->where([
        'service'  => '[A-Za-z0-9\-]+',
        'location' => '[A-Za-z0-9\-]+',
    ])
    ->name('seo.search.location');

// SERVICE ONLY (last)
Route::get('/{service}', [SearchController::class, 'seoSearch'])
    ->where('service', '[a-z0-9\-]+')
    ->name('seo.search.service');


// Show album grid on listing page
Route::get('/listing/{listing}/albums', [VendorProfileController::class, 'albums'])->name('listing.albums');

// Show single album slideshow
Route::get('/listing/{listing}/album/{album}', [VendorProfileController::class, 'albumShow'])->name('listing.album.show');


//  MUST BE LAST ROUTE
/* Route::get('/{category}/{profile}', [VendorProfileController::class, 'index'])
    ->where([
        'category' => '(photographers|editors|reel-makers|printers)',
        'profile'  => '[A-Za-z0-9\-]+'
    ])
    ->name('vendor.profile'); */
   /*  Route::get('/{category}/{city}/{profile}', [VendorProfileController::class, 'index'])
    ->where([
        'category' => '(photographers|editors|reel-makers|printers)',
        'city'     => '[a-z\-]+',
        'profile'  => '[A-Za-z0-9\-]+'
    ])
    ->name('vendor.profile'); */
  
//vijaya added on 20-DEC-2025 end

Route::get('/{city}/{category}/{profile}', [VendorProfileController::class, 'index'])
    ->where([
        'city'     => '[a-z\-]+',
        'category' => '(photographers|editors|reel-makers|printers)',
        'profile'  => '[A-Za-z0-9\-]+'
    ])
    ->name('vendor.profile');




