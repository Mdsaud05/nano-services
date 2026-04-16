@extends('customer.layouts.customer')

@section('title', 'Payment History')
@section('header', 'My Payments')

@section('customer_content')
<div class="glass-panel rounded-2xl p-12 border-slate-700/50 text-center">
    <div class="max-w-md mx-auto space-y-6">
        <div class="w-24 h-24 bg-emerald-500/10 rounded-full flex items-center justify-center mx-auto mb-8">
            <i class="fas fa-receipt text-4xl text-emerald-400 opacity-40"></i>
        </div>
        <h3 class="text-2xl font-bold text-slate-100">Clean Transaction History</h3>
        <p class="text-slate-400">All your payments are securely processed. Your payment history will appear here once you complete your first service.</p>
    </div>
</div>
@endsection
