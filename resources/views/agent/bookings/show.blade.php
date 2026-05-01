<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200 flex justify-between items-start gap-4">
                    <div>
                        <a href="{{ route('agent.bookings.index') }}" class="text-blue-600 hover:text-blue-900 inline-block mb-3">Back to Bookings</a>
                        <h1 class="text-3xl font-bold text-gray-900">Booking #{{ $booking->id }}</h1>
                        <p class="text-gray-600 mt-2">{{ $booking->user->name }} - {{ $booking->package->name }}</p>
                    </div>
                    <a href="{{ route('agent.bookings.edit', $booking) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Booking Details</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600">Customer</p>
                                <p class="font-semibold text-gray-900">{{ $booking->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Package</p>
                                <p class="font-semibold text-gray-900">{{ $booking->package->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Destination</p>
                                <p class="font-semibold text-gray-900">{{ $booking->package->destination }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Travel Date</p>
                                <p class="font-semibold text-gray-900">{{ $booking->booking_date->format('F j, Y') }}</p>
                            </div>
                        </div>
                    </div>

                    @if($booking->payment)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Payment</h2>
                            <p class="text-gray-700">Amount: ${{ number_format($booking->payment->amount, 2) }}</p>
                            <p class="text-gray-700">Method: {{ ucfirst(str_replace('_', ' ', $booking->payment->payment_method)) }}</p>
                            <p class="text-gray-700">Status: {{ ucfirst($booking->payment->status) }}</p>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Status</h2>
                        <p class="font-semibold text-gray-900 mb-4">{{ ucfirst($booking->status) }}</p>
                        <div class="space-y-2">
                            @if($booking->status !== 'confirmed')
                                <form method="POST" action="{{ route('agent.bookings.confirm', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Confirm</button>
                                </form>
                            @endif
                            @if($booking->status !== 'completed')
                                <form method="POST" action="{{ route('agent.bookings.complete', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Mark Completed</button>
                                </form>
                            @endif
                            @if($booking->status !== 'cancelled')
                                <form method="POST" action="{{ route('agent.bookings.cancel', $booking) }}" onsubmit="return confirm('Cancel this booking?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Cancel Booking</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
