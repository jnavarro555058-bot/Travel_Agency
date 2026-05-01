<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit User: {{ $user->name }}</h1>

                    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Full Name *</label>
                            <input type="text" name="name" placeholder="e.g., Jane Smith" value="{{ $user->name }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Email Address *</label>
                            <input type="email" name="email" placeholder="e.g., jane@example.com" value="{{ $user->email }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Role -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">User Role *</label>
                            <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                                <option value="customer" @selected($user->role === 'customer')>Customer</option>
                                <option value="agent" @selected($user->role === 'agent')>Travel Agent</option>
                                <option value="admin" @selected($user->role === 'admin')>Administrator</option>
                            </select>
                            @error('role') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Account Info -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600 text-sm"><strong>Account Created:</strong> {{ $user->created_at->format('M d, Y \a\t H:i A') }}</p>
                            <p class="text-gray-600 text-sm"><strong>Last Updated:</strong> {{ $user->updated_at->format('M d, Y \a\t H:i A') }}</p>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between pt-4">
                            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">Cancel</a>
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded">Update User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
