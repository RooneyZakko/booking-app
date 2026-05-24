<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TicketCategory;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{
    public function index()
    {
        return TicketCategory::with('event')
            ->latest()
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity_available' => ['required', 'integer', 'min:1'],
        ]);

        $event = Event::findOrFail($validated['event_id']);

        $currentTotalTickets = TicketCategory::where('event_id', $event->id)
            ->sum('quantity_available');

        $newTotalTickets = $currentTotalTickets + $validated['quantity_available'];

        if ($newTotalTickets > $event->capacity) {
            return response()->json([
                'message' => 'Het totaal aantal tickets mag niet groter zijn dan de event capaciteit. Event capaciteit: '
                    . $event->capacity
                    . '. Huidige tickets: '
                    . $currentTotalTickets
                    . '. Je kunt nog maximaal '
                    . max(0, $event->capacity - $currentTotalTickets)
                    . ' tickets toevoegen.',
            ], 422);
        }

        $ticketCategory = TicketCategory::create([
            'event_id' => $validated['event_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'quantity_available' => $validated['quantity_available'],
            'quantity_sold' => 0,
        ]);

        return response()->json([
            'message' => 'Ticket category created successfully',
            'ticket_category' => $ticketCategory->load('event'),
        ], 201);
    }

    public function show(TicketCategory $ticketCategory)
    {
        return response()->json(
            $ticketCategory->load('event')
        );
    }

    public function update(Request $request, TicketCategory $ticketCategory)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity_available' => ['required', 'integer', 'min:1'],
        ]);

        $event = Event::findOrFail($validated['event_id']);

        if ($validated['quantity_available'] < $ticketCategory->quantity_sold) {
            return response()->json([
                'message' => 'Je kunt het aantal beschikbare tickets niet lager maken dan het aantal verkochte tickets. Er zijn al '
                    . $ticketCategory->quantity_sold
                    . ' tickets verkocht.',
            ], 422);
        }

        $otherTicketsTotal = TicketCategory::where('event_id', $event->id)
            ->where('id', '!=', $ticketCategory->id)
            ->sum('quantity_available');

        $newTotalTickets = $otherTicketsTotal + $validated['quantity_available'];

        if ($newTotalTickets > $event->capacity) {
            return response()->json([
                'message' => 'Het totaal aantal tickets mag niet groter zijn dan de event capaciteit. Event capaciteit: '
                    . $event->capacity
                    . '. Andere ticketcategorieën samen: '
                    . $otherTicketsTotal
                    . '. Je kunt voor deze ticketcategorie maximaal '
                    . max(0, $event->capacity - $otherTicketsTotal)
                    . ' tickets instellen.',
            ], 422);
        }

        $ticketCategory->update([
            'event_id' => $validated['event_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'quantity_available' => $validated['quantity_available'],
        ]);

        return response()->json([
            'message' => 'Ticket category updated successfully',
            'ticket_category' => $ticketCategory->fresh()->load('event'),
        ]);
    }

    public function destroy(TicketCategory $ticketCategory)
    {
        if ($ticketCategory->quantity_sold > 0) {
            return response()->json([
                'message' => 'Deze ticketcategorie kan niet verwijderd worden, omdat er al tickets verkocht zijn.',
            ], 422);
        }

        $ticketCategory->delete();

        return response()->json([
            'message' => 'Ticket category deleted successfully',
        ]);
    }
}