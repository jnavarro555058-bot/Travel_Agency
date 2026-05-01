<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItineraryController extends Controller
{
    public function index()
    {
        $itineraries = Itinerary::with(['booking.user', 'booking.package'])
            ->whereHas('booking', fn ($query) => $query->where('agent_id', Auth::id()))
            ->latest()
            ->get();

        return view('agent.itineraries.index', compact('itineraries'));
    }

    public function create()
    {
        return view('agent.itineraries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'schedule' => ['required', 'string'],
            'activities' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);
        abort_unless($booking->agent_id === Auth::id(), 403);

        $itinerary = Itinerary::updateOrCreate(
            ['booking_id' => $validated['booking_id']],
            [
                'schedule' => $validated['schedule'],
                'activities' => $validated['activities'],
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return redirect()->route('agent.itineraries.show', $itinerary)
            ->with('success', 'Itinerary saved successfully.');
    }

    public function show(Itinerary $itinerary)
    {
        $itinerary->load(['booking.user', 'booking.package']);
        abort_unless($itinerary->booking && $itinerary->booking->agent_id === Auth::id(), 403);

        return view('agent.itineraries.show', compact('itinerary'));
    }
}
