@extends('customer.layouts.customer')

@section('title', 'My Dashboard')
@section('header', 'Dashboard Overview')

@section('actions')
<a href="{{ route('customer.services.create') }}" class="btn-primary flex items-center gap-2">
    <i class="fas fa-plus"></i> New Request
</a>
@endsection

@section('customer_content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Stat Cards -->
    <div class="glass-panel p-6 rounded-2xl border-indigo-500/20 hover:border-indigo-500/50 transition-colors">
        <div class="flex items-center gap-4">
            <div class="bg-indigo-500/20 p-3 rounded-xl text-indigo-400">
                <i class="fas fa-clipboard-list text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-400">Requests</p>
                <h3 class="text-2xl font-bold">0</h3>
            </div>
        </div>
    </div>

    <div class="glass-panel p-6 rounded-2xl border-cyan-500/20 hover:border-cyan-500/50 transition-colors">
        <div class="flex items-center gap-4">
            <div class="bg-cyan-500/20 p-3 rounded-xl text-cyan-400">
                <i class="fas fa-calendar-check text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-400">Active Bookings</p>
                <h3 class="text-2xl font-bold">0</h3>
            </div>
        </div>
    </div>

    <div class="glass-panel p-6 rounded-2xl border-emerald-500/20 hover:border-emerald-500/50 transition-colors">
        <div class="flex items-center gap-4">
            <div class="bg-emerald-500/20 p-3 rounded-xl text-emerald-400">
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-400">Completed</p>
                <h3 class="text-2xl font-bold">0</h3>
            </div>
        </div>
    </div>

    <div class="glass-panel p-6 rounded-2xl border-amber-500/20 hover:border-amber-500/50 transition-colors">
        <div class="flex items-center gap-4">
            <div class="bg-amber-500/20 p-3 rounded-xl text-amber-400">
                <i class="fas fa-wallet text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-400">Total Spent</p>
                <h3 class="text-2xl font-bold">₹0</h3>
            </div>
        </div>
    </div>
</div>

<div class="glass-panel rounded-2xl p-8 border-slate-700/50">
    <div class="flex justify-between items-center mb-8">
        <h3 class="text-xl font-bold text-slate-100">Recent Service Requests</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-slate-700 text-slate-500 text-sm">
                    <th class="pb-4 px-2">Service Type</th>
                    <th class="pb-4">Status</th>
                    <th class="pb-4">Proposals</th>
                    <th class="pb-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" class="py-12 text-center text-slate-500">
                        <div class="flex flex-col items-center gap-3">
                            <i class="fas fa-folder-open text-4xl opacity-20"></i>
                            <p>No active service requests found.</p>
                            <a href="{{ route('customer.services.create') }}" class="text-indigo-400 hover:text-indigo-300 transition text-sm underline underline-offset-4">Post your first request</a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
