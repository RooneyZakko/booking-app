<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventImageController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_main' => ['nullable', 'boolean'],
        ]);

        $path = $request->file('image')->store('events', 'public');

        if ($request->boolean('is_main')) {
            $event->images()->update(['is_main' => false]);
        }

        $image = EventImage::create([
            'event_id' => $event->id,
            'image_path' => $path,
            'is_main' => $request->boolean('is_main'),
        ]);

        return response()->json($image, 201);
    }

    public function destroy(EventImage $eventImage)
    {
        Storage::disk('public')->delete($eventImage->image_path);

        $eventImage->delete();

        return response()->json([
            'message' => 'Image deleted successfully',
        ]);
    }
}