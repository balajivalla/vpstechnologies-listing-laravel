<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Album;
use App\Models\AlbumPhoto;
use Illuminate\Support\Str;

class AlbumController extends Controller
{
    
    
    public function albumPhotoUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:12048',
            'album_name' => 'required|string|max:255',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = uniqid('photo_') . '.' . $file->getClientOriginalExtension();

            // temp folder: user_{id}/temp/{album_name_slug}
            $albumFolder = Str::slug($request->album_name, '_');
            $path = $file->storeAs(
                'user_' . auth()->id() . '/temp/' . $albumFolder,
                $filename,
                'public'
            );

            $photo = AlbumPhoto::create([
                'album_id'        => null, // assigned later when listing is saved
                'listing_id'      => null, // assigned later
                'user_id'         => auth()->id(),
                'file_path'       => $path,
                'temp_album_name' => $request->album_name,
                'is_featured'     => false,
            ]);
            
            /*$photo = AlbumPhoto::create([
                'album_id'        => null,
                'user_id'         => auth()->id(),
                'file_path'       => $path,
                'temp_album_name' => $request->album_name,
            ]);*/

            return response()->json([
                'success' => true,
                'id'      => $photo->id,
                'url'     => asset('storage/' . $path),
            ]);
        }

        return response()->json(['success' => false], 400);
    }

    public function uploadPhotoWhileEdit(Request $request)
    {
        //dd("Hello");
        $request->validate([
            'file' => 'required|image|max:10240', // 10 MB
            'listing_id' => 'required|exists:listings,id',
        ]);

        $albumId = $request->input('album_id');
        $tempAlbumName = $request->input('temp_album_name');
        $listingId = $request->input('listing_id');

        if (!$albumId && !$tempAlbumName) {
            return response()->json([
                'success' => false,
                'message' => 'Album identifier missing.'
            ]);
        }
        //dd("Hello");

        // Resolve album folder path
        if ($albumId) {
            $album = Album::findOrFail($albumId);
            $folderPath = 'user_' . auth()->id() . '/listing_' . $listingId . '/' . Str::slug($album->name);
        } else {
            $folderPath = 'user_' . auth()->id() . '/listing_' . $listingId . '/' . Str::slug($tempAlbumName);
        }

        // Store file
        $path = $request->file('file')->store($folderPath, 'public');
        $url  = Storage::disk('public')->url($path);

        // Save photo record
        $photo = new AlbumPhoto([
            'file_path'   => $path,
            'user_id'     => auth()->id(),
            'listing_id'  => $listingId,
            'is_featured' => false, // default false, can be set later
        ]);

        if ($albumId) {
            $photo->album_id = $albumId;
        } else {
            $photo->temp_album_name = $tempAlbumName;
        }

        $photo->save();

        return response()->json([
            'success'   => true,
            'photo_id'  => $photo->id,
            'file_url'  => $url,
        ]);

        // Resolve album name & folder
        /*if ($albumId) {
            $album = Album::findOrFail($albumId);
            $albumName = $album->name;
        } else {
            $albumName = $tempAlbumName;
        }

        $albumSlug = Str::slug($albumName, '_');
        $listingId = $request->listing_id;

        // ✅ Folder structure: user_{id}/listing_{listingId}/{album_slug}
        $folderPath = 'user_' . auth()->id() . '/listing_' . $listingId . '/' . $albumSlug;

        // Generate unique filename
        $filename = uniqid('photo_') . '.' . $request->file('file')->getClientOriginalExtension();

        // Store file
        $path = $request->file('file')->storeAs($folderPath, $filename, 'public');

        // Public URL
        $url = Storage::disk('public')->url($path);

        // Save photo record
        $photo = new AlbumPhoto();
        $photo->file_path = $path;
        $photo->user_id   = auth()->id();

        if ($albumId) {
            $photo->album_id = $albumId;   // already linked album
        } else {
            $photo->temp_album_name = $tempAlbumName; // still waiting for album creation
        }

        $photo->save();

        return response()->json([
            'success'   => true,
            'photo_id'  => $photo->id,
            'file_url'  => $url,
        ]);*/
    }

    public function delete($id)
    {
        $image = AlbumPhoto::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (Storage::disk('public')->exists($image->file_path)) {
            Storage::disk('public')->delete($image->file_path);
        }

        $image->delete();

        return response()->json(['success' => true]);
    }

    public function deletePhoto(AlbumPhoto $photo, Request $request)
    {
        //dd($photo->album->listing->vendor_id);
        // ✅ Check permissions (optional, but recommended)
        if ($photo->album && $photo->album->listing) {
            if ($photo->album->listing->vendor_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }
        }

        // ✅ Delete from S3
        // if ($photo->file_path && Storage::disk('s3')->exists($photo->file_path)) {
        //     Storage::disk('s3')->delete($photo->file_path);
        // }

        // ✅ Delete DB record
        $photo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Photo deleted successfully',
        ]);
    }
}