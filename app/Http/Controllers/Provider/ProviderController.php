<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function dashboard()
    {
        $provider = auth()->user();

        // Total Earnings
        $totalEarnings = \App\Models\Booking::where('provider_id', $provider->id)
            ->where('status', \App\Models\Booking::STATUS_COMPLETED)
            ->sum('total_amount');

        // Completed Jobs
        $completedJobsCount = \App\Models\Booking::where('provider_id', $provider->id)
            ->where('status', \App\Models\Booking::STATUS_COMPLETED)
            ->count();

        // Active Bookings (confirmed or in_progress)
        $activeBookingsCount = \App\Models\Booking::where('provider_id', $provider->id)
            ->whereIn('status', [\App\Models\Booking::STATUS_CONFIRMED, \App\Models\Booking::STATUS_IN_PROGRESS])
            ->count();

        // Pending Requests (all open requests)
        $pendingRequestsCount = \App\Models\ServiceRequest::where('status', \App\Models\ServiceRequest::STATUS_OPEN)
            ->count();

        // Recent Activities (latest bookings for this provider)
        $recentActivities = \App\Models\Booking::where('provider_id', $provider->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('provider.dashboard', compact(
            'totalEarnings',
            'completedJobsCount',
            'activeBookingsCount',
            'pendingRequestsCount',
            'recentActivities'
        ));
    }
}
