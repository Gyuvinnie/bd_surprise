<?php

namespace App\Http\Controllers;

use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WishController extends Controller
{
    public function index(): JsonResponse
    {
        $wishes = Wish::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $wishes,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'guest_name' => 'required|string|max:100',
            'message'    => 'required|string|max:1000',
        ]);

        $colors = ['#c9a96e', '#8b7355', '#d4b896', '#a67c52', '#6b4f3a'];
        $validated['avatar_color'] = $colors[array_rand($colors)];

        $wish = Wish::create($validated);

        return response()->json([
            'success' => true,
            'data' => $wish,
            'message' => 'Your wish has been sent with love! 🎂',
        ], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $wish = Wish::findOrFail($id);
        $wish->delete();

        return response()->json([
            'success' => true,
            'message' => 'Wish removed.',
        ]);
    }
}