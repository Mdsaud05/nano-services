<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('customer.reviews.index');
    }

    public function create($booking_id): View
    {
        return view('customer.reviews.create');
    }
}
