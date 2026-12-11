<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()
            ->wishlists()
            ->latest()
            ->get();

        return response()->json($items);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tmdb_id' => ['required', 'integer', 'min:1'],
            'media_type' => ['required', 'in:movie,tv'],
            'title' => ['required', 'string', 'max:255'],
            'poster_path' => ['nullable', 'string', 'max:255'],
        ]);

        $item = $request->user()->wishlists()->firstOrCreate(
            [
                'tmdb_id' => $data['tmdb_id'],
                'media_type' => $data['media_type'],
            ],
            [
                'title' => $data['title'],
                'poster_path' => $data['poster_path'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Added to wishlist.',
            'item' => $item,
        ], 201);
    }

    public function destroy(Request $request, int $tmdb_id, string $media_type)
    {
        abort_unless(in_array($media_type, ['movie', 'tv'], true), 400);

        $deleted = $request->user()->wishlists()
            ->where('tmdb_id', $tmdb_id)
            ->where('media_type', $media_type)
            ->delete();

        return response()->json([
            'message' => $deleted
                ? 'Removed from wishlist.'
                : 'Item was not in your wishlist.',
        ]);
    }
}