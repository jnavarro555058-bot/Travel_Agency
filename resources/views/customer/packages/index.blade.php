<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900">🌍 Browse Packages</h1>
                    <p class="text-gray-600 mt-2">Explore our amazing travel packages and find your next adventure!</p>
                </div>
            </div>

            <!-- Packages Grid -->
            @if($packages->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($packages as $package)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 bg-white border-b border-gray-200">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $package->name }}</h3>
                                <p class="text-sm text-gray-600 mb-2">📍 {{ $package->destination }}</p>
                                <p class="text-gray-700 text-sm mb-4">{{ Str::limit($package->description, 100) }}</p>
                                
                                <div class="flex justify-between items-center mb-4">
                                    <div>
                                        <p class="text-sm text-gray-600">Duration</p>
                                        <p class="text-lg font-bold text-gray-900">{{ $package->duration }} days</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Price</p>
                                        <p class="text-lg font-bold text-blue-600">${{ number_format($package->price, 2) }}</p>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <a href="{{ route('customer.packages.show', $package->id) }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">View Details</a>
                                    <form method="POST" action="{{ route('customer.bookings.store') }}" class="inline w-full">
                                        @csrf
                                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Reserve Now</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $packages->links() }}
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <p class="text-gray-600 text-lg">No packages available at the moment.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
