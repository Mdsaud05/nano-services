@extends('layouts.admin')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<style>
    .fc-event { cursor: pointer; }
    .fc-toolbar-title { font-size: 1.25rem !important; font-weight: bold; }
    .fc-button-primary { background-color: #212529 !important; border-color: #212529 !important; }
    .fc-button-active { background-color: #000 !important; border-color: #000 !important; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Booking Calendar</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-list me-1"></i> List View
                </a>
                <a href="{{ route('admin.bookings.calendar') }}" class="btn btn-sm btn-outline-secondary active">
                    <i class="fas fa-calendar-alt me-1"></i> Calendar View
                </a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div id="calendar"></div>
        </div>
    </div>

    <div class="mt-4 d-flex flex-wrap gap-3 small text-muted">
        <div class="d-flex align-items-center"><span class="d-inline-block rounded-circle me-1" style="width:12px; height:12px; background:#ffc107;"></span> Pending</div>
        <div class="d-flex align-items-center"><span class="d-inline-block rounded-circle me-1" style="width:12px; height:12px; background:#0dcaf0;"></span> Confirmed</div>
        <div class="d-flex align-items-center"><span class="d-inline-block rounded-circle me-1" style="width:12px; height:12px; background:#fd7e14;"></span> In Progress</div>
        <div class="d-flex align-items-center"><span class="d-inline-block rounded-circle me-1" style="width:12px; height:12px; background:#198754;"></span> Completed</div>
        <div class="d-flex align-items-center"><span class="d-inline-block rounded-circle me-1" style="width:12px; height:12px; background:#dc3545;"></span> Cancelled</div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: @json($events),
        eventTimeFormat: {
            hour: 'numeric',
            minute: '2-digit',
            meridiem: 'short'
        },
        eventClick: function(info) {
            if (info.event.url) {
                window.location.href = info.event.url;
                return false;
            }
        },
        height: 'auto',
        themeSystem: 'bootstrap5'
    });
    calendar.render();
});
</script>
@endsection
