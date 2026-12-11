<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\Public\SearchController;
use App\Http\Controllers\Api\Public\LocationController;
use App\Http\Controllers\Api\Public\ListingController;
use App\Http\Controllers\Api\Public\VendorProfileController;
use App\Http\Controllers\Api\Public\FrontEnd\HomeController;
use App\Http\Controllers\Api\Admin\CategoryController;

use App\Http\Controllers\Api\Public\FrontEnd\VendorProfileController as FrontEndVendorProfileController;
use App\Http\Controllers\Api\Public\FrontEnd\VendorAvailabilityController;

// Roopesh Krishna 02-Feb-2026 start
use App\Http\Controllers\Api\Auth\AuthenticatedSessionController;

use App\Http\Controllers\Api\Auth\OtpController;
use App\Http\Controllers\Api\Auth\UserRegistrationController;
// Roopesh Krishna 02-Feb-2026 end
use App\Http\Controllers\Api\Auth\BusinessRegistrationController;
use App\Http\Controllers\Api\Public\FrontEnd\UserController;
use App\Http\Controllers\Api\Public\FrontEnd\LeadController;
use App\Http\Controllers\Api\Public\FrontEnd\AppointmentController;


// Added
use App\Http\Controllers\Api\Admin\ListingApprovalController;
use App\Http\Controllers\Api\Vendor\VendorListingController;
use App\Http\Controllers\Api\Admin\SubCategoryController;


Route::get('/v1/ping', function () {
    return response()->json(['pong' => true]);
});

Route::get('/v1/home', [HomeController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/v1/user/appointments', [LeadController::class, 'userAppointments']);
    Route::get('/v1/user/{id}', [UserController::class, 'show']);
});

Route::get('/v1/users', function () {
    return response()->json([
        ['id' => 1, 'name' => 'Test User']
    ]);
});

//Route::get('/v1/search', [SearchController::class, 'search']);

Route::middleware(['web'])->group(function () {
    Route::get('/v1/search', [SearchController::class, 'search']);
    Route::post('/v1/clear-geo', function () {
        //dd('here', session()->all());
    
        session()->forget(['user_lat', 'user_lng']);
        //dd('here', session()->all());
        //logger('SESSION', session()->all());
        return response()->json([
            'cleared' => true
        ]);
    });
});

Route::get('/v1/autosuggest/services', [SearchController::class, 'serviceSuggest']);
Route::get('/v1/autosuggest/locations', [SearchController::class, 'locationSuggest']);
//Route::get('/v1/reverse-geocode', [LocationController::class, 'reverse']);

Route::get('/v1/listings', [ListingController::class, 'index']);

/* Route::prefix('v1')->group(function () {

    Route::get('/search', [SearchController::class, 'search']);

    Route::get('/seo/{service}', [SearchController::class, 'seoService']);
    Route::get('/seo/{service}/in/{location}', [SearchController::class, 'seoServiceLocation']);

    Route::get('/autosuggest/services', [SearchController::class, 'serviceSuggest']);
    Route::get('/autosuggest/locations', [SearchController::class, 'locationSuggest']);

    Route::get('/listings/{listing}', [ListingController::class, 'show']);
    Route::get('/listings/{listing}/albums', [ListingController::class, 'albums']);
    Route::get('/listings/{listing}/albums/{album}', [ListingController::class, 'albumShow']);

    Route::get(
        '/vendors/{category}/{city}/{profile}',
        [VendorProfileController::class, 'show']
    );
}); */

// Roopesh Krishna 06-Feb-2026 start
Route::get('/listings/{id}', [FrontEndVendorProfileController::class, 'show']);

// Route::get('v1/vendor/{vendor}/availability', [VendorAvailabilityController::class, 'getAvailability']);
// Route::get('v1/vendor/{vendor}/availability/month', [VendorAvailabilityController::class, 'getMonthlyAvailability']);
// Route::get('v1/vendor/{vendor}/availability/month', [VendorAvailabilityController::class, 'getMonthlyAvailability']);

Route::get(
    'v1/vendor/{vendorId}/availability',
    [VendorAvailabilityController::class, 'getAvailability']
);

Route::get(
    'v1/vendor/{vendorId}/availability/month',
    [VendorAvailabilityController::class, 'getMonthlyAvailability']
);

// Roopesh Krishna 06-Feb-2026 end

// Route::post('/v1/login', [AuthController::class, 'login']);

// Roopesh Krishna 06-Feb-2026 start


// Route::middleware(['web'])->group(function () {

//     // CSRF cookie endpoint (needed for Next.js)
//     Route::get('/csrf-cookie', function () {
//         return response()->json(['csrf' => true]);
//     });

//     // Login
//     Route::post('/api/v1/login', [AuthenticatedSessionController::class, 'store']);

//     // Logout
//     Route::post('/api/v1/logout', [AuthenticatedSessionController::class, 'destroy']);
// });

Route::post('/v1/login', [AuthenticatedSessionController::class, 'store']);
Route::middleware('auth:sanctum')->get('/v1/user', function (Request $request) {
    return $request->user();
});



Route::post('/v1/send-otp', [OtpController::class, 'sendOtp']);
Route::post('/v1/verify-otp', [OtpController::class, 'verifyOtp']);

Route::post('/v1/business/register', [BusinessRegistrationController::class, 'store']);

Route::post('/v1/user/register', [UserRegistrationController::class, 'register']);

Route::middleware(['auth:sanctum', 'role:super-admin|admin|staff'])
->prefix('/v1/admin')
->group(function () {
    Route::apiResource('categories', CategoryController::class);
});

Route::middleware(['auth:sanctum', 'role:super-admin|admin|staff'])
->prefix('v1/admin')
->group(function () {

Route::apiResource('subcategories', SubCategoryController::class);

});

Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'success' => true,
        'message' => 'Logged out successfully'
    ]);
});

// Listings Crud
Route::middleware(['auth:sanctum', 'role:vendor'])
    ->prefix('/v1/vendor/')
    ->group(function () {

        Route::get('listings', [VendorListingController::class, 'index']);
        Route::post('listings', [VendorListingController::class, 'store']);
        Route::get('listings/{listing}', [VendorListingController::class, 'show']);
        Route::get('listings/{listing}/edit',  [VendorListingController::class, 'edit']);
        Route::put('listings/{listing}', [VendorListingController::class, 'update']);
        Route::delete('listings/{listing}', [VendorListingController::class, 'destroy']);

        Route::post('listings/{listing}/portfolio-upload', [VendorListingController::class, 'portfolioUpload']);
        Route::delete('portfolio-delete/{id}', [VendorListingController::class, 'portfolioDelete']);
});

// Public read
Route::get('/v1/categories', [CategoryController::class, 'categoriesindex']);
Route::get('/v1/subcategories/{category}', [SubCategoryController::class, 'byCategory']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/v1/user/{id}', [UserController::class, 'show']);
});


Route::middleware(['auth:sanctum', 'role:super-admin|admin'])
    ->prefix('/v1/admin/')
    ->group(function () {

        Route::get('listings', [ListingApprovalController::class, 'index']);
        Route::get('listings/{listing}', [ListingApprovalController::class, 'show']); // 👈 added
        Route::post('listings/{listing}/approve', [ListingApprovalController::class, 'approve']);
        Route::post('listings/{listing}/reject', [ListingApprovalController::class, 'reject']);
});

Route::middleware(['auth:sanctum', 'role:super-admin|admin|staff'])
    ->post('/v1/admin/listings/{listing}/verify-location',
        [ListingApprovalController::class, 'verifyLocation']
);




Route::get('/v1/get-location/{pincode}', function ($pincode) {

    if (strlen($pincode) !== 6) {
        return response()->json(['error' => 'Invalid pincode'], 400);
    }

    $url = "https://api.postalpincode.in/pincode/" . $pincode;

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (!$data || $data[0]['Status'] !== 'Success') {
        return response()->json(['error' => 'Invalid pincode'], 404);
    }

    $postOffice = $data[0]['PostOffice'][0];

    return response()->json([
        'state' => $postOffice['State'],
        'city' => $postOffice['District'],
    ]);
});

Route::middleware(['auth:sanctum', 'role:user'])
    ->post('/v1/listings/{listing}/appointments', [LeadController::class, 'store']);

Route::middleware(['auth:sanctum', 'role:user'])->patch('/v1/appointments/{appointment}/cancel', [LeadController::class, 'cancel']);
// Route::middleware(['auth:sanctum'])
//     ->get('/v1/user/appointments', [LeadController::class, 'userAppointments']);
//Route::get('/v1/user/appointments', [LeadController::class, 'userAppointments1']);

Route::middleware(['auth:sanctum'])
    ->get('/test-auth', function () {
        return response()->json([
            'user' => auth()->user(),
            'roles' => auth()->user()?->getRoleNames()
        ]);
    });
    
Route::middleware(['auth:sanctum'])
    ->get('/v1/appointments/{appointment}', [LeadController::class, 'show']);

/* Route::middleware('auth:sanctum')->group(function () {
    Route::post('/v1/listings/{listing}/appointments', [LeadController::class, 'store']);
}); */


