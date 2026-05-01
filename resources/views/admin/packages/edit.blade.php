<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Package</h1>

                    <form method="POST" action="{{ route('admin.packages.update', $package->id) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Package Name -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Package Name *</label>
                            <input type="text" name="name" placeholder="e.g., Summer Paris Tour" value="{{ $package->name }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Destination -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Destination *</label>
                            <input type="text" name="destination" placeholder="e.g., Paris, France" value="{{ $package->destination }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('destination') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Duration -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Duration (Days) *</label>
                            <input type="number" name="duration" placeholder="e.g., 7" value="{{ $package->duration }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('duration') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Price -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Price ($) *</label>
                            <input type="number" name="price" placeholder="e.g., 1500.00" step="0.01" value="{{ $package->price }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('price') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Description *</label>
                            <textarea name="description" placeholder="Write a description of the package..." rows="5"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ $package->description }}</textarea>
                            @error('description') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between pt-4">
                            <a href="{{ route('admin.packages.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">Cancel</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">Update Package</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>