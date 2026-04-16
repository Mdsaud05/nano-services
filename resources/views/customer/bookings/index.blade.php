@extends('customer.layouts.customer')

@section('title', 'My Bookings')
@section('header', 'Active Bookings')

@section('customer_content')
<div class="glass-panel rounded-2xl p-12 border-slate-700/50 text-center">
    <div class="max-w-md mx-auto space-y-6">
        <div class="w-24 h-24 bg-indigo-500/10 rounded-full flex items-center justify-center mx-auto mb-8">
            <i class="far fa-calendar-alt text-4xl text-indigo-400 opacity-40"></i>
        </div>
        <h3 class="text-2xl font-bold text-slate-100">No scheduled bookings</h3>
        <p class="text-slate-400">Your upcoming service appointments will appear here once a provider accepts your proposal.</p>
        <div class="pt-6">
            <a href="{{ route('customer.services.create') }}" class="btn-primary inline-flex items-center gap-2">
                Book a Professional <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
    </div>
</div>
@endsection
