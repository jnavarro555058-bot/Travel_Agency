<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Create Itinerary</h1>

                    <form method="POST" action="{{ route('agent.itineraries.store') }}" class="space-y-4">
                        @csrf

                        <!-- Booking -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Select Booking *</label>
                            <select name="booking_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                <option value="">-- Select Booking --</option>
                                @foreach(\App\Models\Booking::where('agent_id', auth()->id())->where('status', 'confirmed')->with('user', 'package')->get() as $booking)
                                    <option value="{{ $booking->id }}">
                                        Booking #{{ $booking->id }} - {{ $booking->user->name }} ({{ $booking->package->name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('booking_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Schedule -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Schedule *</label>
                            <input type="text" name="schedule" placeholder="e.g., Day 1 arrival, Day 2 city tour" value="{{ old('schedule') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                            @error('schedule') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Activities -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Activities *</label>
                            <textarea name="activities" placeholder="Describe the planned activities, accommodations, and meals..." rows="6"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>{{ old('activities') }}</textarea>
                            @error('activities') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                            <textarea name="notes" placeholder="Optional notes for the traveler" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('notes') }}</textarea>
                            @error('notes') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between pt-4">
                            <a href="{{ route('agent.itineraries.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">Cancel</a>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">Create Itinerary</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
