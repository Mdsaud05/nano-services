@extends('provider.layouts.provider')

@section('title', 'Manage Availability')

@section('content')
<!-- Emergency Toggle -->
<div class="card shadow-sm mb-4 border-{{ $provider->is_available ? 'success' : 'danger' }}">
    <div class="card-body d-flex align-items-center justify-content-between py-3">
        <div>
            <h5 class="mb-1">Current Status:
                <span class="badge {{ $provider->is_available ? 'bg-success' : 'bg-danger' }} fs-6">
                    {{ $provider->is_available ? 'Available' : 'Busy' }}
                </span>
            </h5>
            <p class="text-muted mb-0 small">Toggle your availability status instantly.</p>
        </div>
        <form action="{{ route('provider.availability.toggle') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-{{ $provider->is_available ? 'danger' : 'success' }} btn-lg">
                <i class="fas fa-{{ $provider->is_available ? 'times' : 'check' }}-circle me-2"></i>
                Set as {{ $provider->is_available ? 'Busy' : 'Available' }}
            </button>
        </form>
    </div>
</div>

<form action="{{ route('provider.availability.update') }}" method="POST">
    @csrf

    <!-- Weekly Schedule -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Weekly Schedule</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Day</th>
                            <th>Available</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $defaultTimes = ['Saturday' => ['10:00', '16:00'], 'Sunday' => ['10:00', '14:00']];
                            $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                        @endphp
                        @foreach($days as $day)
                            @php
                                $schedule = $schedulesByDay[$day] ?? null;
                                $defaultStart = $defaultTimes[$day][0] ?? '09:00';
                                $defaultEnd = $defaultTimes[$day][1] ?? '18:00';
                            @endphp
                            <tr>
                                <td class="fw-bold">{{ $day }}</td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="available_{{ $day }}" name="days[{{ $day }}][available]" value="1" {{ $schedule ? ($schedule->is_available ? 'checked' : '') : ($day !== 'Sunday' ? 'checked' : '') }}>
                                    </div>
                                </td>
                                <td>
                                    <input type="time" class="form-control form-control-sm" name="days[{{ $day }}][start_time]" value="{{ $schedule?->start_time ?? $defaultStart }}">
                                </td>
                                <td>
                                    <input type="time" class="form-control form-control-sm" name="days[{{ $day }}][end_time]" value="{{ $schedule?->end_time ?? $defaultEnd }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Holiday -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Add Holiday / Blocked Date</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="holiday_date" class="form-label">Holiday Date</label>
                    <input type="date" name="holiday_date" id="holiday_date" class="form-control">
                </div>
                <div class="col-md-5">
                    <label for="holiday_reason" class="form-label">Reason (optional)</label>
                    <input type="text" name="holiday_reason" id="holiday_reason" class="form-control" placeholder="e.g. National Holiday, Personal Leave">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" id="holiday_recurring" name="holiday_recurring" value="1">
                        <label class="form-check-label" for="holiday_recurring">Recurring yearly</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary px-4">Save All Changes</button>
</form>

<!-- Existing Holidays -->
@if($provider->holidays->count() > 0)
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Scheduled Holidays</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Date</th>
                        <th>Reason</th>
                        <th>Recurring</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($provider->holidays->sortBy('holiday_date') as $holiday)
                        <tr>
                            <td class="ps-3">{{ $holiday->holiday_date->format('D, M j, Y') }}</td>
                            <td>{{ $holiday->reason ?? '—' }}</td>
                            <td>{{ $holiday->is_recurring ? '✓ Yes' : 'No' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
