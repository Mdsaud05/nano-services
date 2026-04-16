<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private function normalizeType(string $type): string
    {
        $type = strtolower(trim($type));

        if (!in_array($type, ['tiffin', 'electrician'], true)) {
            abort(404);
        }

        return $type;
    }

    public function create(string $type)
    {
        $type = $this->normalizeType($type);

        return view('bookings.form', [
            'type' => $type,
        ]);
    }

    public function store(Request $request, string $type)
    {
        $type = $this->normalizeType($type);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'service_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Booking::create([
            'service_type' => $type,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'service_date' => $validated['service_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('home')
            ->with('status', $type === 'tiffin' ? 'Tiffin order received.' : 'Electrician booking request received.');
    }
}

