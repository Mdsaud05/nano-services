<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    private $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

    public function index()
    {
        $provider = auth()->user()->load('availabilitySchedules', 'holidays');
        $schedulesByDay = $provider->availabilitySchedules->keyBy('day_of_week');
        return view('provider.availability.index', compact('provider', 'schedulesByDay'));
    }

    public function update(Request $request)
    {
        $provider = auth()->user();
        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

        foreach ($days as $day) {
            \App\Models\AvailabilitySchedule::updateOrCreate(
                ['user_id' => $provider->id, 'day_of_week' => $day],
                [
                    'is_available' => $request->boolean("days.$day.available"),
                    'start_time'   => $request->input("days.$day.start_time"),
                    'end_time'     => $request->input("days.$day.end_time"),
                ]
            );
        }

        // Handle holiday additions
        if ($request->filled('holiday_date')) {
            \App\Models\ProviderHoliday::create([
                'user_id' => $provider->id,
                'holiday_date' => $request->holiday_date,
                'reason' => $request->holiday_reason,
                'is_recurring' => $request->boolean('holiday_recurring'),
            ]);
        }

        return back()->with('success', 'Availability updated successfully.');
    }

    public function toggle(Request $request)
    {
        $provider = auth()->user();
        $provider->is_available = !$provider->is_available;
        $provider->save();

        $status = $provider->is_available ? 'Available' : 'Busy';
        return back()->with('success', "You are now set as: $status");
    }
}
