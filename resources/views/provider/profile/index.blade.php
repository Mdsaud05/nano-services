@extends('provider.layouts.provider')

@section('title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-lg-4">
        <!-- Profile Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body text-center">
                @if($provider->profile_photo)
                    <img src="{{ asset('storage/' . $provider->profile_photo) }}" alt="Profile" class="rounded-circle img-thumbnail mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                @else
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 150px; height: 150px; font-size: 4rem;">
                        {{ substr($provider->name, 0, 1) }}
                    </div>
                @endif
                <h4 class="mb-1">{{ $provider->name }}</h4>
                <p class="text-muted mb-3">{{ $provider->professional_title ?? 'Service Provider' }}</p>
                <div class="d-flex justify-content-center mb-2">
                    <span class="badge bg-success me-1">Verified</span>
                    <span class="badge bg-info">{{ $provider->is_available ? 'Available' : 'Busy' }}</span>
                </div>
                <hr>
                <div class="text-start">
                    <p class="mb-2"><strong><i class="fas fa-envelope me-2 text-muted"></i> Email:</strong> {{ $provider->email }}</p>
                    <p class="mb-2"><strong><i class="fas fa-phone me-2 text-muted"></i> Phone:</strong> {{ $provider->phone ?? 'Not provided' }}</p>
                    <p class="mb-0"><strong><i class="fas fa-map-marker-alt me-2 text-muted"></i> Address:</strong> {{ $provider->address ?? 'Not provided' }}</p>
                </div>
            </div>
        </div>

        <!-- Social Links -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Social Profiles</h5>
                <div class="d-flex flex-column gap-2">
                    @if($provider->fb_link)
                        <a href="{{ $provider->fb_link }}" target="_blank" class="text-decoration-none text-dark"><i class="fab fa-facebook text-primary me-2"></i> Facebook</a>
                    @endif
                    @if($provider->ig_link)
                        <a href="{{ $provider->ig_link }}" target="_blank" class="text-decoration-none text-dark"><i class="fab fa-instagram text-danger me-2"></i> Instagram</a>
                    @endif
                    @if($provider->li_link)
                        <a href="{{ $provider->li_link }}" target="_blank" class="text-decoration-none text-dark"><i class="fab fa-linkedin text-info me-2"></i> LinkedIn</a>
                    @endif
                    @if($provider->tw_link)
                        <a href="{{ $provider->tw_link }}" target="_blank" class="text-decoration-none text-dark"><i class="fab fa-twitter text-primary me-2"></i> Twitter</a>
                    @endif
                    @if(!$provider->fb_link && !$provider->ig_link && !$provider->li_link && !$provider->tw_link)
                        <p class="text-muted small mb-0">No social links added.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Professional Info -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Professional Details</h5>
                <a href="{{ route('provider.profile.edit') }}" class="btn btn-sm btn-primary">Edit Profile</a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Company Name</label>
                        <p class="fs-5">{{ $provider->company_name ?? 'Individual' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Hourly Rate</label>
                        <p class="fs-5 text-success">{{ $provider->formatted_hourly_rate ?? '₹0.00' }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small text-uppercase fw-bold">Bio / About Me</label>
                    <p>{{ $provider->bio ?? 'No bio provided.' }}</p>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Experience</label>
                        <p>{{ $provider->experience_years ?? '0' }} Years</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small text-uppercase fw-bold">Qualification</label>
                        <p>{{ $provider->qualification ?? 'Not provided' }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small text-uppercase fw-bold">Service Areas</label>
                    <div class="d-flex flex-wrap gap-2 mt-1">
                        @if($provider->service_areas)
                            @foreach(is_array($provider->service_areas) ? $provider->service_areas : explode(',', $provider->service_areas) as $area)
                                <span class="badge bg-light text-dark border">{{ trim($area) }}</span>
                            @endforeach
                        @else
                            <p class="text-muted small">No service areas listed.</p>
                        @endif
                    </div>
                </div>

                <div class="mb-0">
                    <label class="text-muted small text-uppercase fw-bold">Certifications</label>
                    <div class="d-flex flex-wrap gap-2 mt-1">
                        @if($provider->certifications)
                            @foreach(is_array($provider->certifications) ? $provider->certifications : explode(',', $provider->certifications) as $cert)
                                <span class="badge bg-light text-dark border">{{ trim($cert) }}</span>
                            @endforeach
                        @else
                            <p class="text-muted small">No certifications listed.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Bank Details Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Bank Details</h5>
            </div>
            <div class="card-body">
                @if($provider->bankDetail)
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase fw-bold">Account Holder</label>
                            <p class="mb-0">{{ $provider->bankDetail->account_holder_name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase fw-bold">Account Number</label>
                            <p class="mb-0">{{ $provider->bankDetail->account_number ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase fw-bold">IFSC Code</label>
                            <p class="mb-0 text-uppercase">{{ $provider->bankDetail->ifsc_code ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase fw-bold">UPI ID</label>
                            <p class="mb-0">{{ $provider->bankDetail->upi_id ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-0">
                            <label class="text-muted small text-uppercase fw-bold">PAN Number</label>
                            <p class="mb-0 text-uppercase">{{ $provider->bankDetail->pan_number ?? 'N/A' }}</p>
                        </div>
                    </div>
                @else
                    <div class="text-center py-3">
                        <p class="text-muted mb-2">No bank details added yet.</p>
                        <a href="{{ route('provider.profile.edit') }}#bank-details" class="btn btn-sm btn-outline-primary">Add Bank Details</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
