<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validationRules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'role' => ['required', 'in:customer,provider'],
        ];

        if ($request->role === 'provider') {
            $validationRules = array_merge($validationRules, [
                'professional_title' => ['nullable', 'string', 'max:255'],
                'bio' => ['nullable', 'string', 'max:1000'],
                'experience_years' => ['nullable', 'integer', 'min:0', 'max:50'],
                'qualification' => ['nullable', 'string', 'max:255'],
                'working_hours_start' => ['nullable'],
                'working_hours_end' => ['nullable', 'after:working_hours_start'],
                'city' => ['nullable', 'string', 'max:100'],
                'state' => ['nullable', 'string', 'max:100'],
                'service_areas' => ['nullable', 'string'],
                'certifications' => ['nullable', 'string'],
                'fb_link' => ['nullable', 'url'],
                'ig_link' => ['nullable', 'url'],
                'li_link' => ['nullable', 'url'],
                'tw_link' => ['nullable', 'url'],
            ]);
        }

        $request->validate($validationRules);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => $request->role,
        ];

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $userData['profile_photo'] = $path;
        }

        if ($request->role === 'provider') {
            $userData = array_merge($userData, [
                'professional_title' => $request->professional_title,
                'bio' => $request->bio,
                'experience_years' => $request->experience_years,
                'qualification' => $request->qualification,
                'working_hours_start' => $request->working_hours_start,
                'working_hours_end' => $request->working_hours_end,
                'city' => $request->city,
                'state' => $request->state,
                'service_areas' => $request->service_areas,
                'certifications' => $request->certifications,
                'fb_link' => $request->fb_link,
                'ig_link' => $request->ig_link,
                'li_link' => $request->li_link,
                'tw_link' => $request->tw_link,
            ]);
        }

        $user = User::create($userData);

        event(new Registered($user));

        Auth::login($user);

        if ($user->role === 'provider') {
            return redirect()->route('provider.dashboard');
        } elseif ($user->role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        return redirect()->route('home');
    }
}
