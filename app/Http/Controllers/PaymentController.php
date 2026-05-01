<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['booking.user', 'booking.package'])
            ->whereHas('booking', fn ($query) => $query->where('agent_id', Auth::id()))
            ->latest()
            ->get();

        return view('agent.payments.index', compact('payments'));
    }

    public function create()
    {
        return view('agent.payments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:credit_card,bank_transfer,cash,check'],
            'status' => ['required', 'in:pending,paid,unpaid'],
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);
        abort_unless($booking->agent_id === Auth::id(), 403);

        $payment = Payment::create($validated);

        return redirect()->route('agent.payments.show', $payment)
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['booking.user', 'booking.package']);
        abort_unless($payment->booking && $payment->booking->agent_id === Auth::id(), 403);

        return view('agent.payments.show', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        abort_unless($payment->booking && $payment->booking->agent_id === Auth::id(), 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:credit_card,bank_transfer,cash,check'],
            'status' => ['required', 'in:pending,paid,unpaid'],
        ]);

        $payment->update($validated);

        return redirect()->route('agent.payments.show', $payment)
            ->with('success', 'Payment updated successfully.');
    }
}
