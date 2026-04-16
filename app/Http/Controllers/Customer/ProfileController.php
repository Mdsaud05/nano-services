<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('customer.profile.index');
    }

    public function edit(): View
    {
        return view('customer.profile.edit');
    }
}
