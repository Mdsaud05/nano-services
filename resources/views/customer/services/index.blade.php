@extends('customer.layouts.customer')

@section('title', 'My Services')
@section('header', 'Service Requests')

@section('actions')
<a href="{{ route('customer.services.create') }}" class="btn-primary">New Request</a>
@endsection

@section('customer_content')
<div class="glass-panel rounded-2xl p-8 border-slate-700/50">
    <div class="space-y-4">
        <div class="text-center py-16 text-slate-500">
            <i class="fas fa-history text-5xl mb-4 opacity-10"></i>
            <p class="text-lg">You haven't posted any service requests yet.</p>
            <p class="text-sm mt-2 opacity-60">Posted requests will appear here for you to track proposals.</p>
        </div>
    </div>
</div>
@endsection
