<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Api\Public\SearchController;
use App\Http\Controllers\Api\Public\LocationController;
use App\Http\Controllers\Api\Public\ListingController;
use App\Http\Controllers\Api\Public\ProfileController;
use App\Http\Controllers\Api\Public\FrontEnd\HomeController;
use App\Http\Controllers\Api\Public\FrontEnd\UserController;
use App\Http\Controllers\Api\Public\FrontEnd\LeadController;
use App\Http\Controllers\Api\Public\FrontEnd\AppointmentController;
use App\Http\Controllers\Api\Public\FrontEnd\VendorProfileController as FrontEndVendorProfileController;
use App\Http\Controllers\Api\Public\FrontEnd\VendorAvailabilityController;

use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\SubCategoryController;
use App\Http\Controllers\Api\Admin\ListingApprovalController;

use App\Http\Controllers\Api\Vendor\VendorListingController;
use App\Http\Controllers\Api\Vendor\VendorDashboardController;
use App\Http\Controllers\Api\Vendor\VendorMessageController;
use App\Http\Controllers\Api\Vendor\VendorStatisticsController;
use App\Http\Controllers\Api\User\UserMessageController;

use App\Http\Controllers\Api\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Api\Auth\OtpController;
use App\Http\Controllers\Api\Auth\UserRegistrationController;
use App\Http\Controllers\Api\Auth\BusinessRegistrationController;
use App\Http\Controllers\Api\Auth\PasswordResetLinkController;
use App\Http\Controllers\Api\Auth\NewPasswordController;

// Roopesh Krishna 27-Feb-2026 start
use App\Http\Controllers\Api\Vendor\VendorLeadController;
// use App\Http\Controllers\Api\Public\FrontEnd\UserController;
use App\Http\Controllers\Api\Public\FrontEnd\UserLeadController;
// Roopesh Krishna 27-Feb-2026 end

// Roopesh Krishna/Balaji 05-Mar-2026 start
use App\Http\Controllers\Api\Notification\NotificationController;
// Roopesh Krishna/Balaji 05-Mar-2026 start

use App\Http\Controllers\Api\Auth\GoogleAuthController;

use App\Http\Controllers\Api\User\UserReviewController;
use App\Http\Controllers\Api\User\SiteRatingsController;
use App\Http\Controllers\Api\Admin\AdminAppointmentController;
use App\Http\Controllers\Api\Vendor\VendorAppointmentController;


use App\Http\Controllers\Api\Admin\UserManageController;



/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::prefix('/v1')->group(function () {

    Route::get('/ping', fn () => response()->json(['pong' => true]));

    Route::get('/home', [HomeController::class, 'index']);
    // Route::get('/users', fn () => response()->json([
    //     ['id' => 1, 'name' => 'Test User']
    // ]));

    Route::get('/search', [SearchController::class, 'search']);
    Route::get('/autosuggest/services', [SearchController::class, 'serviceSuggest']);
    Route::get('/autosuggest/locations', [SearchController::class, 'locationSuggest']);

    Route::get('/listings', [ListingController::class, 'index']);
    Route::get('/listings/{id}', [FrontEndVendorProfileController::class, 'show']);

    Route::get('/vendor/{vendorId}/availability', [VendorAvailabilityController::class, 'getAvailability']);
    Route::get('/vendor/{vendorId}/availability/month', [VendorAvailabilityController::class, 'getMonthlyAvailability']);

    Route::get('/categories', [CategoryController::class, 'categoriesindex']);
    Route::get('/subcategories/{category}', [SubCategoryController::class, 'byCategory']);

    Route::get('/get-location/{pincode}', function ($pincode) {

        if (strlen($pincode) !== 6) {
            return response()->json(['error' => 'Invalid pincode'], 400);
        }

        $response = file_get_contents("https://api.postalpincode.in/pincode/$pincode");
        $data = json_decode($response, true);

        if (!$data || $data[0]['Status'] !== 'Success') {
            return response()->json(['error' => 'Invalid pincode'], 404);
        }

        $postOffice = $data[0]['PostOffice'][0];

        return response()->json([
            'state' => $postOffice['State'],
            'city'  => $postOffice['District'],
        ]);
    });

});

/*
|--------------------------------------------------------------------------
| Reviews Routes
|--------------------------------------------------------------------------
*/

    Route::middleware('auth:sanctum')->post('v1/reviews', [UserReviewController::class, 'store']);
    // Route::middleware('auth:sanctum')->get('v1/reviews/stats/{listingId}', [UserReviewController::class, 'listingReviewStats']);
    Route::get('v1/reviews/stats/{listingId}', [UserReviewController::class, 'listingReviewStats']);
    // Route::get('v1/site-rating', [HomeController::class, 'siteRating']);
    Route::get('v1/site-ratings', [SiteRatingsController::class, 'stats']);


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::post('/send-otp', [OtpController::class, 'sendOtp']);
    Route::post('/verify-otp', [OtpController::class, 'verifyOtp']);

    Route::post('/business/register', [BusinessRegistrationController::class, 'store']);
    Route::post('/user/register', [UserRegistrationController::class, 'register']);

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store']);
    Route::post('/reset-password', [NewPasswordController::class, 'store']);

     Route::post('/auth/google', [GoogleAuthController::class, 'login']);

});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:super-admin|admin|staff'])
    ->prefix('v1/admin')
    ->group(function () {

        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('subcategories', SubCategoryController::class);

        Route::get('listings/{listing}', [ListingApprovalController::class, 'show']);
        Route::get('listings', [ListingApprovalController::class, 'index']);
        
        Route::post('listings/{listing}/approve', [ListingApprovalController::class, 'approve']);
        Route::post('listings/{listing}/reject', [ListingApprovalController::class, 'reject']);
        Route::post('listings/{listing}/verify-location', [ListingApprovalController::class, 'verifyLocation']);

        Route::get('/user-management/super-admins', [UserManageController::class, 'superAdmins']);
        Route::get('/user-management/admins', [UserManageController::class, 'admins']);
        Route::get('/user-management/users', [UserManageController::class, 'users']);
        Route::get('/user-management/vendors', [UserManageController::class, 'vendors']);
        Route::get('/user-management/staff', [UserManageController::class, 'staff']);
       
});




/*
|--------------------------------------------------------------------------
| Authenticated Routes (Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('/user/appointments', [LeadController::class, 'userAppointments']);
    Route::get('/user', fn (Request $request) => $request->user());
    Route::get('/user/{id}', [UserController::class, 'show']);
    Route::get('/appointments/{appointment}', [LeadController::class, 'show']);
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    });

    Route::get('/admin/appointments/{appointment}', [AdminAppointmentController::class, 'show']);

    

    
    // Routes for Vendor Approve/Reject Beams 
    Route::get('/userappointments/{appointment}',[AppointmentController::class, 'beamsShow']);
    Route::get('/vendorappointments/{appointment}',[VendorAppointmentController::class, 'vendorbeamsShow']);
    Route::get('/adminappointments/{appointment}',[AdminAppointmentController::class, 'adminbeamsShow']);


});

/*
|--------------------------------------------------------------------------
| Profile Routes (Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/password', [ProfileController::class, 'updatePassword']);

    Route::post('/profile/send-email-otp', [ProfileController::class, 'sendEmailOtp']);
    Route::post('/profile/verify-email-otp', [ProfileController::class, 'verifyEmailOtp']);
    Route::post('/profile/send-phone-otp', [ProfileController::class, 'sendPhoneOtp']);
    Route::post('/profile/verify-phone-otp', [ProfileController::class, 'verifyPhoneOtp']);
});


/*
|--------------------------------------------------------------------------
| User Only Routes
|--------------------------------------------------------------------------
*/
// Route::middleware('auth:sanctum')
//     ->prefix('v1')
//     ->group(function () {
// });

Route::middleware(['auth:sanctum', 'role:user'])
    ->prefix('v1')
    ->group(function () {

            Route::get('usersm/messageslist', [UserMessageController::class, 'index']);

        // User Messaging routes
       
        Route::get('/user/messages/unread-count', [UserMessageController::class, 'unreadCount']); // 👈 MOVE UP
        Route::get('/user/message/{appointment:uid}', [UserMessageController::class, 'show']);
        Route::post('/user/message/{listingMessage}/reply', [UserMessageController::class, 'reply']);

        Route::post('/listingslead/{listing}/appointments', [LeadController::class, 'store']);
        Route::patch('/appointments/{appointment}/cancel', [LeadController::class, 'cancel']);
        
        Route::patch(
            '/appointments/{appointment}/update-stage',
            [UserLeadController::class, 'updateStage']
        );

        // Route::patch('/usersideappointments/{appointment}/update-stage',[\App\Http\Controllers\Api\Public\FrontEnd\UserLeadController::class, 'updateStage']);
    
        Route::get(
            '/appointment/{appointment}',
            [AppointmentController::class, 'show']
        );
        

});

// TEMPORARY - remove after testing
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('/user/messageslist-test', [UserMessageController::class, 'index']);
});


/*
|--------------------------------------------------------------------------
| Vendor Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:vendor'])
    ->prefix('v1/vendor')
    ->group(function () {
        Route::get('/dashboard', [VendorDashboardController::class, 'index']);
        // Roopesh Krishna 27-Feb-2026 start
        Route::get('leads', [VendorLeadController::class, 'index']);

        // ✅ Add this route
        Route::patch('leads/{appointment}/update-stage',
            [VendorLeadController::class, 'updateStage']
        );

        //Balaji & Roopesh Krishna 08-Feb-2026 Start
        Route::get('/listings/used-categories', [VendorListingController::class, 'usedCategories']);
        // Roopesh Krishna 27-Feb-2026 end
        Route::get('listings', [VendorListingController::class, 'index']);
        Route::post('listings', [VendorListingController::class, 'store']);
        Route::get('listings/{listing}', [VendorListingController::class, 'show']);
        Route::get('listings/{listing}/edit', [VendorListingController::class, 'edit']);
        Route::put('listings/{listing}', [VendorListingController::class, 'update']);
        Route::delete('listings/{listing}', [VendorListingController::class, 'destroy']);
        Route::post('listings/{listing}/portfolio-upload', [VendorListingController::class, 'portfolioUpload']);
        Route::delete('portfolio-delete/{id}', [VendorListingController::class, 'portfolioDelete']);

        // Vendor Messaging routes
        Route::get('/messages', [VendorMessageController::class, 'index']);
        Route::get('/appointments/{appointmentUid}/messages', [VendorMessageController::class, 'showByAppointment']);
        Route::post('/messages/{listingMessage}/reply', [VendorMessageController::class, 'reply']);
        // ✅ 4️⃣ Optional: Unread Count
        Route::get('/messages/unread-count', [VendorMessageController::class, 'unreadCount']);

        Route::get('/statistics', [VendorStatisticsController::class, 'index']);
        Route::get('/statistics/listings', [VendorStatisticsController::class, 'listings']);

        Route::get('/appointment/{appointment}', [VendorAppointmentController::class, 'show']);
        
});

/*
|--------------------------------------------------------------------------
| Notification Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('v1/notifications', [NotificationController::class, 'index']);
    Route::get('v1/notifications/unread-counts', [NotificationController::class, 'unreadCounts']);
    Route::post('v1/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
});