<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function index()
    {
        return Reservation::with([
            'user',
            'event',
            'ticketCategory',
            'payment',
        ])
            ->latest()
            ->paginate(15);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'ticket_category_id' => ['required', 'exists:ticket_categories,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        return DB::transaction(function () use ($validated) {
            $ticketCategory = TicketCategory::where('id', $validated['ticket_category_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $ticketCategory->event_id !== (int) $validated['event_id']) {
                return response()->json([
                    'message' => 'Ticket category does not belong to this event.',
                ], 422);
            }

            $availableTickets = $ticketCategory->quantity_available - $ticketCategory->quantity_sold;

            if ($validated['quantity'] > $availableTickets) {
                return response()->json([
                    'message' => 'Not enough tickets available.',
                    'available_tickets' => $availableTickets,
                ], 422);
            }

            $totalPrice = $ticketCategory->price * $validated['quantity'];

            $reservation = Reservation::create([
                'user_id' => auth()->id(),
                'event_id' => $validated['event_id'],
                'ticket_category_id' => $validated['ticket_category_id'],
                'quantity' => $validated['quantity'],
                'total_price' => $totalPrice,
                'reservation_code' => 'RES-' . strtoupper(Str::random(10)),
                'status' => 'confirmed',
            ]);

            $ticketCategory->increment('quantity_sold', $validated['quantity']);

            return response()->json([
                'message' => 'Reservation created successfully',
                'reservation' => $reservation->load(['event', 'ticketCategory']),
            ], 201);
        });
    }

    public function myReservations()
    {
        return Reservation::with([
            'event',
            'ticketCategory',
            'payment',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
    }

    public function show(Reservation $reservation)
    {
        if (!auth()->user()->isAdmin() && $reservation->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        return $reservation->load([
            'user',
            'event',
            'ticketCategory',
            'payment',
        ]);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
        ]);

        $oldStatus = $reservation->status;

        $reservation->update([
            'status' => $validated['status'],
        ]);

        if ($validated['status'] === 'cancelled' && $oldStatus !== 'cancelled') {
            $reservation->ticketCategory()->decrement('quantity_sold', $reservation->quantity);
        }

        return response()->json([
            'message' => 'Reservation updated successfully',
            'reservation' => $reservation->load(['user', 'event', 'ticketCategory']),
        ]);
    }

    public function destroy(Reservation $reservation)
    {
        if ($reservation->status !== 'cancelled') {
            $reservation->ticketCategory()->decrement('quantity_sold', $reservation->quantity);
        }

        $reservation->delete();

        return response()->json([
            'message' => 'Reservation deleted successfully',
        ]);
    }
}