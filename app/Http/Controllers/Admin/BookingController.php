<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * List all bookings with filters.
     */
    public function index(Request $request)
    {
        $query = Booking::with(['customer', 'provider', 'serviceRequest.category']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        // Filter by provider
        if ($request->filled('provider_id')) {
            $query->where('provider_id', $request->provider_id);
        }

        // Search by customer name, booking ID, or service title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereNested(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('serviceRequest', function ($sq) use ($search) {
                      $sq->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();
        $statuses = Booking::STATUSES;
        $providers = \App\Models\User::where('role', 'provider')->get();

        return view('admin.bookings.index', compact('bookings', 'statuses', 'providers'));
    }

    /**
     * Calendar view of bookings.
     */
    public function calendar()
    {
        $bookings = Booking::with(['customer', 'serviceRequest'])->get();
        
        $events = $bookings->map(function ($booking) {
            $color = match($booking->status) {
                'pending'     => '#ffc107', // Warning/Yellow
                'confirmed'   => '#0dcaf0', // Info/Blue
                'in_progress' => '#fd7e14', // Orange
                'completed'   => '#198754', // Success/Green
                'cancelled'   => '#dc3545', // Danger/Red
                default       => '#6c757d', // Secondary/Gray
            };

            return [
                'id'    => $booking->id,
                'title' => $booking->customer->name . ' - ' . $booking->serviceRequest->title,
                'start' => $booking->booking_date->format('Y-m-d') . 'T' . $booking->start_time,
                'end'   => $booking->end_time ? ($booking->booking_date->format('Y-m-d') . 'T' . $booking->end_time) : null,
                'url'   => route('admin.bookings.show', $booking->id),
                'backgroundColor' => $color,
                'borderColor'     => $color,
                'extendedProps'   => [
                    'status' => $booking->status,
                ]
            ];
        });

        return view('admin.bookings.calendar', [
            'events' => $events
        ]);
    }

    /**
     * View booking details.
     */
    public function show($id)
    {
        $booking = Booking::with(['customer', 'provider', 'serviceRequest.category'])->findOrFail($id);
        
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Cancel booking with reason.
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'cancellation_reason' => $request->reason,
            'cancelled_by' => 'admin',
            'cancelled_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Booking cancelled successfully.');
    }

    /**
     * Reschedule booking.
     */
    public function reschedule(Request $request, $id)
    {
        $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'status' => Booking::STATUS_PENDING, // Reset to pending after rescheduling? Or keep confirmed?
        ]);

        return redirect()->back()->with('success', 'Booking rescheduled successfully.');
    }

    /**
     * Update booking status.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', Booking::STATUSES),
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Booking status updated successfully.');
    }

    /**
     * Delete booking.
     */
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
