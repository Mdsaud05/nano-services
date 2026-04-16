<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    /**
     * List all providers with filters.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'provider');

        // Verification filter
        if ($request->filled('verified')) {
            $query->where('is_verified', $request->verified === 'verified');
        }

        // Availability filter
        if ($request->filled('availability')) {
            $query->where('is_available', $request->availability === 'available');
        }

        // Search by name, email, or company name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereRaw('(name like ? or email like ? or company_name like ?)', [
                "%{$search}%", "%{$search}%", "%{$search}%",
            ]);
        }

        $providers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.providers.index', compact('providers'));
    }

    /**
     * List unverified/pending providers only.
     */
    public function pending()
    {
        $pendingProviders = User::where('role', 'provider')
            ->where('is_verified', false)
            ->latest()
            ->get();

        return view('admin.providers.pending', compact('pendingProviders'));
    }

    /**
     * View provider details.
     */
    public function show($id)
    {
        $provider = User::where('role', 'provider')->findOrFail($id);

        $recentJobs = $provider->providedServices()
            ->with('customer', 'category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.providers.show', compact('provider', 'recentJobs'));
    }

    /**
     * Approve / verify a provider.
     */
    public function approve($id)
    {
        $provider = User::where('role', 'provider')->findOrFail($id);
        $provider->is_verified = true;
        $provider->admin_notes = null; // Clear previous rejection reasons
        $provider->save();

        return redirect()->back()->with('success', "Provider \"{$provider->name}\" has been approved successfully.");
    }

    /**
     * Reject a provider with an optional reason.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $provider = User::where('role', 'provider')->findOrFail($id);
        $provider->is_verified = false;
        $provider->admin_notes = $request->reason;
        $provider->save();

        $reason = $request->filled('reason') ? " Reason: {$request->reason}" : '';

        return redirect()->back()->with('error', "Provider \"{$provider->name}\" has been rejected.{$reason}");
    }

    /**
     * Toggle provider availability (available / busy).
     */
    public function toggleAvailability($id)
    {
        $provider = User::where('role', 'provider')->findOrFail($id);
        $provider->is_available = !$provider->is_available;
        $provider->save();

        $status = $provider->is_available ? 'Available' : 'Unavailable';

        return redirect()->back()->with('success', "\"{$provider->name}\" is now marked as {$status}.");
    }
}
