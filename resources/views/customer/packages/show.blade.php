<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <a href="{{ route('customer.packages.index') }}" class="text-blue-600 hover:text-blue-900 mb-4 inline-block">← Back to Packages</a>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $package->name }}</h1>
                    <p class="text-gray-600 mt-2">📍 {{ $package->destination }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Package Details -->
                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Package Details</h2>
                        
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm">Duration</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $package->duration }} days</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm">Price per Person</p>
                                <p class="text-2xl font-bold text-blue-600">${{ number_format($package->price, 2) }}</p>
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mb-3">Description</h3>
                        <p class="text-gray-700 leading-relaxed mb-6">{{ $package->description }}</p>

                        <!-- Package Highlights -->
                        <h3 class="text-lg font-bold text-gray-900 mb-3">What's Included</h3>
                        <ul class="space-y-2 text-gray-700 mb-6">
                            <li>✓ Accommodation for {{ $package->duration }} days</li>
                            <li>✓ Daily breakfast and dinner</li>
                            <li>✓ Guided tours and activities</li>
                            <li>✓ Airport transfers</li>
                            <li>✓ Travel insurance</li>
                        </ul>
                    </div>
                </div>

                <!-- Booking Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Reserve This Package</h2>
                    
                    <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-4">
                        <p class="text-sm text-gray-600">Starting from</p>
                        <p class="text-3xl font-bold text-blue-600">${{ number_format($package->price, 2) }}</p>
                    </div>

                    <form method="POST" action="{{ route('customer.bookings.store') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="package_id" value="{{ $package->id }}">

                        <!-- Preferred Date -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Preferred Travel Date *</label>
                            <input type="date" name="booking_date" value="{{ old('booking_date') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('booking_date') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition">
                            Reserve Now
                        </button>

                        <p class="text-xs text-gray-600 text-center">
                            You will need to confirm the booking with an agent
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
