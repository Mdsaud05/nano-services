<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EarningsController extends Controller
{
    public function index()
    {
        $provider = auth()->user();

        $baseQuery = \App\Models\Booking::where('provider_id', $provider->id)
            ->where('status', \App\Models\Booking::STATUS_COMPLETED);

        $totalEarnings  = $baseQuery->sum('total_amount');
        $thisMonthTotal = (clone $baseQuery)->whereMonth('booking_date', now()->month)->whereYear('booking_date', now()->year)->sum('total_amount');
        $thisWeekTotal  = (clone $baseQuery)->whereBetween('booking_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_amount');
        $todayTotal     = (clone $baseQuery)->whereDate('booking_date', today())->sum('total_amount');
        $totalJobs      = $baseQuery->count();
        $averagePerJob  = $totalJobs > 0 ? $totalEarnings / $totalJobs : 0;

        $pendingAmount = \App\Models\Booking::where('provider_id', $provider->id)
            ->where('status', \App\Models\Booking::STATUS_COMPLETED)
            ->where('payment_status', 'pending')
            ->sum('total_amount');

        $recentEarnings = \App\Models\Booking::where('provider_id', $provider->id)
            ->where('status', \App\Models\Booking::STATUS_COMPLETED)
            ->with('customer', 'serviceRequest')
            ->orderBy('booking_date', 'desc')
            ->take(5)
            ->get();

        $payoutHistory = \App\Models\PayoutRequest::where('user_id', $provider->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('provider.earnings.index', compact(
            'totalEarnings', 'thisMonthTotal', 'thisWeekTotal', 'todayTotal',
            'averagePerJob', 'pendingAmount', 'recentEarnings', 'payoutHistory'
        ));
    }

    public function history()
    {
        $provider = auth()->user();
        $earnings = \App\Models\Booking::where('provider_id', $provider->id)
            ->where('status', \App\Models\Booking::STATUS_COMPLETED)
            ->with('customer', 'serviceRequest')
            ->orderBy('booking_date', 'desc')
            ->paginate(15);

        return view('provider.earnings.history', compact('earnings'));
    }

    public function requestPayout(Request $request)
    {
        $provider = auth()->user();

        $request->validate([
            'amount' => 'required|numeric|min:500',
            'payout_method' => 'required|in:Bank,UPI',
        ]);

        // Check balance – simple: total earned minus already paid out
        $totalEarned = \App\Models\Booking::where('provider_id', $provider->id)
            ->where('status', \App\Models\Booking::STATUS_COMPLETED)
            ->sum('total_amount');
        $alreadyPaidOut = \App\Models\PayoutRequest::where('user_id', $provider->id)
            ->whereIn('status', ['processed'])
            ->sum('amount');
        $pendingPayout = \App\Models\PayoutRequest::where('user_id', $provider->id)
            ->where('status', 'pending')
            ->sum('amount');

        $available = $totalEarned - $alreadyPaidOut - $pendingPayout;

        if ($request->amount > $available) {
            return back()->with('error', 'Requested amount exceeds your available balance of ' . \App\Helpers\CurrencyHelper::formatINR($available));
        }

        \App\Models\PayoutRequest::create([
            'user_id' => $provider->id,
            'amount' => $request->amount,
            'payout_method' => $request->payout_method,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Payout request submitted successfully. You will be notified once processed.');
    }
}
