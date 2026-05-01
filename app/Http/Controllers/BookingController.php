<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAgent()) {
            $bookings = Booking::with(['user', 'package', 'payment', 'voucher'])
                ->where('agent_id', $user->id)
                ->latest()
                ->get();

            return view('agent.bookings.index', compact('bookings'));
        }

        $bookings = Booking::with(['package', 'agent', 'payment', 'voucher', 'itinerary'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('customer.bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('agent.bookings.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'package_id' => ['required', 'exists:packages,id'],
        ];

        if ($user->isAgent()) {
            $rules['booking_date'] = ['required', 'date'];
            $rules['user_id'] = ['required', 'exists:users,id'];
            $rules['status'] = ['required', 'in:pending,confirmed,cancelled,completed'];
        } else {
            $rules['booking_date'] = ['nullable', 'date'];
        }

        $validated = $request->validate($rules);

        $customerId = $user->isCustomer() ? $user->id : $validated['user_id'];
        $agentId = $user->isAgent() ? $user->id : User::where('role', 'agent')->orderBy('id')->value('id');

        $booking = Booking::create([
            'user_id' => $customerId,
            'agent_id' => $agentId,
            'package_id' => $validated['package_id'],
            'booking_date' => $validated['booking_date'] ?? now()->toDateString(),
            'status' => $validated['status'] ?? 'pending',
        ]);

        if ($user->isAgent()) {
            return redirect()->route('agent.bookings.show', $booking)
                ->with('success', 'Booking created successfully.');
        }

        return redirect()->route('customer.bookings.show', $booking)
            ->with('success', 'Booking reserved successfully.');
    }

    public function show(Booking $booking)
    {
        $this->authorizeBookingAccess($booking);

        $booking->load(['user', 'agent', 'package', 'payment', 'voucher', 'itinerary']);

        if (Auth::user()->isAgent()) {
            return view('agent.bookings.show', compact('booking'));
        }

        return view('customer.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $user = Auth::user();
        abort_unless($user->isAgent() && $booking->agent_id === $user->id, 403);

        $booking->load(['user', 'package']);

        return view('agent.bookings.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $user = Auth::user();
        abort_unless($user->isAgent() && $booking->agent_id === $user->id, 403);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'package_id' => ['required', 'exists:packages,id'],
            'booking_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
        ]);

        $booking->update($validated);

        return redirect()->route('agent.bookings.show', $booking)
            ->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $user = Auth::user();
        abort_unless($user->isAgent() && $booking->agent_id === $user->id, 403);

        $booking->delete();

        return redirect()->route('agent.bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }

    public function cancel(Booking $booking)
    {
        $this->authorizeBookingAccess($booking);

        $booking->update(['status' => 'cancelled']);

        $route = Auth::user()->isAgent() ? 'agent.bookings.show' : 'customer.bookings.show';

        return redirect()->route($route, $booking)
            ->with('success', 'Booking cancelled successfully.');
    }

    public function confirm(Booking $booking)
    {
        $user = Auth::user();
        abort_unless($user->isAgent() && $booking->agent_id === $user->id, 403);

        $booking->update(['status' => 'confirmed']);

        return redirect()->route('agent.bookings.show', $booking)
            ->with('success', 'Booking confirmed successfully.');
    }

    public function complete(Booking $booking)
    {
        $user = Auth::user();
        abort_unless($user->isAgent() && $booking->agent_id === $user->id, 403);

        $booking->update(['status' => 'completed']);

        return redirect()->route('agent.bookings.show', $booking)
            ->with('success', 'Booking marked as completed.');
    }

    public function history()
    {
        return $this->index();
    }

    protected function authorizeBookingAccess(Booking $booking): void
    {
        $user = Auth::user();

        if ($user->isAgent()) {
            abort_unless($booking->agent_id === $user->id, 403);
            return;
        }

        abort_unless($booking->user_id === $user->id, 403);
    }
}
