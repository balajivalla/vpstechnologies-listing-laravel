<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Category;
use App\Models\ListingPortfolioImage;
use App\Models\Album;
use App\Models\AlbumPhoto;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use App\Traits\EmailNotificationTrait;
use App\Models\User;
// Roopesh Krishna 28-Dec-2025 start
use App\Models\Notification;
// Roopesh Krishna 28-Dec-2025 end

class ListingController extends Controller
{
    use AuthorizesRequests;
    use EmailNotificationTrait;

    /* public function index()
    {
        //dd("Hello");
        $listings = Listing::with('category')
            ->where('vendor_id', auth()->id())
            ->latest()
            ->get();
        //dd("Hello");
        return view('vendor.listings.index', compact('listings'));
    } */

    public function index(Request $request)
    {
        $query = Listing::with('category')
            ->where('vendor_id', auth()->id());

        // 🔍 Search
        if ($request->filled('search')) {
            $query->where('custom_service_name', 'like', '%' . $request->search . '%');
        }

        // 🎯 Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 🔃 Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        $allowedSorts = ['created_at', 'custom_service_name', 'status'];

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        $listings = $query
            ->orderBy($sortBy, $sortDir)
            ->paginate(10)
            ->withQueryString();

        return view('vendor.listings.index', compact('listings', 'sortBy', 'sortDir'));
    }

    public function create()
    {
        $listing = new \App\Models\Listing();
        // prevent accidental DB queries and ensure albums is a Collection
        $listing->setRelation('albums', collect());
        
        $categories = Category::all();
        return view('vendor.listings.create', compact('categories', 'listing'));
    }

    public function store(Request $request)
    {
        //dd("Hello");
        // $admins = User::role('admin')->pluck('id');
        // $super_admins = User::role('super-admin')->pluck('id');
        // dd($admins . ' Super admins: ' . $super_admins);
        
        $validated = $request->validate([
            'featured_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:12048',
            'category_id' => 'required|exists:categories,id',
            'custom_service_name' => 'required|string|max:255',
            'experience' => 'required|integer|min:0|max:255', //Added by Roopesh Krishna 29-nov-2025
            'description' => 'required|string',
            'subcategories' => 'array',
            'subcategories.*' => 'exists:subcategories,id',
            'price' => 'required|nullable|numeric|min:0|max:99999999.99', //Roopesh Krishna 20-Dec-2025
            'location' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'place_id' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'colony' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',

            'pincode' => 'required|digits:6',
            //'pincode' => $request->pincode,
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',

            //'title' => 'required|string|max:255',
            'albums' => 'array|max:6', // max 3 albums
            'albums.*.name' => 'required|string|max:255',

            // ✅ YouTube links
            'youtube_links' => 'nullable|array|max:3',
            'youtube_links.*' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+$/'
            ],
        ]);

        // Handle location (same parsing as store)
        // $latitude = $validated['latitude'] ?? $listing->latitude;
        // $longitude = $validated['longitude'] ?? $listing->longitude;
        // $placeId = $validated['place_id'] ?? $listing->place_id;

        // Roopesh Krishna 28-Dec-2025 start
        $latitude = $validated['latitude'] ?? null;
        $longitude = $validated['longitude'] ?? null;
        $placeId = $validated['place_id'] ?? null;
        // Roopesh Krishna 28-Dec-2025 end
        
        if (!empty($validated['location_url'])) {
            $url = $validated['location_url'];

            if (preg_match('/@([-0-9.]+),([-0-9.]+)/', $url, $matches)) {
                $latitude = $matches[1];
                $longitude = $matches[2];
            }
            if (preg_match('/placeid=([^&]+)/', $url, $matches)) {
                $placeId = $matches[1];
            }
        }

        if ($latitude && $longitude) {
            $inIndia = ($latitude >= 6 && $latitude <= 37) && ($longitude >= 68 && $longitude <= 97);
            if (!$inIndia) {
                return back()->withErrors(['location_url' => 'Only locations within India are allowed.']);
            }
        }

        //dd("Hello");
        // Upload featured image
        $path = $request->file('featured_image')->store('featured_images', 'public');
        //dd($path);
        //dd("lat: " . $request->latitude . " long: " . $request->longitude . " Placeid: " . $request->place_id . " address: " . $request->address);
        //dd(Str::slug($request->custom_service_name));
        $listing = Listing::create([
            'vendor_id' => auth()->id(),
            'category_id' => $request->category_id,
            'custom_service_name' => $request->custom_service_name,
            'custom_service_slug' => Str::slug($request->custom_service_name),
            'experience' => $request->experience, //Roopesh Krishna 11/26/2025
            'description' => $request->description,
            'featured_image' => $path,
            'price' => $request->price, //Roopesh Krishna 20_Dec_2025
            // Save location fields
            'place_id' => $request->place_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'address' => $request->address,
            'colony' => $request->colony,
            'area' => $request->area,

            'pincode' => $request->pincode,
            'state' => $request->state,
            'city' => $request->city,

            //'youtube_links' => array_filter($validated['youtube_links'] ?? []), // ✅ save YouTube links

            'status' => 'pending',
        ]);

        // ✅ Handle YouTube Links
        $youtubeLinks = $request->input('youtube_links', []);
        $validLinks = [];

        // Optional: Validate format of YouTube links
        $youtubePattern = '/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w\-]{11}(&.*)?$/';
        foreach ($youtubeLinks as $link) {
            $link = trim($link);
            if ($link && preg_match($youtubePattern, $link)) {
                $validLinks[] = $link;
            }
        }

        // Save valid links to database as JSON
        $listing->youtube_links = json_encode($validLinks);
        //$listing->save();

        $listing->subcategories()->sync($request->subcategories ?? []);

        
        // Save albums
        $pendingPhotos = AlbumPhoto::where('user_id', auth()->id())
            ->whereNull('album_id')
            ->get()
            ->groupBy('temp_album_name');

        $albumsInput = request('albums', []); // read from form

        foreach ($pendingPhotos as $albumName => $photos) {
            // Find matching album input (by name)
            $albumInput = collect($albumsInput)->firstWhere('name', $albumName);

            // If user selected a featured photo, use that
            $featuredId = $albumInput['featured'] ?? null;
            $featuredPhoto = $photos->firstWhere('id', $featuredId) 
                            ?? $photos->first();

            // Slug for folder
            $albumSlug = Str::slug($albumName, '_');
            $finalFolder = 'user_' . auth()->id() . '/listing_' . $listing->id . '/' . $albumSlug;

            // Make sure folder exists
            \Storage::disk('public')->makeDirectory($finalFolder);

            // Create album (featured image will be updated later)
            $album = Album::create([
                'listing_id'     => $listing->id,
                'name'           => $albumName,
                'featured_image' => null,
            ]);

            foreach ($photos as $photo) {
                $oldPath = $photo->file_path;
                $fileName = basename($oldPath);
                $newPath = $finalFolder . '/' . $fileName;

                if (\Storage::disk('public')->exists($oldPath)) {
                    \Storage::disk('public')->move($oldPath, $newPath);
                }

                // ✅ Check against the featuredId from form
                $isFeatured = $featuredId && $photo->id == $featuredId;

                $photo->update([
                    'album_id'        => $album->id,
                    'listing_id'      => $listing->id,
                    'temp_album_name' => null,
                    'file_path'       => $newPath,
                    'is_featured'     => $isFeatured,
                ]);

                if ($isFeatured) {
                    $album->update(['featured_image' => $newPath]);
                }
            }
        }

        ListingPortfolioImage::where('user_id', auth()->id())
            ->whereNull('listing_id')
            ->update(['listing_id' => $listing->id]);

        $listing->location_verified_by = 'none';
        $listing->location_verified_by_user_id = null;
        
        $listing->save();

        $vendor = auth()->user();

        // Roopesh Krishna 30-Dec-2025 start
        // Get all super-admin users


        $admins = User::role('super-admin')->pluck('id');

        foreach ($admins as $adminId) {
            Notification::create([
                'receiver_id' => $adminId,
                'creator_id'  => auth()->id(), // vendor
                'listing_id'  => $listing->id,
                'type'        => 'listing_created',
                'is_read'     => false,
            ]);
        }
        // Roopesh Krishna 30-Dec-2025 end
        //dd($vendor['name']);

        $adminEmails = User::role('admin')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar
        $staffEmails = User::role('staff')->pluck('name', 'email')->toArray(); // assuming roles via Spatie or similar

        $recipients = [];
        $recipients = array_merge($recipients, $adminEmails, $staffEmails);

        $emailData = [
            'subject'     => 'Your Listing Created',
            'name'        => $vendor['name'],
            'messageText' => "Your listing <b>'{$listing->custom_service_name}'</b> has been created."
        ];

        // Send to Vendor
        $this->sendEmailNotification($vendor['email'], $emailData['subject'], 'admin.emails.listing-status', $emailData);
        //dd("Email Sent to Vendor");
        // Send to Admin or Admin or Staff
        foreach ($recipients as $email => $name) {
            //Mail::to($email)->send(new ListingApprovedMail($listing, $user));
            //dd($email);
            $sendingEmail = $this->sendEmailNotification($email, "Vendor Listing with vendor name '{$vendor['name']}' created", 'admin.emails.listing-status', [
                'subject'     => "Vendor Listing with vendor name '{$vendor['name']}' created",
                'name'        => $name,
                'messageText' => "The listing <b>'{$listing->custom_service_name}'</b> of vendor with name <b>'{$vendor['name']}'</b> has been created."
            ]);
            //dd("Email Sent to Admin/Staff");
            //dd($sendingEmail);
        }
        //dd("Emails Sent");

        return redirect()->route('vendor.listings.index')->with('success', 'Listing submitted. Awaiting approval.');
    }

    public function edit(Listing $listing)
    {
        
        $this->authorize('update', $listing);
        // $categories = Category::all();
        // $listing->load('subcategories');

        //dd($listing->load('subcategories'));

        $categories = Category::with('subcategories')->get();

        // Only subcategory IDs attached to this listing
        $selectedSubcategories = $listing->subcategories()->pluck('subcategories.id')->toArray();

        // load albums with their photos
        $albums = $listing->albums()->with('photos')->get();

        //dd($albums);

        //dd($listing);

        // Decode YouTube links (JSON → array) for form preloading
        $listing->youtube_links = json_decode($listing->youtube_links, true) ?? [];

        return view('vendor.listings.edit', compact('listing', 'categories', 'selectedSubcategories', 'albums'));
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        $validated = $request->validate([
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:12048',
            'custom_service_name' => 'required|string|max:255',
            'experience' => 'nullable|integer|min:0|max:255', //Added by  Roopesh Krishna 29-nov-2025
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'subcategories' => 'array',
            'subcategories.*' => 'exists:subcategories,id',
            'price' => 'required|nullable|numeric|min:0|max:99999999.99',   //Roopesh Krishna 20_Dec_2025 start
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'place_id' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'colony' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',

            'pincode' => 'required|digits:6',
            //'pincode' => $request->pincode,
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',

            // Albums
            'albums' => 'array|max:6', // max 6 albums
            'albums.*.id' => 'nullable|exists:albums,id',
            'albums.*.name' => 'required|string|max:255',
            'albums.*.photos' => 'array',
            'albums.*.photos.*' => 'nullable|integer|exists:album_photos,id',
            'albums.*.removed_photos.*' => 'nullable|integer',
        ]);

        // Handle location (same parsing as store)
        $latitude = $validated['latitude'] ?? $listing->latitude;
        $longitude = $validated['longitude'] ?? $listing->longitude;
        $placeId = $validated['place_id'] ?? $listing->place_id;

        if (!empty($validated['location_url'])) {
            $url = $validated['location_url'];

            if (preg_match('/@([-0-9.]+),([-0-9.]+)/', $url, $matches)) {
                $latitude = $matches[1];
                $longitude = $matches[2];
            }
            if (preg_match('/placeid=([^&]+)/', $url, $matches)) {
                $placeId = $matches[1];
            }
        }

        if ($latitude && $longitude) {
            $inIndia = ($latitude >= 6 && $latitude <= 37) && ($longitude >= 68 && $longitude <= 97);
            if (!$inIndia) {
                return back()->withErrors(['location_url' => 'Only locations within India are allowed.']);
            }
        }

        // $request->validate([
        //     'category_id' => 'required|exists:categories,id',
        //     'custom_service_name' => 'nullable|string|max:255',
        // ]);

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            if ($listing->featured_image && \Storage::disk('public')->exists($listing->featured_image)) {
                \Storage::disk('public')->delete($listing->featured_image);
            }

            $path = $request->file('featured_image')->store('featured_images', 'public');
            $validated['featured_image'] = $path;
        }
        
        //dd("Experience: " . $validated['experience']);

        $listing->update([
            'category_id' => $validated['category_id'],
            'custom_service_name' => $validated['custom_service_name'],
            'experience' => $validated['experience'] ?? $listing->experience, // Added Roopesh Krishna  29-nov-2025
            'description' => $validated['description'],
            'featured_image' => $validated['featured_image'] ?? $listing->featured_image,

            'price' => $request->price, //Roopesh Krishna 20_Dec_2025

            // location fields
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'place_id' => $validated['place_id'],
            'address' => $validated['address'],
            'colony'   => $validated['colony'],
            'area'    => $validated['area'],

            'pincode' => $validated['pincode'],
            'state'   => $validated['state'],
            'city'    => $validated['city'],
        ]);

        // ✅ Handle YouTube Links
        $youtubeLinks = $request->input('youtube_links', []);
        $validLinks = [];

        // Optional: Validate format of YouTube links
        $youtubePattern = '/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w\-]{11}(&.*)?$/';
        foreach ($youtubeLinks as $link) {
            $link = trim($link);
            if ($link && preg_match($youtubePattern, $link)) {
                $validLinks[] = $link;
            }
        }

        // Save valid links to database as JSON
        $listing->youtube_links = json_encode($validLinks);
        //$listing->save();

        $listing->subcategories()->sync($validated['subcategories'] ?? []);

        /** ------------------------------
         *  HANDLE ALBUMS
         * ------------------------------ */
        // Get albums input from request (safe default = empty array)
        $albumsInput = $request->input('albums', []);
        //dd($albumsInput);
        // Find deleted albums
        $existingAlbumIds = $listing->albums()->pluck('id')->toArray();
        $receivedAlbumIds = collect($albumsInput)->pluck('id')->filter()->toArray();
        $deletedAlbumIds = array_diff($existingAlbumIds, $receivedAlbumIds);
        //dd($deletedAlbumIds);
        foreach ($deletedAlbumIds as $deletedId) {
            $album = Album::find($deletedId);
            if ($album) {
                // Delete photos
                foreach ($album->photos as $photo) {
                    if (Storage::disk('public')->exists($photo->file_path)) {
                        Storage::disk('public')->delete($photo->file_path);
                    }
                    $photo->delete();
                }

                // Delete folder
                $albumFolder = 'user_' . auth()->id() . '/listing_' . $listing->id . '/' . Str::slug($album->name);
                Storage::disk('public')->deleteDirectory($albumFolder);

                $album->delete();
            }
        }

        // Update or create albums
        foreach ($albumsInput as $albumData) {
            if (!empty($albumData['id'])) {
                // Update existing album
                $album = Album::where('id', $albumData['id'])
                    ->where('listing_id', $listing->id)
                    ->first();

                if ($album) {
                    $oldName = $album->name;
                    $newName = $albumData['name'];

                    // Keep these photos
                    $album->photos()->whereNotIn('id', $albumData['photos'] ?? [])->delete();

                    // Delete removed photos explicitly
                    if (!empty($albumData['removed_photos'])) {
                        AlbumPhoto::whereIn('id', $albumData['removed_photos'])->delete();
                    }

                    // If name changed → rename folder + update paths
                    if ($oldName !== $newName) {
                        $oldFolder = 'user_' . auth()->id() . '/listing_' . $listing->id . '/' . Str::slug($oldName);
                        $newFolder = 'user_' . auth()->id() . '/listing_' . $listing->id . '/' . Str::slug($newName);

                        if (Storage::disk('public')->exists($oldFolder)) {
                            Storage::disk('public')->makeDirectory($newFolder);

                            foreach ($album->photos as $photo) {
                                $oldPath = $photo->file_path;
                                $fileName = basename($oldPath);
                                $newPath = $newFolder . '/' . $fileName;

                                if (Storage::disk('public')->exists($oldPath)) {
                                    Storage::disk('public')->move($oldPath, $newPath);
                                }

                                $photo->update(['file_path' => $newPath]);
                            }

                            // Update featured image path too
                            if ($album->featured_image) {
                                $featuredFile = basename($album->featured_image);
                                $album->featured_image = $newFolder . '/' . $featuredFile;
                            }

                            // Cleanup old folder
                            Storage::disk('public')->deleteDirectory($oldFolder);
                        }
                    }
                    //dd($album->featured_image);
                    // Update album name + keep featured_image
                    $newName = $albumData['name'] ?? $album->name;
                    $album->update([
                        'name' => $newName,
                        'featured_image' => $album->featured_image
                    ]);

                    // Prepare photo id list (ensure it's an array)
                    $photoIds = is_array($albumData['photos']) ? $albumData['photos'] : [];

                    // Ensure featured photo id (if any) is present in the list so it won't be deleted
                    $featuredPhotoId = $albumData['featured'] ?? null;
                    if ($featuredPhotoId && !in_array($featuredPhotoId, $photoIds, true)) {
                        $photoIds[] = $featuredPhotoId;
                    }

                    // Delete photos removed by client
                    if (!empty($photoIds)) {
                        $album->photos()->whereNotIn('id', $photoIds)->delete();
                    } else {
                        // If client sent empty list -> remove all existing photos
                        $album->photos()->delete();
                    }

                    // Attach provided photo records to this album / listing and clear temp flags
                    if (!empty($photoIds)) {
                        AlbumPhoto::whereIn('id', $photoIds)
                            ->update([
                                'album_id'       => $album->id,
                                'listing_id'     => $listing->id,
                                'temp_album_name'=> null
                            ]);
                    }

                    // Reset is_featured for this album
                    AlbumPhoto::where('album_id', $album->id)->update(['is_featured' => false]);

                    // Try to fetch the requested featured photo (do NOT require album_id)
                    $featuredPhoto = null;
                    if ($featuredPhotoId) {
                        $featuredPhoto = AlbumPhoto::where('id', $featuredPhotoId)->first();

                        // If found but not yet attached, attach it now
                        if ($featuredPhoto && $featuredPhoto->album_id !== $album->id) {
                            $featuredPhoto->update([
                                'album_id'       => $album->id,
                                'listing_id'     => $listing->id,
                                'temp_album_name'=> null
                            ]);
                        }
                    }

                    // Fallback: pick first photo in album if no valid featured found
                    if (!$featuredPhoto) {
                        $featuredPhoto = AlbumPhoto::where('album_id', $album->id)->first();
                    }

                    // Apply featured flag and update album->featured_image
                    if ($featuredPhoto) {
                        $featuredPhoto->update(['is_featured' => true]);
                        $album->update(['featured_image' => $featuredPhoto->file_path]);
                    } else {
                        // no photos exist
                        $album->update(['featured_image' => null]);
                    }
                    
                }
            } else {
                // Create new album
                $folder = 'user_' . auth()->id() . '/listing_' . $listing->id . '/' . Str::slug($albumData['name']);
                Storage::disk('public')->makeDirectory($folder);

                $album = $listing->albums()->create([
                    'name' => $albumData['name'],
                ]);

                AlbumPhoto::whereIn('id', $albumData['photos'] ?? [])
                    ->update([
                        'album_id' => $album->id,
                        'listing_id' => $listing->id,
                        'temp_album_name' => null
                    ]);

                // Reset is_featured
                AlbumPhoto::where('album_id', $album->id)->update(['is_featured' => false]);

                // Set featured image
                if (!empty($albumData['featured'])) {
                    $featuredPhoto = AlbumPhoto::find($albumData['featured']);
                } else {
                    $featuredPhoto = AlbumPhoto::where('album_id', $album->id)->first();
                }

                if ($featuredPhoto) {
                    $featuredPhoto->update(['is_featured' => true]);
                    $album->update(['featured_image' => $featuredPhoto->file_path]);
                }
            }
        }
        //Albums End

        // Assign user’s pending portfolio images to this listing
        ListingPortfolioImage::where('user_id', auth()->id())
            ->whereNull('listing_id')
            ->update(['listing_id' => $listing->id]);

        $listing->location_verified_by = 'none';
        $listing->location_verified_by_user_id = null;
        $listing->status = 'pending';

        $listing->save();

        return redirect()->route('vendor.listings.index')->with('success', 'Listing updated waiting for admin approval.');
    }

    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);

        $listing->delete();
        return back()->with('success', 'Listing deleted.');
    }

    public function show(Listing $listing, Request $request)
    {
        // Load relationships
        $listing->load([
            'category',
            'subcategories',
            'albums.photos' => function($q) {
                $q->orderBy('id', 'asc'); // optional ordering of photos
            }
        ]);

        $listing->youtube_links = json_decode($listing->youtube_links, true) ?? [];

        $user = Auth::user();
        if($user->hasRole('vendor')){
            return view('vendor.listings.show', compact('listing'));
        } elseif($user->hasRole('admin|super-admin')){
            return view('admin.listings.show', compact('listing'));
        } elseif($user->hasRole('staff')){
            return view('staff.listings.show', compact('listing'));
        }else{
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/');
        }

        return view('vendor.listings.show', compact('listing'));
    }

    public function portfolioUpload(Request $request, $listingId)
    {
        //dd("Hello");
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:12048',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = 'portfolio_' . uniqid() . '.' . $file->getClientOriginalExtension();
            //$uniqueName = 'portfolio_' . Str::uuid() . '.' . $extension;
            $path = $file->storeAs('portfolio', $filename, 'public');

            $image = ListingPortfolioImage::create([
                'listing_id' => null, // not yet assigned
                'user_id' => auth()->id(),
                'file_path' => $path,
            ]);

            //dd($image);

            return response()->json(['success' => true, 'id' => $image->id, 'url' => $path]);
        }

        return response()->json(['success' => false], 400);
    }

    public function portfolioDelete($id)
    {
        $image = ListingPortfolioImage::findOrFail($id);

        // Optional: delete from storage
        Storage::disk('public')->delete($image->file_path);

        $image->delete();

        return response()->json(['success' => true]);
    }

    // Roopesh Krishna 28-Dec-2025 start
    // public function markAllRead()
    // {
    //     Notification::where('vendor_id', Auth::id())
    //         ->where('is_read', false)
    //         ->update(['is_read' => true]);

    //     return redirect()->route('vendor.listings.index');
    // }
    // Roopesh Krishna 28-Dec-2025 end

    // Roopesh Krishna 30-Dec-2025 start

    public function markRead(Notification $notification)
    {
        if ($notification->receiver_id == auth()->id() && !$notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        // Redirect to the related listing
        return redirect()->route('admin.listings.show', $notification->listing_id);
    }
    // Roopesh Krishna 30-Dec-2025 end
}