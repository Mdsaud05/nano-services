<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $provider = auth()->user();
        $reviews = \App\Models\Review::where('provider_id', $provider->id)
            ->with('customer', 'booking.serviceRequest')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $avgRating = \App\Models\Review::where('provider_id', $provider->id)->avg('rating');
        $ratingCounts = \App\Models\Review::where('provider_id', $provider->id)
            ->selectRaw('rating, count(*) as count')
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->get()
            ->keyBy('rating');

        return view('provider.reviews.index', compact('reviews', 'avgRating', 'ratingCounts'));
    }

    public function respond(\Illuminate\Http\Request $request, $id)
    {
        $provider = auth()->user();
        $review = \App\Models\Review::where('provider_id', $provider->id)->findOrFail($id);

        $request->validate([
            'provider_response' => 'required|string|max:1000',
        ]);

        $review->update([
            'provider_response' => $request->provider_response,
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Your response has been posted.');
    }
}
