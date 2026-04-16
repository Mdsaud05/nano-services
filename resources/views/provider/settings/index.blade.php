@extends('provider.layouts.provider')

@section('title', 'Settings')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Account Settings</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Manage your account settings here. You can update your profile details and bank information from the <a href="{{ route('provider.profile.edit') }}">Profile page</a>.</p>
                <hr>
                <h6 class="fw-bold mb-3">Quick Links</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('provider.profile.edit') }}" class="btn btn-outline-primary text-start">
                        <i class="fas fa-user-edit fa-fw me-2"></i> Edit Profile & Bank Details
                    </a>
                    <a href="{{ route('provider.availability.index') }}" class="btn btn-outline-success text-start">
                        <i class="fas fa-clock fa-fw me-2"></i> Manage Availability Schedule
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
