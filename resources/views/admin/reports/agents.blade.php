<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900">⭐ Agent Performance Report</h1>
                    <p class="text-gray-600 mt-2">View agent statistics and performance metrics</p>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <p class="text-gray-500 text-sm">Total Agents</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2">{{ count($agentStats) }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <p class="text-gray-500 text-sm">Total Assigned Bookings</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ collect($agentStats)->sum('bookings_count') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <p class="text-gray-500 text-sm">Total Revenue from Agents</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">${{ number_format(collect($agentStats)->sum('total_revenue'), 2) }}</p>
                </div>
            </div>

            <!-- Agent Performance Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Agent Performance Details</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Agent Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bookings Assigned</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Revenue</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Revenue per Booking</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($agentStats as $stat)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $stat['agent']->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $stat['agent']->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $stat['bookings_count'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">${{ number_format($stat['total_revenue'], 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${{ number_format($stat['average_revenue'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-600">No agents available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
