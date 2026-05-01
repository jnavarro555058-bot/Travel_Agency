<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::with(['booking.user', 'booking.package'])
            ->whereHas('booking', fn ($query) => $query->where('agent_id', Auth::id()))
            ->latest()
            ->get();

        return view('agent.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('agent.vouchers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'voucher_code' => ['required', 'string', 'max:255', 'unique:vouchers,voucher_code'],
        ]);

        $booking = Booking::with('payments')->findOrFail($validated['booking_id']);
        abort_unless($booking->agent_id === Auth::id(), 403);
        abort_unless($booking->payments()->where('status', 'paid')->exists(), 422);

        $voucher = Voucher::create([
            'booking_id' => $validated['booking_id'],
            'voucher_code' => $validated['voucher_code'],
            'issued_date' => now(),
        ]);

        return redirect()->route('agent.vouchers.show', $voucher)
            ->with('success', 'Voucher issued successfully.');
    }

    public function show(Voucher $voucher)
    {
        $voucher->load(['booking.user', 'booking.package']);
        abort_unless($voucher->booking && $voucher->booking->agent_id === Auth::id(), 403);

        return view('agent.vouchers.show', compact('voucher'));
    }
}
