@extends('customer.layouts.customer')

@section('title', 'My Profile')
@section('header', 'My Profile')

@section('customer_content')
<div class="max-w-4xl space-y-8">
    <div class="glass-panel rounded-2xl p-8 border-slate-700/50">
        <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
            <i class="fas fa-id-card text-indigo-400"></i> Account Information
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-1">
                <label class="block text-slate-500 text-xs uppercase tracking-wider font-bold">Full Name</label>
                <p class="text-lg font-semibold text-slate-200">{{ Auth::user()->name }}</p>
            </div>
            <div class="space-y-1">
                <label class="block text-slate-500 text-xs uppercase tracking-wider font-bold">Email Address</label>
                <p class="text-lg font-semibold text-slate-200">{{ Auth::user()->email }}</p>
            </div>
            <div class="space-y-1">
                <label class="block text-slate-500 text-xs uppercase tracking-wider font-bold">Phone Number</label>
                <p class="text-lg font-semibold text-slate-200">{{ Auth::user()->phone ?? 'None Provided' }}</p>
            </div>
            <div class="space-y-1">
                <label class="block text-slate-500 text-xs uppercase tracking-wider font-bold">Member Since</label>
                <p class="text-lg font-semibold text-slate-200">{{ Auth::user()->created_at->format('M Y') }}</p>
            </div>
        </div>
        <div class="mt-10">
            <a href="{{ route('profile.edit') }}" class="btn-primary">
                Update Account Details
            </a>
        </div>
    </div>

    <div class="glass-panel rounded-2xl p-8 border-slate-700/50">
        <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
            <i class="fas fa-shield-alt text-cyan-400"></i> Privacy Settings
        </h3>
        <p class="text-slate-400">Manage your password and security preferences from your account settings.</p>
    </div>
</div>
@endsection
