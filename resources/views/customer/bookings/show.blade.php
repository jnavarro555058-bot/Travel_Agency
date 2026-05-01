<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <a href="{{ route('customer.bookings.index') }}" class="text-blue-600 hover:text-blue-900 mb-4 inline-block">Back to My Bookings</a>
                    <h1 class="text-3xl font-bold text-gray-900">Booking #{{ $booking->id }}</h1>
                    <p class="text-gray-600 mt-2">{{ $booking->package->name }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Booking Status</h2>
                        <div class="text-center py-6">
                            <span class="px-6 py-3 rounded-full text-lg font-bold
                                @if($booking->status === 'confirmed') bg-green-100 text-green-800
                                @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($booking->status === 'completed') bg-blue-100 text-blue-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Package Information</h2>
                        <div class="space-y-3">
                            <div>
                                <p class="text-gray-600 text-sm">Package Name</p>
                                <p class="text-gray-900 font-semibold">{{ $booking->package->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Destination</p>
                                <p class="text-gray-900 font-semibold">{{ $booking->package->destination }}</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-600 text-sm">Duration</p>
                                    <p class="text-gray-900 font-semibold">{{ $booking->package->duration }} days</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Price</p>
                                    <p class="text-blue-600 font-bold">${{ number_format($booking->package->price, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Booking Details</h2>
                        <div class="space-y-3">
                            <div>
                                <p class="text-gray-600 text-sm">Travel Date</p>
                                <p class="text-gray-900 font-semibold">{{ $booking->booking_date->format('l, F j, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Booked On</p>
                                <p class="text-gray-900 font-semibold">{{ $booking->created_at->format('F j, Y \\a\\t g:i A') }}</p>
                            </div>
                            @if($booking->agent)
                                <div>
                                    <p class="text-gray-600 text-sm">Assigned Agent</p>
                                    <p class="text-gray-900 font-semibold">{{ $booking->agent->name }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($booking->itinerary)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Your Itinerary</h2>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-gray-600 text-sm">Schedule</p>
                                    <p class="text-gray-900 font-semibold">{{ $booking->itinerary->schedule }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Activities</p>
                                    <p class="text-gray-700">{{ $booking->itinerary->activities }}</p>
                                </div>
                                @if($booking->itinerary->notes)
                                    <div>
                                        <p class="text-gray-600 text-sm">Notes</p>
                                        <p class="text-gray-700">{{ $booking->itinerary->notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    @if($booking->payment)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Status</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-gray-600 text-sm">Amount</p>
                                    <p class="text-2xl font-bold text-gray-900">${{ number_format($booking->payment->amount, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Status</p>
                                    <p>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold
                                            @if($booking->payment->status === 'paid') bg-green-100 text-green-800
                                            @elseif($booking->payment->status === 'pending') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ ucfirst($booking->payment->status) }}
                                        </span>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Method</p>
                                    <p class="text-gray-900 font-semibold">{{ ucfirst(str_replace('_', ' ', $booking->payment->payment_method)) }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($booking->voucher)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Your Voucher</h3>
                            <p class="text-gray-600 text-sm mb-2">Voucher Code</p>
                            <p class="text-2xl font-bold text-green-600 mb-4">{{ $booking->voucher->voucher_code }}</p>
                            <p class="text-xs text-gray-600">Keep this code for check-in</p>
                        </div>
                    @endif

                    @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <form action="{{ route('customer.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Cancel Booking
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
