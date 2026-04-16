@extends('provider.layouts.provider')

@section('title', 'Dashboard Overview')

@section('content')
<div class="space-y-8">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 tracking-tight">
        <!-- Total Earnings -->
        <div class="stat-card group hover:shadow-emerald-500/10 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest mb-1">Total Earnings</p>
                    <h2 class="text-3xl font-black text-slate-800 group-hover:text-emerald-600 transition-colors">{{ \App\Helpers\CurrencyHelper::formatINR($totalEarnings ?? 0) }}</h2>
                </div>
                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-indian-rupee-sign text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-emerald-600">
                <i class="fas fa-arrow-up"></i>
                <span>Account balance active</span>
            </div>
        </div>

        <!-- Completed Jobs -->
        <div class="stat-card group hover:shadow-cyan-500/10 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest mb-1">Completed Jobs</p>
                    <h2 class="text-3xl font-black text-slate-800 group-hover:text-cyan-600 transition-colors">{{ $completedJobsCount ?? 0 }}</h2>
                </div>
                <div class="w-12 h-12 bg-cyan-50 rounded-2xl flex items-center justify-center text-cyan-600 group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-slate-400">
                <i class="fas fa-award"></i>
                <span>Lifetime achievement</span>
            </div>
        </div>

        <!-- Active Bookings -->
        <div class="stat-card group hover:shadow-indigo-500/10 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest mb-1">Active Bookings</p>
                    <h2 class="text-3xl font-black text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $activeBookingsCount ?? 0 }}</h2>
                </div>
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-calendar-alt text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-indigo-500">
                <i class="fas fa-clock"></i>
                <span>Pending schedule</span>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="stat-card group hover:shadow-amber-500/10 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest mb-1">New Proposals</p>
                    <h2 class="text-3xl font-black text-slate-800 group-hover:text-amber-600 transition-colors">{{ $pendingRequestsCount ?? 0 }}</h2>
                </div>
                <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-clipboard-list text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-amber-600">
                <div class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></div>
                <span>Waiting for response</span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 tracking-tight">
        <!-- Recent Activity -->
        <div class="lg:col-span-2 bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-xl shadow-slate-200/40">
            <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                <h3 class="text-lg font-black text-slate-800">Recent Activities</h3>
                <button class="text-slate-400 hover:text-emerald-600 transition group p-2">
                    <i class="fas fa-sync-alt text-[10px] group-hover:rotate-180 transition-transform duration-700"></i>
                </button>
            </div>
            <div class="p-8">
                @if(isset($recentActivities) && $recentActivities->count() > 0)
                    <div class="space-y-6">
                        @foreach($recentActivities as $activity)
                            <!-- Activity Item -->
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-20 animate-fade-in">
                        <div class="mb-6 opacity-5">
                            <i class="fas fa-inbox text-7xl"></i>
                        </div>
                        <h4 class="text-xl font-bold text-slate-400 mb-2 tracking-tight">Perfect Quiet</h4>
                        <p class="text-slate-500 text-sm max-w-xs mx-auto font-medium">No recent activities to show. Your business is ready for new opportunities!</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="glass-panel rounded-[2rem] border-slate-100 p-8 shadow-2xl">
            <h3 class="text-lg font-black text-slate-800 mb-8 flex items-center gap-3">
                <i class="fas fa-bolt text-amber-500"></i> Quick Actions
            </h3>
            <div class="space-y-3">
                <a href="{{ route('provider.availability.index') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-transparent hover:bg-emerald-50 hover:border-emerald-100 transition-all font-bold group">
                    <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-clock text-sm"></i>
                    </div>
                    <span class="text-sm text-slate-600 group-hover:text-emerald-700">Update Availability</span>
                </a>
                <a href="{{ route('provider.bookings.calendar') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-transparent hover:bg-indigo-50 hover:border-indigo-100 transition-all font-bold group">
                    <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-calendar-day text-sm"></i>
                    </div>
                    <span class="text-sm text-slate-600 group-hover:text-indigo-700">View Schedule</span>
                </a>
                <a href="{{ route('provider.services.index') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-transparent hover:bg-emerald-50 hover:border-emerald-100 transition-all font-bold group">
                    <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-search text-sm"></i>
                    </div>
                    <span class="text-sm text-slate-600 group-hover:text-emerald-700">Browse Requests</span>
                </a>
                <a href="{{ route('provider.profile.edit') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-transparent hover:bg-slate-100 hover:border-slate-200 transition-all font-bold group tracking-tight">
                    <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-500 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-edit text-sm"></i>
                    </div>
                    <span class="text-sm text-slate-600">Update Profile</span>
                </a>
            </div>
            
            <div class="mt-8 pt-6 border-t border-slate-100">
                <p class="text-[10px] text-slate-400 font-extrabold uppercase tracking-[0.2em] text-center mb-4">Business Performance</p>
                <div class="flex items-center justify-between text-xs font-bold">
                    <span class="text-slate-500">Service Rating</span>
                    <span class="text-emerald-500 flex items-center gap-1">4.9 <i class="fas fa-star text-[10px]"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
