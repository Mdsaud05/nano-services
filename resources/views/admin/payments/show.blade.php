@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Payment Details - {{ $payment->transaction_id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Print Invoice
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        {{-- Left Column: Summary & Gateway --}}
        <div class="col-lg-8">
            {{-- Payment Summary --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary"><i class="fas fa-file-invoice-dollar me-2"></i>Payment Summary (₹)</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6 border-end">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th class="text-muted fw-normal w-50">Transaction ID</th>
                                    <td class="fw-bold fs-6">{{ $payment->transaction_id }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Amount</th>
                                    <td class="text-success fw-bold fs-4">{{ $payment->formatted_amount }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Payment Method</th>
                                    <td>
                                        @php
                                            $icon = match($payment->payment_method) {
                                                'card'       => 'fa-credit-card',
                                                'upi'        => 'fa-mobile-alt',
                                                'netbanking' => 'fa-university',
                                                'wallet'     => 'fa-wallet',
                                                'cash'       => 'fa-money-bill-wave',
                                                default      => 'fa-question-circle',
                                            };
                                        @endphp
                                        <i class="fas {{ $icon }} me-1 text-muted"></i> {{ ucfirst($payment->payment_method) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 ps-md-4">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th class="text-muted fw-normal w-50">Status</th>
                                    <td>
                                        @php
                                            $badge = match($payment->status) {
                                                'pending'    => ['warning', 'fa-clock', 'Pending'],
                                                'processing' => ['info',    'fa-spinner', 'Processing'],
                                                'completed'  => ['success', 'fa-check-circle', 'Completed'],
                                                'failed'     => ['danger',  'fa-times-circle', 'Failed'],
                                                'refunded'   => ['secondary','fa-undo', 'Refunded'],
                                                default      => ['secondary','fa-question', ucfirst($payment->status)],
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badge[0] }} {{ $badge[0] === 'warning' || $badge[0] === 'info' ? 'text-dark' : '' }} fs-6">
                                            <i class="fas {{ $badge[1] }} me-1"></i>{{ $badge[2] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Payment Date</th>
                                    <td>{{ $payment->payment_date ? $payment->payment_date->format('F d, Y H:i:s') : 'Not finalized' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Received At</th>
                                    <td>{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Booking Details Shortcut --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-calendar-alt me-2 text-info"></i>Related Booking</h5>
                    <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="btn btn-sm btn-link text-decoration-none p-0">View Full Booking <i class="fas fa-external-link-alt ms-1"></i></a>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center d-none d-md-block">
                            <i class="fas fa-clipboard-check fa-3x text-light"></i>
                        </div>
                        <div class="col-md-10">
                            <h6 class="mb-1">#{{ $payment->booking->id }} — {{ $payment->booking->serviceRequest->title }}</h6>
                            <div class="small text-muted mb-2">
                                <span class="me-3"><i class="far fa-calendar me-1"></i>{{ $payment->booking->booking_date->format('M d, Y') }}</span>
                                <span><i class="far fa-clock me-1"></i>{{ \Carbon\Carbon::parse($payment->booking->start_time)->format('h:i A') }}</span>
                            </div>
                            <span class="badge bg-light text-dark border">{{ ucfirst($payment->booking->status) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Refund Section (Conditional) --}}
            @if($payment->status === 'refunded' || ($payment->refund_amount ?? 0) > 0)
            <div class="card border-0 shadow-sm mb-4 border-start border-4 border-secondary">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-secondary"><i class="fas fa-undo-alt me-2"></i>Refund Information (₹)</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="small text-muted text-uppercase fw-bold d-block">Refunded Amount</label>
                            <span class="h4 text-danger">{{ $payment->formatted_refund_amount }}</span>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-muted text-uppercase fw-bold d-block">Refunded At</label>
                            <span>{{ $payment->refunded_at ? $payment->refunded_at->format('M d, Y H:i') : 'N/A' }}</span>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-muted text-uppercase fw-bold d-block">Refund Status</label>
                            <span class="badge bg-{{ $payment->refund_status === 'completed' ? 'success' : 'warning text-dark' }}">
                                {{ ucfirst($payment->refund_status ?? 'N/A') }}
                            </span>
                        </div>
                        <div class="col-12 border-top pt-2 mt-2">
                            <label class="small text-muted text-uppercase fw-bold d-block">Refund Reason</label>
                            <p class="mb-0 small italic text-muted">"{{ $payment->refund_reason ?? 'No reason provided.' }}"</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Gateway Response JSON --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-code me-2 text-muted"></i>Gateway Response Details</h5>
                </div>
                <div class="card-body bg-dark rounded-bottom">
                    <pre class="mb-0 text-success small" style="white-space: pre-wrap;">{{ json_encode($payment->payment_details, JSON_PRETTY_PRINT) ?: 'No gateway data available.' }}</pre>
                </div>
            </div>
        </div>

        {{-- Right Column: Parties --}}
        <div class="col-lg-4">
            {{-- Parties Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="fas fa-users text-primary me-2"></i>Parties Involved</h5>
                </div>
                <div class="card-body p-0">
                    {{-- Customer --}}
                    <div class="p-3 border-bottom">
                        <label class="small text-muted text-uppercase fw-bold d-block mb-1">Customer</label>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                {{ substr($payment->customer->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $payment->customer->name }}</h6>
                                <small class="text-muted">{{ $payment->customer->email }}</small>
                            </div>
                        </div>
                        <div class="mt-2">
                            <a href="#" class="btn btn-sm btn-outline-light text-dark border w-100">View Customer Profile</a>
                        </div>
                    </div>
                    {{-- Provider --}}
                    <div class="p-3">
                        <label class="small text-muted text-uppercase fw-bold d-block mb-1">Provider</label>
                        <div class="d-flex align-items-center">
                            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                {{ substr($payment->provider->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $payment->provider->name }}</h6>
                                <small class="text-muted">{{ $payment->provider->company_name ?? 'Individual' }}</small>
                            </div>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('admin.providers.show', $payment->provider->id) }}" class="btn btn-sm btn-outline-light text-dark border w-100">View Provider Profile</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 text-danger"><i class="fas fa-tools me-2"></i>Administrative Actions</h5>
                </div>
                <div class="card-body">
                    @if($payment->status === 'completed' && ($payment->refund_amount ?? 0) < $payment->amount)
                    <div class="d-grid gap-2 mb-3">
                        <button type="button" class="btn btn-danger" onclick="openRefundModalShow()">
                            <i class="fas fa-undo me-2"></i>Process Refund (₹)
                        </button>
                    </div>
                    @endif
                    
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm text-start"><i class="fas fa-file-download me-2"></i>Download Receipt (PDF)</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm text-start"><i class="fas fa-envelope me-2"></i>Resend Confirmation Email</button>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <label class="form-label small text-muted text-uppercase fw-bold">Internal Notes</label>
                        <textarea class="form-control small" rows="3" placeholder="Add administrative notes...">{{ $payment->notes }}</textarea>
                        <button type="button" class="btn btn-sm btn-primary mt-2 w-100">Save Internal Note</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Inline Refund Modal --}}
@if($payment->status === 'completed' && ($payment->refund_amount ?? 0) < $payment->amount)
<div class="modal fade" id="refundModalShow" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-undo me-2"></i>Process Refund (₹)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.payments.refund', $payment->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-3">Transaction: <strong class="text-primary">{{ $payment->transaction_id }}</strong></p>
                    <div class="bg-light p-2 mb-3 rounded small">
                        <div class="d-flex justify-content-between"><span>Original Amount:</span> <span>{{ $payment->formatted_amount }}</span></div>
                        <div class="d-flex justify-content-between text-danger"><span>Already Refunded:</span> <span>{{ $payment->formatted_refund_amount }}</span></div>
                        @php $remaining = $payment->amount - ($payment->refund_amount ?? 0); @endphp
                        <div class="d-flex justify-content-between fw-bold border-top mt-1 pt-1"><span>Remaining Balance:</span> <span>{{ \App\Helpers\CurrencyHelper::formatINR($remaining) }}</span></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Refund Amount (₹) *</label>
                        <input type="number" name="refund_amount" class="form-control form-control-lg" step="0.01" required value="{{ $remaining }}" max="{{ $remaining }}">
                        <div class="form-text small">Enter amount in Indian Rupees (₹)</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Refund Reason *</label>
                        <textarea name="refund_reason" class="form-control" rows="3" required placeholder="Describe why this refund is being processed..."></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="process_refund_show" name="process_refund" value="1" checked>
                        <label class="form-check-label" for="process_refund_show">
                            Process refund automatically via payment gateway
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Confirm Refund (₹)</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openRefundModalShow() {
    new bootstrap.Modal(document.getElementById('refundModalShow')).show();
}
</script>
@endif
@endsection
