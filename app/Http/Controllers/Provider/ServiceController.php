<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $provider = auth()->user();

        $query = \App\Models\ServiceRequest::where('status', \App\Models\ServiceRequest::STATUS_OPEN)
            ->with('customer', 'category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(10);
        $categories = \App\Models\ServiceCategory::where('is_active', true)->get();

        // Get IDs of requests the provider has already proposed on
        $proposedIds = \App\Models\Proposal::where('provider_id', $provider->id)->pluck('service_request_id')->toArray();

        return view('provider.services.index', compact('requests', 'categories', 'proposedIds'));
    }

    public function submitProposal(\Illuminate\Http\Request $request, $id)
    {
        $provider = auth()->user();
        $serviceRequest = \App\Models\ServiceRequest::where('status', \App\Models\ServiceRequest::STATUS_OPEN)->findOrFail($id);

        $request->validate([
            'proposed_price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'message'        => 'required|string|max:2000',
            'notes'          => 'nullable|string|max:1000',
        ]);

        // Check for duplicate proposal
        $exists = \App\Models\Proposal::where('service_request_id', $id)->where('provider_id', $provider->id)->exists();
        if ($exists) {
            return back()->with('error', 'You have already submitted a proposal for this request.');
        }

        \App\Models\Proposal::create([
            'service_request_id' => $id,
            'provider_id' => $provider->id,
            'proposed_price' => $request->proposed_price,
            'estimated_days' => $request->estimated_days,
            'message' => $request->message,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your proposal has been submitted successfully.');
    }
}
