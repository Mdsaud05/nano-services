@extends('layouts.admin')

@section('header', 'Dashboard Overview')

@section('content')
<div class="space-y-8">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="admin-card group hover:shadow-indigo-500/10 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest mb-1">Total Users</p>
                    <h2 class="text-4xl font-black text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $stats['total_users'] }}</h2>
                </div>
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-emerald-600">
                <i class="fas fa-arrow-up"></i>
                <span>Active platform growth</span>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="admin-card group hover:shadow-emerald-500/10 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest mb-1">Total Revenue</p>
                    <h2 class="text-3xl font-black text-slate-900 group-hover:text-emerald-600 transition-colors">{{ \App\Helpers\CurrencyHelper::formatINRShort($stats['total_revenue']) }}</h2>
                </div>
                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-indian-rupee-sign text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-slate-400">
                <i class="fas fa-chart-line"></i>
                <span>Cumulative earnings</span>
            </div>
        </div>

        <!-- This Month -->
        <div class="admin-card group hover:shadow-amber-500/10 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest mb-1">This Month</p>
                    <h2 class="text-3xl font-black text-slate-900 group-hover:text-amber-600 transition-colors">{{ \App\Helpers\CurrencyHelper::formatINRShort($stats['monthly_revenue']) }}</h2>
                </div>
                <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-calendar-alt text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-amber-600">
                <i class="fas fa-clock"></i>
                <span>Current cycle</span>
            </div>
        </div>

        <!-- Today -->
        <div class="admin-card group hover:shadow-cyan-500/10 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest mb-1">Today</p>
                    <h2 class="text-3xl font-black text-slate-900 group-hover:text-cyan-600 transition-colors">{{ \App\Helpers\CurrencyHelper::formatINR($stats['today_revenue']) }}</h2>
                </div>
                <div class="w-12 h-12 bg-cyan-50 rounded-2xl flex items-center justify-center text-cyan-600 group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-calendar-day text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-cyan-600">
                <div class="w-1.5 h-1.5 rounded-full bg-cyan-500 animate-pulse"></div>
                <span>Live updates</span>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Users -->
        <div class="bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-xl shadow-slate-200/40">
            <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Recent Users</h3>
                <a href="{{ route('admin.users.index') }}" class="text-[10px] font-extrabold text-indigo-600 hover:text-indigo-700 transition uppercase tracking-widest">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] uppercase font-extrabold text-slate-400 tracking-widest border-b border-slate-50">
                            <th class="px-8 py-4">Name</th>
                            <th class="px-4 py-4">Role</th>
                            <th class="px-8 py-4">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($recent_users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors">
                                        <i class="fas fa-user text-[10px]"></i>
                                    </div>
                                    <span class="font-bold text-slate-700">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                @if($user->role === 'admin')
                                    <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-600 text-[9px] font-black uppercase tracking-wider border border-rose-100">Admin</span>
                                @elseif($user->role === 'provider')
                                    <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase tracking-wider border border-indigo-100">Provider</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-600 text-[9px] font-black uppercase tracking-wider border border-emerald-100">Customer</span>
                                @endif
                            </td>
                            <td class="px-8 py-4 text-xs font-medium text-slate-500">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-8 py-10 text-center text-slate-400 font-medium">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-xl shadow-slate-200/40">
            <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Recent Payments</h3>
                <a href="{{ route('admin.payments.index') }}" class="text-[10px] font-extrabold text-indigo-600 hover:text-indigo-700 transition uppercase tracking-widest">History</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] uppercase font-extrabold text-slate-400 tracking-widest border-b border-slate-50">
                            <th class="px-8 py-4">Customer</th>
                            <th class="px-8 py-4 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($recent_payments as $payment)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="font-bold text-slate-700">{{ $payment->customer->name }}</div>
                                <div class="text-[9px] text-slate-400 uppercase tracking-widest font-black">{{ $payment->payment_method }}</div>
                            </td>
                            <td class="px-8 py-4 text-right">
                                <span class="text-emerald-600 font-black">{{ $payment->formatted_amount }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="px-8 py-10 text-center text-slate-400 font-medium">No payments recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
