<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(): JsonResponse
    {
        $photos = Gallery::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $photos,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image'         => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'caption'       => 'nullable|string|max:300',
            'uploader_name' => 'required|string|max:100',
            'year'          => 'nullable|integer|min:1900|max:2100',
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        $photo = Gallery::create([
            'image_path'    => $path,
            'caption'       => $validated['caption'] ?? null,
            'uploader_name' => $validated['uploader_name'],
            'year'          => $validated['year'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'data'    => $photo,
            'message' => 'Memory added to the gallery! 📸',
        ], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $photo = Gallery::findOrFail($id);
        Storage::disk('public')->delete($photo->image_path);
        $photo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Photo removed.',
        ]);
    }
}