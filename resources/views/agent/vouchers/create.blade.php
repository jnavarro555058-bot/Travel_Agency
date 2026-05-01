<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Issue Voucher</h1>

                    <form method="POST" action="{{ route('agent.vouchers.store') }}" class="space-y-4">
                        @csrf

                        <!-- Booking -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Select Booking (with Paid Payment) *</label>
                            <select name="booking_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                                <option value="">-- Select Booking --</option>
                                @foreach(\App\Models\Booking::where('agent_id', auth()->id())->where('status', 'confirmed')->with('payments')->get() as $booking)
                                    @if($booking->payments()->where('status', 'paid')->exists())
                                        <option value="{{ $booking->id }}">
                                            Booking #{{ $booking->id }} - {{ $booking->user->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('booking_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Voucher Code -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Voucher Code *</label>
                            <input type="text" name="voucher_code" placeholder="e.g., VOUCHER-2026-001" value="{{ old('voucher_code') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                            @error('voucher_code') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between pt-4">
                            <a href="{{ route('agent.vouchers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">Cancel</a>
                            <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-6 rounded">Issue Voucher</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
