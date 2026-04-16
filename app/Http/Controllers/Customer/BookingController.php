<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        return view('customer.bookings.index');
    }

    public function show($id): View
    {
        return view('customer.bookings.show');
    }
}
