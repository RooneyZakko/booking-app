<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'events' => Event::count(),
            'reservations' => Reservation::count(),
            'users' => User::count(),
            'revenue' => Reservation::where('status', 'confirmed')->sum('total_price'),
            'latest_reservations' => Reservation::with(['user', 'event'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}