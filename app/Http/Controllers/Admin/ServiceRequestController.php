<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    /**
     * List all service requests with filters.
     */
    public function index(Request $request)
    {
        $query = ServiceRequest::with(['customer', 'category', 'assignedProvider']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search by title, customer name, or location
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereNested(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $serviceRequests = $query->latest()->paginate(15)->withQueryString();
        $categories      = ServiceCategory::where('is_active', true)->orderBy('name')->get();
        $statuses        = ServiceRequest::STATUSES;

        return view('admin.services.index', compact('serviceRequests', 'categories', 'statuses'));
    }

    /**
     * View service request details.
     */
    public function show($id)
    {
        $serviceRequest = ServiceRequest::with(['customer', 'category', 'assignedProvider'])
            ->findOrFail($id);

        $providers = User::where('role', 'provider')->orderBy('name')->get();

        return view('admin.services.show', compact('serviceRequest', 'providers'));
    }

    /**
     * Change the status of a service request.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', ServiceRequest::STATUSES),
        ]);

        $serviceRequest         = ServiceRequest::findOrFail($id);
        $serviceRequest->status = $request->status;
        $serviceRequest->save();

        return redirect()->back()->with('success', 'Service request status updated successfully.');
    }

    /**
     * Assign a provider to a service request.
     */
    public function assignProvider(Request $request, $id)
    {
        $request->validate([
            'assigned_provider_id' => 'required|exists:users,id',
        ]);

        $serviceRequest = ServiceRequest::findOrFail($id);
        $serviceRequest->assigned_provider_id = $request->assigned_provider_id;

        // Automatically move to "assigned" status if currently open
        if ($serviceRequest->status === ServiceRequest::STATUS_OPEN) {
            $serviceRequest->status = ServiceRequest::STATUS_ASSIGNED;
        }

        $serviceRequest->save();

        return redirect()->back()->with('success', 'Provider assigned successfully.');
    }

    /**
     * Delete a service request.
     */
    public function destroy($id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);
        $serviceRequest->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service request deleted successfully.');
    }
}
