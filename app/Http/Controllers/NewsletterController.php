<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ]);

        NewsletterSubscription::updateOrCreate(
            ['email' => $validated['email']],
            []
        );

        return redirect()
            ->route('home')
            ->with('status', 'Thanks for subscribing to AnySolution newsletter.');
    }
}

