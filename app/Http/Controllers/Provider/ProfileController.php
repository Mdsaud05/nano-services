<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $provider = auth()->user()->load('bankDetail');
        return view('provider.profile.index', compact('provider'));
    }

    public function edit()
    {
        $provider = auth()->user()->load('bankDetail');
        return view('provider.profile.edit', compact('provider'));
    }

    public function update(Request $request)
    {
        $provider = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'profile_photo' => 'nullable|image|max:2048',
            'company_name' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'experience_years' => 'nullable|integer|min:0',
            'qualification' => 'nullable|string|max:255',
            'hourly_rate' => 'nullable|numeric|min:0',
            'service_areas' => 'nullable|string',
            'certifications' => 'nullable|string',
            'fb_link' => 'nullable|url',
            'ig_link' => 'nullable|url',
            'li_link' => 'nullable|url',
            'tw_link' => 'nullable|url',
            
            // Bank details validation
            'account_holder_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'ifsc_code' => 'nullable|string|max:20',
            'upi_id' => 'nullable|string|max:255',
            'pan_number' => 'nullable|string|max:20',
        ]);

        // Process profile photo if uploaded
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if needed
            if ($provider->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($provider->profile_photo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($provider->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Format service_areas & certifications as arrays if they are provided natively as array or keep as json
        // Actually, the User model casts them to array, so it expects JSON or array in DB. Let's cast them.
        if (isset($validated['service_areas']) && is_string($validated['service_areas'])) {
            $validated['service_areas'] = array_map('trim', explode(',', $validated['service_areas']));
        }
        
        if (isset($validated['certifications']) && is_string($validated['certifications'])) {
            $validated['certifications'] = array_map('trim', explode(',', $validated['certifications']));
        }

        // Update user (provider) profile fields
        $provider->update($validated);

        // Update or create bank details
        $provider->bankDetail()->updateOrCreate(
            ['user_id' => $provider->id],
            [
                'account_holder_name' => $request->account_holder_name,
                'account_number'      => $request->account_number,
                'ifsc_code'           => $request->ifsc_code,
                'upi_id'              => $request->upi_id,
                'pan_number'          => $request->pan_number,
            ]
        );

        return redirect()->route('provider.profile.index')->with('success', 'Profile updated successfully.');
    }
}
