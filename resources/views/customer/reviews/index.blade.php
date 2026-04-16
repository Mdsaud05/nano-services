@extends('customer.layouts.customer')

@section('title', 'My Reviews')
@section('header', 'My Reviews')

@section('content')
<div class="bg-white rounded-xl shadow-lg p-6">
    <div class="text-center py-10 text-gray-500">
        <i class="fas fa-star-half-alt text-6xl mb-4 block"></i>
        <p>You haven't left any reviews yet.</p>
    </div>
</div>
@endsection
