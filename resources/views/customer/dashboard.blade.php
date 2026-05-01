<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900">Customer Dashboard</h1>
                    <p class="text-gray-600 mt-2">Welcome, {{ auth()->user()->name }}. Browse and book your next adventure!</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">My Bookings</p>
                        <p class="text-3xl font-bold text-blue-600">{{ auth()->user()->bookings()->count() }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Confirmed</p>
                        <p class="text-3xl font-bold text-green-600">{{ auth()->user()->bookings()->where('status', 'confirmed')->count() }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Available Packages</p>
                        <p class="text-3xl font-bold text-orange-600">{{ \App\Models\Package::count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Main Menu -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Browse Packages -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">🌍 Browse Packages</h2>
                        <p class="text-gray-600 mb-4">Explore amazing travel packages from around the world</p>
                        <a href="{{ route('customer.packages.index') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">Browse All Packages</a>
                    </div>
                </div>

                <!-- My Bookings -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">📅 My Bookings</h2>
                        <p class="text-gray-600 mb-4">View, manage, and cancel your travel reservations</p>
                        <a href="{{ route('customer.bookings.index') }}" class="block w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-center">View My Bookings</a>
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg md:col-span-2">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">📋 Recent Bookings</h2>
                        @if(auth()->user()->bookings()->count() > 0)
                            <div class="space-y-3">
                                @foreach(auth()->user()->bookings()->latest()->take(3)->get() as $booking)
                                    <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $booking->package->name }}</p>
                                            <p class="text-sm text-gray-600">Booking #{{ $booking->id }} • {{ $booking->booking_date->format('M d, Y') }}</p>
                                        </div>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold
                                            @if($booking->status === 'confirmed') bg-green-100 text-green-800
                                            @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($booking->status === 'completed') bg-blue-100 text-blue-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600">You haven't made any bookings yet. <a href="{{ route('customer.packages.index') }}" class="text-blue-600 font-semibold">Start browsing packages</a></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>