<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display sales report.
     */
    public function sales()
    {
        // Total revenue, payments by status, monthly sales
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        
        $paymentsByStatus = Payment::select('status')
            ->selectRaw('count(*) as count')
            ->selectRaw('sum(amount) as total')
            ->groupBy('status')
            ->get();

        $monthlySales = Payment::where('status', 'paid')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-01') as month")
            ->selectRaw('sum(amount) as total')
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-01')"))
            ->orderBy('month')
            ->get();

        return view('admin.reports.sales', compact('totalRevenue', 'paymentsByStatus', 'monthlySales'));
    }

    /**
     * Display booking report.
     */
    public function bookings()
    {
        // Total bookings, bookings by status, booking trends
        $totalBookings = Booking::count();
        
        $bookingsByStatus = Booking::select('status')
            ->selectRaw('count(*) as count')
            ->groupBy('status')
            ->get();

        $monthlyBookings = Booking::selectRaw("DATE_FORMAT(created_at, '%Y-%m-01') as month")
            ->selectRaw('count(*) as count')
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-01')"))
            ->orderBy('month')
            ->get();

        return view('admin.reports.bookings', compact('totalBookings', 'bookingsByStatus', 'monthlyBookings'));
    }

    /**
     * Display agent performance report.
     */
    public function agentPerformance()
    {
        // Bookings per agent, revenue per agent, average rating
        $agentStats = User::where('role', 'agent')
            ->withCount('assignedBookings')
            ->with([
                'assignedBookings' => function ($query) {
                    $query->with('payments');
                }
            ])
            ->get()
            ->map(function ($agent) {
                $totalRevenue = $agent->assignedBookings->flatMap->payments->sum('amount');
                return [
                    'agent' => $agent,
                    'bookings_count' => $agent->assigned_bookings_count,
                    'total_revenue' => $totalRevenue,
                    'average_revenue' => $agent->assigned_bookings_count > 0 ? $totalRevenue / $agent->assigned_bookings_count : 0,
                ];
            });

        return view('admin.reports.agents', compact('agentStats'));
    }
}
