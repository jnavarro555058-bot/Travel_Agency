<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Create Booking</h1>

                    <form method="POST" action="{{ route('agent.bookings.store') }}" class="space-y-4">
                        @csrf

                        <!-- Customer -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Select Customer *</label>
                            <select name="user_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">-- Select Customer --</option>
                                @foreach(\App\Models\User::where('role', 'customer')->get() as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->email }})</option>
                                @endforeach
                            </select>
                            @error('user_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Package -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Select Package *</label>
                            <select name="package_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">-- Select Package --</option>
                                @foreach(\App\Models\Package::all() as $package)
                                    <option value="{{ $package->id }}">{{ $package->name }} - ${{ number_format($package->price, 2) }}</option>
                                @endforeach
                            </select>
                            @error('package_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Booking Date -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Booking Date *</label>
                            <input type="date" name="booking_date" value="{{ old('booking_date') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('booking_date') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Initial Status *</label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                            </select>
                            @error('status') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between pt-4">
                            <a href="{{ route('agent.bookings.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">Cancel</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">Create Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
