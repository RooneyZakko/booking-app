<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtistController extends Controller
{
    public function index()
    {
        return Artist::latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'bio' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'website' => ['nullable', 'string'],
            'instagram' => ['nullable', 'string'],
        ]);

        $artist = Artist::create([
            ...$validated,
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
        ]);

        return response()->json($artist, 201);
    }

    public function show(Artist $artist)
    {
        return $artist;
    }

    public function update(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'bio' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'website' => ['nullable', 'string'],
            'instagram' => ['nullable', 'string'],
        ]);

        $artist->update([
            ...$validated,
            'slug' => Str::slug($validated['name']) . '-' . $artist->id,
        ]);

        return response()->json($artist);
    }

    public function destroy(Artist $artist)
    {
        $artist->delete();

        return response()->json([
            'message' => 'Artist deleted successfully',
        ]);
    }
}