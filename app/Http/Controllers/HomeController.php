<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show landing page with all sections
     */
    public function index(Request $request)
    {
        // Fetch categories for the Categories Section
        $categories = \App\Models\ServiceCategory::where('is_active', true)
            ->withCount('providers')
            ->take(8)
            ->get();

        // Fetch top rated providers for Featured Providers Section
        $featuredProviders = \App\Models\User::where('role', 'provider')
            ->where('is_verified', true)
            ->with(['reviews'])
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->take(4)
            ->get();

        // Stats for Stats Counter
        $stats = [
            'customers' => '10,000+',
            'providers' => '500+',
            'completed' => '25,000+',
            'cities' => '50+',
        ];

        return view('welcome', compact('categories', 'featuredProviders', 'stats'));
    }

    /**
     * Show services by category
     */
    public function category($slug)
    {
        $category = \App\Models\ServiceCategory::where('slug', $slug)->firstOrFail();
        // Implementation for showing category search results...
        return view('categories.show', compact('category'));
    }

    /**
     * Show public provider profile
     */
    public function providerProfile($id)
    {
        $provider = \App\Models\User::where('role', 'provider')->findOrFail($id);
        return view('providers.public_profile', compact('provider'));
    }

    /**
     * About us page
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Contact form page
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Process contact form
     */
    public function sendContact(Request $request)
    {
        // Validation and processing logic...
        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    /**
     * Frequently asked questions
     */
    public function faqs()
    {
        return view('pages.faqs');
    }

    /**
     * How platform works
     */
    public function howItWorks()
    {
        return view('pages.how-it-works');
    }

    /**
     * Terms and conditions page
     */
    public function terms()
    {
        return view('pages.terms');
    }

    /**
     * Privacy policy page
     */
    public function privacy()
    {
        return view('pages.privacy');
    }
}

