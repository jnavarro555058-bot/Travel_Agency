<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900">Agent Dashboard</h1>
                    <p class="text-gray-600 mt-2">Welcome, {{ auth()->user()->name }}. Manage bookings and customer transactions.</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">My Assigned Bookings</p>
                        <p class="text-3xl font-bold text-blue-600">{{ auth()->user()->assignedBookings()->count() }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Confirmed</p>
                        <p class="text-3xl font-bold text-green-600">{{ auth()->user()->assignedBookings()->where('status', 'confirmed')->count() }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Pending</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ auth()->user()->assignedBookings()->where('status', 'pending')->count() }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Vouchers Issued</p>
                        <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Voucher::count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Main Menu -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Bookings Management -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">📋 Manage Bookings</h2>
                        <p class="text-gray-600 mb-4">View, create, confirm, or cancel bookings</p>
                        <div class="space-y-2">
                            <a href="{{ route('agent.bookings.index') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">View All Bookings</a>
                            <a href="{{ route('agent.bookings.create') }}" class="block w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded text-center">+ Create Booking</a>
                        </div>
                    </div>
                </div>

                <!-- Itineraries Management -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">🗺️ Create Itinerary</h2>
                        <p class="text-gray-600 mb-4">Create itineraries for confirmed bookings</p>
                        <div class="space-y-2">
                            <a href="{{ route('agent.itineraries.index') }}" class="block w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-center">View Itineraries</a>
                            <a href="{{ route('agent.itineraries.create') }}" class="block w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-center">+ New Itinerary</a>
                        </div>
                    </div>
                </div>

                <!-- Payments Processing -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">💳 Process Payments</h2>
                        <p class="text-gray-600 mb-4">Record and manage customer payments</p>
                        <div class="space-y-2">
                            <a href="{{ route('agent.payments.index') }}" class="block w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-center">View Payments</a>
                            <a href="{{ route('agent.payments.create') }}" class="block w-full bg-purple-500 hover:bg-purple-600 text-white font-bold py-2 px-4 rounded text-center">+ Record Payment</a>
                        </div>
                    </div>
                </div>

                <!-- Vouchers Issuance -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">🎟️ Issue Voucher</h2>
                        <p class="text-gray-600 mb-4">Issue vouchers to customers after payment</p>
                        <div class="space-y-2">
                            <a href="{{ route('agent.vouchers.index') }}" class="block w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded text-center">View Vouchers</a>
                            <a href="{{ route('agent.vouchers.create') }}" class="block w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded text-center">+ Issue Voucher</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>