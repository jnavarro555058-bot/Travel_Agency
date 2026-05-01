<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('agent.payments.index') }}" class="text-blue-600 hover:text-blue-900 inline-block mb-4">Back to Payments</a>
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Payment #{{ $payment->id }}</h1>
                <div class="space-y-3 text-sm">
                    <p><span class="text-gray-600">Booking:</span> <span class="font-semibold text-gray-900">#{{ $payment->booking_id }}</span></p>
                    <p><span class="text-gray-600">Customer:</span> <span class="font-semibold text-gray-900">{{ $payment->booking->user->name }}</span></p>
                    <p><span class="text-gray-600">Package:</span> <span class="font-semibold text-gray-900">{{ $payment->booking->package->name }}</span></p>
                    <p><span class="text-gray-600">Amount:</span> <span class="font-semibold text-gray-900">${{ number_format($payment->amount, 2) }}</span></p>
                    <p><span class="text-gray-600">Method:</span> <span class="font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span></p>
                    <p><span class="text-gray-600">Status:</span> <span class="font-semibold text-gray-900">{{ ucfirst($payment->status) }}</span></p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
