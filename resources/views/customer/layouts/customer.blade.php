@extends('layouts.site')

@section('content')
<div class="space-y-8 tracking-tight">
    <!-- Header Area -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl md:text-5xl font-black text-slate-900 tracking-tighter">
                @yield('header', 'My Account')
            </h1>
            <p class="text-slate-500 mt-2 font-medium">Welcome back, <span class="text-indigo-600 font-bold">{{ Auth::user()->name }}</span>! Manage your service requests here.</p>
        </div>
        <div class="flex items-center gap-3">
            @yield('actions')
        </div>
    </div>

    <!-- Alert Messaging -->
    @if(session('success'))
        <div class="glass-panel border-emerald-100 bg-emerald-50/50 text-emerald-700 p-4 rounded-2xl flex items-center gap-3 animate-fade-in shadow-sm">
            <i class="fas fa-check-circle text-emerald-500"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Main Content Area -->
    <div class="animate-fade-up">
        @yield('customer_content')
    </div>
</div>
@endsection

@push('styles')
<style>
    @keyframes fade-up {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up {
        animation: fade-up 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>
@endpush
