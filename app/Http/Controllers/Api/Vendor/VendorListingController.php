<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\User;
use App\Models\ListingPortfolioImage;
use App\Models\Album;
use App\Models\AlbumPhoto;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VendorListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with('category')
            ->where('vendor_id', auth()->id());

        if ($request->filled('search')) {
            $query->where('custom_service_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $listings = $query->latest()->paginate(10);

        return response()->json($listings);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'featured_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:12048',
                'category_id' => 'required|exists:categories,id',
                'custom_service_name' => 'required|string|max:255',
                'experience' => 'required|integer|min:0|max:255',
                'description' => 'required|string',

                'subcategories' => 'array',
                'subcategories.*' => 'exists:subcategories,id',

                'price' => 'nullable|numeric|min:0|max:99999999.99',

                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',

                'address' => 'nullable|string|max:255',
                'colony' => 'nullable|string|max:255',
                'area' => 'nullable|string|max:255',

                'pincode' => 'required|digits:6',
                'state' => 'required|string|max:255',
                'city' => 'required|string|max:255',

                'portfolio_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:12048',

                'albums' => 'array|max:6',
                'albums.*.name' => 'required|string|max:255',
                'albums.*.photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:12048',

                'youtube_links' => 'nullable|array|max:3',
            ]);

            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Listing Under Same Category
            |--------------------------------------------------------------------------
            */

            $existing = Listing::where('vendor_id', auth()->id())
                ->where('category_id', $request->category_id)
                ->exists();

            if ($existing) {
                return response()->json([
                    'message' => 'You already created a listing under this category.'
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | Create Listing
            |--------------------------------------------------------------------------
            */

            $featuredPath = $request->file('featured_image')
                ->store('featured_images', 'public');

            $listing = Listing::create([
                'vendor_id' => auth()->id(),
                'category_id' => $request->category_id,
                'custom_service_name' => $request->custom_service_name,
                'custom_service_slug' => Str::slug($request->custom_service_name),
                'experience' => $request->experience,
                'description' => $request->description,
                'featured_image' => $featuredPath,
                'price' => $request->price,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'address' => $request->address,
                'colony' => $request->colony,
                'area' => $request->area,
                'pincode' => $request->pincode,
                'state' => $request->state,
                'city' => $request->city,
                'status' => 'pending',
                'location_verified_by' => 'none',
                'location_verified_by_user_id' => null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Subcategories
            |--------------------------------------------------------------------------
            */

            $listing->subcategories()->sync($request->subcategories ?? []);

            /*
            |--------------------------------------------------------------------------
            | Portfolio Images
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('portfolio_images')) {
                foreach ($request->file('portfolio_images') as $file) {

                    $path = $file->store(
                        'user_' . auth()->id() . '/listing_' . $listing->id . '/portfolio',
                        'public'
                    );
                    //dd(auth()->id(), $listing->id, $path);
                    ListingPortfolioImage::create([
                        'user_id' => auth()->id(),
                        'listing_id' => $listing->id,
                        'file_path' => $path,
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Albums
            |--------------------------------------------------------------------------
            */

            if ($request->has('albums')) {

                foreach ($request->albums as $index => $albumInput) {

                    $album = Album::create([
                        'listing_id' => $listing->id,
                        'name' => $albumInput['name'],
                        'featured_image' => null,
                    ]);

                    if ($request->hasFile("albums.$index.photos")) {

                        foreach ($request->file("albums.$index.photos") as $photoIndex => $photo) {

                            $path = $photo->store(
                                'user_' . auth()->id() . '/listing_' . $listing->id . '/' . Str::slug($album->name),
                                'public'
                            );

                            $isFeatured = isset($albumInput['featured']) 
                                        && $albumInput['featured'] == $photoIndex;

                            AlbumPhoto::create([
                                'user_id' => auth()->id(),
                                'album_id' => $album->id,
                                'listing_id' => $listing->id,
                                'file_path' => $path,
                                'is_featured' => $isFeatured,
                            ]);

                            if ($isFeatured) {
                                $album->update(['featured_image' => $path]);
                            }
                        }
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | YouTube Links
            |--------------------------------------------------------------------------
            */

            $youtubeLinks = collect($request->youtube_links ?? [])
                ->filter()
                ->values()
                ->toArray();

            $listing->youtube_links = json_encode($youtubeLinks);
            $listing->save();

            return response()->json([
                'message' => 'Listing submitted successfully.',
                'data' => $listing->load('subcategories', 'albums.photos', 'portfolioImages')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }

        
    }

    public function show(Listing $listing)
    {
        $this->authorize('view', $listing);

        $listing->load(['category', 'subcategories', 'albums.photos', 'portfolioImages']);

        $listing->youtube_links = json_decode($listing->youtube_links, true) ?? [];

        return response()->json($listing);
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);

        $listing->load([
            'category',
            'subcategories',
            'albums.photos',
            'portfolioImages'
        ]);

        // 🔥 Get ALL subcategories for this category
        $allSubcategories = Subcategory::where(
            'category_id',
            $listing->category_id
        )->get();

        return response()->json([
            'data' => [
                ...$listing->toArray(),

                // Full list for checkboxes
                'all_subcategories' => $allSubcategories,

                // Only selected IDs
                'selected_subcategories' => $listing->subcategories->pluck('id'),
            ]
        ]);
    }

    public function usedCategories()
    {
        $categories = Listing::where('vendor_id', auth()->id())
            ->pluck('category_id')
            ->unique()
            ->values();

        return response()->json($categories);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        $validated = $request->validate([
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:12048',
            'custom_service_name' => 'required|string|max:255',
            'experience' => 'nullable|integer|min:0|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'subcategories' => 'array',
            'subcategories.*' => 'exists:subcategories,id',
            'price' => 'nullable|numeric|min:0|max:99999999.99',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'place_id' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'colony' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'pincode' => 'required|digits:6',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',

            'youtube_links' => 'nullable|array|max:3',

            // Portfolio
            'removed_portfolio' => 'array',
            'removed_portfolio.*' => 'integer',

            // Albums
            'albums' => 'array|max:6',
            'albums.*.id' => 'nullable|exists:albums,id',
            'albums.*.name' => 'required|string|max:255',
            'albums.*.removed_photos' => 'array',
        ]);

        /*
        |--------------------------------------------------------------------------
        | FEATURED IMAGE
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('featured_image')) {
            if ($listing->featured_image &&
                Storage::disk('public')->exists($listing->featured_image)) {
                Storage::disk('public')->delete($listing->featured_image);
            }

            $validated['featured_image'] =
                $request->file('featured_image')
                    ->store('featured_images', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE MAIN LISTING
        |--------------------------------------------------------------------------
        */
        $listing->update([
            'category_id' => $validated['category_id'],
            'custom_service_name' => $validated['custom_service_name'],
            'experience' => $validated['experience'],
            'description' => $validated['description'],
            'featured_image' => $validated['featured_image'] ?? $listing->featured_image,
            'price' => $validated['price'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'place_id' => $validated['place_id'],
            'address' => $validated['address'],
            'colony' => $validated['colony'],
            'area' => $validated['area'],
            'pincode' => $validated['pincode'],
            'state' => $validated['state'],
            'city' => $validated['city'],
            'status' => 'pending',
            'location_verified_by' => 'none',
            'location_verified_by_user_id' => null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SUBCATEGORIES
        |--------------------------------------------------------------------------
        */
        $listing->subcategories()
            ->sync($validated['subcategories'] ?? []);

        /*
        |--------------------------------------------------------------------------
        | YOUTUBE LINKS
        |--------------------------------------------------------------------------
        */
        $listing->youtube_links = json_encode(
            collect($request->youtube_links ?? [])
                ->filter()
                ->values()
                ->toArray()
        );

        /*
        |--------------------------------------------------------------------------
        | REMOVE PORTFOLIO IMAGES
        |--------------------------------------------------------------------------
        */
        if (!empty($validated['removed_portfolio'])) {
            $portfolioImages = ListingPortfolioImage::whereIn(
                'id',
                $validated['removed_portfolio']
            )->get();

            foreach ($portfolioImages as $img) {
                if (Storage::disk('public')->exists($img->file_path)) {
                    Storage::disk('public')->delete($img->file_path);
                }
                $img->delete();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ADD NEW PORTFOLIO IMAGES
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('portfolio_images')) {
            foreach ($request->file('portfolio_images') as $file) {

                $path = $file->store(
                    'user_' . auth()->id() . '/listing_' . $listing->id . '/portfolio',
                    'public'
                );

                ListingPortfolioImage::create([
                    'user_id' => auth()->id(),
                    'listing_id' => $listing->id,
                    'file_path' => $path,
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | HANDLE ALBUMS
        |--------------------------------------------------------------------------
        */

        $existingAlbumIds = $listing->albums()->pluck('id')->toArray();
        $incomingAlbums = collect($request->albums ?? []);
        $incomingIds = $incomingAlbums->pluck('id')->filter()->toArray();

        // Delete removed albums
        $deletedAlbums = array_diff($existingAlbumIds, $incomingIds);
        foreach ($deletedAlbums as $albumId) {
            $album = Album::find($albumId);
            if ($album) {
                foreach ($album->photos as $photo) {
                    if (Storage::disk('public')->exists($photo->file_path)) {
                        Storage::disk('public')->delete($photo->file_path);
                    }
                    $photo->delete();
                }
                $album->delete();
            }
        }

        // Update or create albums
        foreach ($incomingAlbums as $index => $albumData) {

            $album = !empty($albumData['id'])
                ? Album::find($albumData['id'])
                : $listing->albums()->create([
                    'name' => $albumData['name']
                ]);

            if ($album) {

                $album->update(['name' => $albumData['name']]);

                // Remove photos
                if (!empty($albumData['removed_photos'])) {
                    $photos = AlbumPhoto::whereIn(
                        'id',
                        $albumData['removed_photos']
                    )->get();

                    foreach ($photos as $photo) {
                        if (Storage::disk('public')->exists($photo->file_path)) {
                            Storage::disk('public')->delete($photo->file_path);
                        }
                        $photo->delete();
                    }
                }

                // 🔥 ADD NEW PHOTOS
                if ($request->hasFile("albums.$index.photos")) {

                    foreach ($request->file("albums.$index.photos") as $file) {

                        $path = $file->store(
                            'user_' . auth()->id() .
                            '/listing_' . $listing->id .
                            '/' . Str::slug($album->name),
                            'public'
                        );

                        AlbumPhoto::create([
                            'album_id' => $album->id,
                            'listing_id' => $listing->id,
                            'user_id' => auth()->id(),
                            'file_path' => $path,
                            'is_featured' => false,
                        ]);
                    }
                }
            }
        }

        $listing->save();

        return response()->json([
            'message' => 'Listing updated successfully.',
            'data' => $listing->load('subcategories','albums.photos','portfolioImages')
        ]);
    }

    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);

        $listing->delete();

        return response()->json([
            'message' => 'Listing deleted successfully.'
        ]);
    }
}