<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function query(Request $request)
    {
        $query = $request->input('query');
        $location = $request->input('location');

        $providers = User::where('role', 'provider')
            ->where(function($q) use ($query, $location) {
                if ($query) {
                    $q->where('professional_title', 'like', "%{$query}%")
                      ->orWhere('bio', 'like', "%{$query}%");
                }
                if ($location) {
                    $q->where('city', 'like', "%{$location}%");
                }
            })
            ->with(['reviews'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->get();

        $categories = ServiceCategory::where('name', 'like', "%{$query}%")->get();

        return view('search.results', compact('providers', 'categories', 'query', 'location'));
    }
}
