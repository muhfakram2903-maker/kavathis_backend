<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $totalUsers = User::where('role', 'customer')->count();
        $totalHotels = Hotel::count();
        $totalBookings = Booking::count();
        $totalRevenue = Booking::whereIn('status', ['Paid', 'Confirmed', 'Checked In', 'Checked Out'])->sum('final_price');

        $recentBookings = Booking::with(['user', 'hotel'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $revenueThisMonth = Booking::whereIn('status', ['Paid', 'Confirmed', 'Checked In', 'Checked Out'])
            ->where('created_at', '>=', $thisMonth)
            ->sum('final_price');

        $bookingsToday = Booking::where('created_at', '>=', $today)->count();

        return $this->successResponse([
            'metrics' => [
                'total_users' => $totalUsers,
                'total_hotels' => $totalHotels,
                'total_bookings' => $totalBookings,
                'total_revenue' => $totalRevenue,
                'revenue_this_month' => $revenueThisMonth,
                'bookings_today' => $bookingsToday,
            ],
            'recent_bookings' => $recentBookings
        ], 'Dashboard statistics retrieved');
    }
}
