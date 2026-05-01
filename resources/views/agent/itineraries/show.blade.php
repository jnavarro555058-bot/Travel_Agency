<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('agent.itineraries.index') }}" class="text-blue-600 hover:text-blue-900 inline-block mb-4">Back to Itineraries</a>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Itinerary #{{ $itinerary->id }}</h1>
                <p class="text-gray-600 mb-6">{{ $itinerary->booking->user->name }} - {{ $itinerary->booking->package->name }}</p>
                <div class="space-y-4">
                    <div>
                        <p class="text-gray-600 text-sm">Schedule</p>
                        <p class="font-semibold text-gray-900">{{ $itinerary->schedule }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Activities</p>
                        <p class="text-gray-700">{{ $itinerary->activities }}</p>
                    </div>
                    @if($itinerary->notes)
                        <div>
                            <p class="text-gray-600 text-sm">Notes</p>
                            <p class="text-gray-700">{{ $itinerary->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
