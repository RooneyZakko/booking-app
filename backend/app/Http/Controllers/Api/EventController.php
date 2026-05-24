<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with([
            'category',
            'artist',
            'venue',
            'ticketCategories',
            'images',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        return response()->json(
            $query->latest()->paginate(12)
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'artist_id' => ['nullable', 'exists:artists,id'],

            'title' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],

            'start_datetime' => ['required', 'date'],
            'end_datetime' => ['required', 'date', 'after:start_datetime'],

            'base_price' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],

            'status' => ['required', 'in:draft,published,cancelled,completed'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $venue = Venue::findOrFail($validated['venue_id']);

        if ($validated['capacity'] > $venue->capacity) {
            return response()->json([
                'message' => 'De capaciteit van het event mag niet groter zijn dan de capaciteit van de locatie. Deze locatie heeft maximaal ' . $venue->capacity . ' plaatsen.',
            ], 422);
        }

        $event = Event::create([
            'category_id' => $validated['category_id'],
            'venue_id' => $validated['venue_id'],
            'artist_id' => $validated['artist_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'description' => $validated['description'],
            'start_datetime' => $validated['start_datetime'],
            'end_datetime' => $validated['end_datetime'],
            'base_price' => $validated['base_price'],
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
            'is_featured' => $validated['is_featured'] ?? false,
        ]);

        return response()->json([
            'message' => 'Event created successfully',
            'event' => $event->load([
                'category',
                'artist',
                'venue',
                'ticketCategories',
                'images',
            ]),
        ], 201);
    }

    public function show(Event $event)
    {
        return response()->json(
            $event->load([
                'category',
                'artist',
                'venue',
                'ticketCategories',
                'images',
            ])
        );
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'artist_id' => ['nullable', 'exists:artists,id'],

            'title' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],

            'start_datetime' => ['required', 'date'],
            'end_datetime' => ['required', 'date', 'after:start_datetime'],

            'base_price' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],

            'status' => ['required', 'in:draft,published,cancelled,completed'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $venue = Venue::findOrFail($validated['venue_id']);

        if ($validated['capacity'] > $venue->capacity) {
            return response()->json([
                'message' => 'De capaciteit van het event mag niet groter zijn dan de capaciteit van de locatie. Deze locatie heeft maximaal ' . $venue->capacity . ' plaatsen.',
            ], 422);
        }

        $totalTickets = $event->ticketCategories()->sum('quantity_available');

        if ($validated['capacity'] < $totalTickets) {
            return response()->json([
                'message' => 'De event capaciteit mag niet lager zijn dan het totaal aantal bestaande tickets. Er zijn al ' . $totalTickets . ' tickets ingesteld voor dit event.',
            ], 422);
        }

        $event->update([
            'category_id' => $validated['category_id'],
            'venue_id' => $validated['venue_id'],
            'artist_id' => $validated['artist_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title'], $event->id),
            'description' => $validated['description'],
            'start_datetime' => $validated['start_datetime'],
            'end_datetime' => $validated['end_datetime'],
            'base_price' => $validated['base_price'],
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
            'is_featured' => $validated['is_featured'] ?? false,
        ]);

        return response()->json([
            'message' => 'Event updated successfully',
            'event' => $event->fresh()->load([
                'category',
                'artist',
                'venue',
                'ticketCategories',
                'images',
            ]),
        ]);
    }

    public function destroy(Event $event)
    {
        if ($event->reservations()->exists()) {
            return response()->json([
                'message' => 'Dit event kan niet verwijderd worden, omdat er reserveringen aan gekoppeld zijn.',
            ], 422);
        }

        $event->delete();

        return response()->json([
            'message' => 'Event deleted successfully',
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Event::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}