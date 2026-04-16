<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function index(): View
    {
        return view('customer.services.index');
    }

    public function create(): View
    {
        return view('customer.services.create');
    }

    public function store(Request $request)
    {
        // Simple store logic shell
        return redirect()->route('customer.services.index')->with('success', 'Service request created!');
    }
}
