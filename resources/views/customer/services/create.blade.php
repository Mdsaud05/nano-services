@extends('customer.layouts.customer')

@section('title', 'Post New Request')
@section('header', 'New Service Request')

@section('customer_content')
<div class="max-w-3xl glass-panel rounded-2xl p-8 border-slate-700/50">
    <form action="{{ route('customer.services.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="space-y-2">
            <label class="block text-slate-300 text-sm font-bold">Service Category</label>
            <select name="category_id" class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:border-indigo-500 transition-colors outline-none">
                <option value="">Select a category</option>
                <!-- Dynamic categories would go here -->
            </select>
        </div>
        
        <div class="space-y-2">
            <label class="block text-slate-300 text-sm font-bold">Describe Your Need</label>
            <textarea name="description" rows="5" class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 focus:border-indigo-500 transition-colors outline-none" placeholder="Be as specific as possible (e.g. 'Leaking kitchen faucet needs repair')"></textarea>
        </div>
        
        <div class="space-y-2">
            <label class="block text-slate-300 text-sm font-bold">Estimated Budget (Optional)</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-bold">₹</span>
                <input type="number" name="budget" class="w-full bg-slate-900/50 border border-slate-700 rounded-xl pl-10 pr-4 py-3 text-slate-200 focus:border-indigo-500 transition-colors outline-none" placeholder="Enter amount">
            </div>
        </div>
        
        <div class="pt-4 flex flex-col md:flex-row gap-4">
            <button type="submit" class="btn-primary flex-1 py-4 text-lg">
                <i class="fas fa-paper-plane mr-2"></i> Submit Request
            </button>
            <a href="{{ route('customer.services.index') }}" class="px-8 py-4 glass-panel hover:bg-slate-800 text-slate-400 hover:text-white rounded-xl font-semibold transition-all text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
