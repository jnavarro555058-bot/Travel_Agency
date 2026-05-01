<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Booking</h1>

                    <form method="POST" action="{{ route('agent.bookings.update', $booking) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Customer *</label>
                            <select name="user_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                                @foreach(\App\Models\User::where('role', 'customer')->get() as $customer)
                                    <option value="{{ $customer->id }}" @selected(old('user_id', $booking->user_id) == $customer->id)>{{ $customer->name }} ({{ $customer->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Package *</label>
                            <select name="package_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                                @foreach(\App\Models\Package::all() as $package)
                                    <option value="{{ $package->id }}" @selected(old('package_id', $booking->package_id) == $package->id)>{{ $package->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Travel Date *</label>
                            <input type="date" name="booking_date" value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Status *</label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                                @foreach(['pending', 'confirmed', 'cancelled', 'completed'] as $status)
                                    <option value="{{ $status }}" @selected(old('status', $booking->status) === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex justify-between pt-4">
                            <a href="{{ route('agent.bookings.show', $booking) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">Cancel</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
