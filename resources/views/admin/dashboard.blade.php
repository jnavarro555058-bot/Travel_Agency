<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
                    <p class="text-gray-600 mt-2">Welcome, {{ auth()->user()->name }}. Manage your travel agency system.</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Total Packages</p>
                        <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Package::count() }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Total Agents</p>
                        <p class="text-3xl font-bold text-green-600">{{ \App\Models\User::where('role', 'agent')->count() }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Total Bookings</p>
                        <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Booking::count() }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <div class="text-center">
                        <p class="text-gray-500 text-sm">Total Customers</p>
                        <p class="text-3xl font-bold text-orange-600">{{ \App\Models\User::where('role', 'customer')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Main Menu -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Packages Management -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">📦 Manage Packages</h2>
                        <p class="text-gray-600 mb-4">Create, edit, and delete travel packages</p>
                        <div class="space-y-2">
                            <a href="{{ route('admin.packages.index') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">View Packages</a>
                            <a href="{{ route('admin.packages.create') }}" class="block w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded text-center">+ Create Package</a>
                        </div>
                    </div>
                </div>

                <!-- Agents Management -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">👥 Manage Agents</h2>
                        <p class="text-gray-600 mb-4">Create, edit, and delete travel agents</p>
                        <div class="space-y-2">
                            <a href="{{ route('admin.agents.index') }}" class="block w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-center">View Agents</a>
                            <a href="{{ route('admin.agents.create') }}" class="block w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-center">+ Create Agent</a>
                        </div>
                    </div>
                </div>

                <!-- Users Management -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">🧑‍💼 Manage Users</h2>
                        <p class="text-gray-600 mb-4">Manage all system users and roles</p>
                        <div class="space-y-2">
                            <a href="{{ route('admin.users.index') }}" class="block w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-center">View Users</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reports Section -->
            <div class="mt-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">📊 Reports</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Sales Reports -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">💰 Sales Reports</h3>
                            <p class="text-gray-600 text-sm mb-4">View revenue, payment status, and sales trends</p>
                            <a href="{{ route('admin.reports.sales') }}" class="inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-center">View Sales Report</a>
                        </div>
                    </div>

                    <!-- Booking Reports -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">📅 Booking Reports</h3>
                            <p class="text-gray-600 text-sm mb-4">View booking statistics and trends</p>
                            <a href="{{ route('admin.reports.bookings') }}" class="inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-center">View Booking Report</a>
                        </div>
                    </div>

                    <!-- Agent Performance -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">⭐ Agent Performance</h3>
                            <p class="text-gray-600 text-sm mb-4">View agent statistics and performance</p>
                            <a href="{{ route('admin.reports.agents') }}" class="inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-center">View Agent Report</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>