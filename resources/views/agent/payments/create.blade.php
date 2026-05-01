<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Record Payment</h1>

                    <form method="POST" action="{{ route('agent.payments.store') }}" class="space-y-4">
                        @csrf

                        <!-- Booking -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Select Booking *</label>
                            <select name="booking_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                                <option value="">-- Select Booking --</option>
                                @foreach(\App\Models\Booking::where('agent_id', auth()->id())->with('user', 'package')->get() as $booking)
                                    <option value="{{ $booking->id }}">
                                        Booking #{{ $booking->id }} - {{ $booking->user->name }} ({{ $booking->package->name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('booking_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Amount -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Amount ($) *</label>
                            <input type="number" name="amount" placeholder="e.g., 1500.00" step="0.01" value="{{ old('amount') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                            @error('amount') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Payment Method *</label>
                            <select name="payment_method" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                                <option value="">-- Select Method --</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="cash">Cash</option>
                                <option value="check">Check</option>
                            </select>
                            @error('payment_method') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Payment Status -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Status *</label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                            </select>
                            @error('status') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between pt-4">
                            <a href="{{ route('agent.payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">Cancel</a>
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded">Record Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
