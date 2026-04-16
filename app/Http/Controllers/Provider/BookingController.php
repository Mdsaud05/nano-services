<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $provider = auth()->user();
        $query = \App\Models\Booking::where('provider_id', $provider->id)
            ->with(['customer', 'serviceRequest.category']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%$search%")
                  ->orWhereHas('customer', function($cq) use ($search) {
                      $cq->where('name', 'like', "%$search%");
                  });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        $bookings = $query->orderBy('booking_date', 'desc')->paginate(10);

        return view('provider.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $provider = auth()->user();
        $booking = \App\Models\Booking::where('provider_id', $provider->id)
            ->with(['customer', 'serviceRequest.category', 'payments'])
            ->findOrFail($id);

        return view('provider.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $provider = auth()->user();
        $booking = \App\Models\Booking::where('provider_id', $provider->id)->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:' . implode(',', \App\Models\Booking::STATUSES),
            'notes' => 'nullable|string|max:1000',
        ]);

        $currentStatus = $booking->status;
        $newStatus = $request->status;

        // Status Transition Logic
        $allowed = false;
        if ($currentStatus === \App\Models\Booking::STATUS_PENDING) {
            $allowed = in_array($newStatus, [\App\Models\Booking::STATUS_CONFIRMED, \App\Models\Booking::STATUS_CANCELLED]);
        } elseif ($currentStatus === \App\Models\Booking::STATUS_CONFIRMED) {
            $allowed = in_array($newStatus, [\App\Models\Booking::STATUS_IN_PROGRESS, \App\Models\Booking::STATUS_CANCELLED]);
        } elseif ($currentStatus === \App\Models\Booking::STATUS_IN_PROGRESS) {
            $allowed = in_array($newStatus, [\App\Models\Booking::STATUS_COMPLETED, \App\Models\Booking::STATUS_CANCELLED]);
        }

        if (!$allowed && $newStatus !== $currentStatus) {
            return back()->with('error', "Invalid status transition from $currentStatus to $newStatus.");
        }

        $booking->status = $newStatus;
        if ($request->filled('notes')) {
            $booking->provider_notes = $request->notes;
        }
        
        if ($newStatus === \App\Models\Booking::STATUS_CANCELLED) {
            $booking->cancelled_by = 'provider';
            $booking->cancelled_at = now();
        }

        $booking->save();

        return back()->with('success', 'Booking status updated successfully.');
    }

    public function calendar()
    {
        $provider = auth()->user();
        $bookings = \App\Models\Booking::where('provider_id', $provider->id)
            ->whereIn('status', [\App\Models\Booking::STATUS_CONFIRMED, \App\Models\Booking::STATUS_IN_PROGRESS, \App\Models\Booking::STATUS_COMPLETED])
            ->with('customer')
            ->get();

        $events = $bookings->map(function($booking) {
            return [
                'id' => $booking->id,
                'title' => $booking->customer->name . ' - ' . ($booking->serviceRequest->title ?? 'Service'),
                'start' => $booking->booking_date->format('Y-m-d') . 'T' . $booking->start_time,
                'end' => $booking->booking_date->format('Y-m-d') . 'T' . $booking->end_time,
                'url' => route('provider.bookings.show', $booking->id),
                'color' => $this->getStatusColor($booking->status),
            ];
        });

        return view('provider.bookings.calendar', compact('events'));
    }

    private function getStatusColor($status)
    {
        return match($status) {
            \App\Models\Booking::STATUS_CONFIRMED => '#0d6efd', // Blue
            \App\Models\Booking::STATUS_IN_PROGRESS => '#ffc107', // Warning/Yellow
            \App\Models\Booking::STATUS_COMPLETED => '#198754', // Success/Green
            default => '#6c757d',
        };
    }
}
