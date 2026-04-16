@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Payment Transactions</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.payments.export', 'csv') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-file-csv me-1"></i> CSV</a>
                <a href="{{ route('admin.payments.export', 'pdf') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-file-pdf me-1"></i> PDF</a>
                <a href="{{ route('admin.payments.export', 'excel') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-file-excel me-1"></i> Excel</a>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.location.reload()">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
        </div>
    </div>

    {{-- Statistics Cards (INR) --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold opacity-75">Total Revenue</div>
                    <div class="h3 mb-0">{{ \App\Helpers\CurrencyHelper::formatINR($stats['total_revenue']) }}</div>
                    <div class="small mt-1 opacity-75">All completed payments</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-success text-white">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold opacity-75">This Month</div>
                    <div class="h3 mb-0">{{ \App\Helpers\CurrencyHelper::formatINR($stats['monthly_revenue']) }}</div>
                    <div class="small mt-1 opacity-75">Revenue for Current Month</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted mb-1 text-uppercase fw-bold">Today's Revenue</div>
                    <div class="h4 mb-0 text-primary">{{ \App\Helpers\CurrencyHelper::formatINR($stats['today_revenue']) }}</div>
                    <div class="small text-success mt-1"><i class="fas fa-chart-line me-1"></i>Daily Summary</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted mb-1 text-uppercase fw-bold">Refunded Total</div>
                    <div class="h4 mb-0 text-secondary">{{ \App\Helpers\CurrencyHelper::formatINR($stats['refunded_amount']) }}</div>
                    <div class="small text-muted mt-1">{{ $stats['refunded_count'] }} Transactions</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small fw-bold">COMPLETED</div>
                        <div class="h5 mb-0 text-success">{{ $stats['completed_count'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small fw-bold">PENDING</div>
                        <div class="h5 mb-0 text-warning">{{ $stats['pending_count'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small fw-bold">FAILED</div>
                        <div class="h5 mb-0 text-danger">{{ $stats['failed_count'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.payments.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted text-uppercase fw-bold">Search</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Tx ID, Booking, customer..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted text-uppercase fw-bold">Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all">All Statuses</option>
                        <option value="pending"    @selected(request('status') === 'pending')>Pending</option>
                        <option value="processing" @selected(request('status') === 'processing')>Processing</option>
                        <option value="completed"  @selected(request('status') === 'completed')>Completed</option>
                        <option value="failed"     @selected(request('status') === 'failed')>Failed</option>
                        <option value="refunded"   @selected(request('status') === 'refunded')>Refunded</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted text-uppercase fw-bold">Method</label>
                    <select name="method" class="form-select" onchange="this.form.submit()">
                        <option value="all">All Methods</option>
                        <option value="card"       @selected(request('method') === 'card')>Card</option>
                        <option value="upi"        @selected(request('method') === 'upi')>UPI</option>
                        <option value="netbanking" @selected(request('method') === 'netbanking')>Netbanking</option>
                        <option value="wallet"     @selected(request('method') === 'wallet')>Wallet</option>
                        <option value="cash"       @selected(request('method') === 'cash')>Cash</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted text-uppercase fw-bold">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted text-uppercase fw-bold">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted text-uppercase fw-bold">Min Amount (₹)</label>
                    <input type="number" name="min_amount" class="form-control" value="{{ request('min_amount') }}" placeholder="0" onchange="this.form.submit()">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted text-uppercase fw-bold">Max Amount (₹)</label>
                    <input type="number" name="max_amount" class="form-control" value="{{ request('max_amount') }}" placeholder="100000" onchange="this.form.submit()">
                </div>
                @if(request()->hasAny(['search', 'status', 'method', 'from_date', 'to_date', 'min_amount', 'max_amount']))
                <div class="col-12 mt-2">
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-light border">
                        <i class="fas fa-times me-1 text-danger"></i> Reset Filters
                    </a>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4">Transaction ID</th>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Provider</th>
                            <th>Amount (₹)</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td class="px-4 fw-bold small text-primary">{{ $payment->transaction_id }}</td>
                            <td><a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="text-decoration-none text-dark fw-semibold">#{{ $payment->booking_id }}</a></td>
                            <td>
                                <div>{{ $payment->customer->name }}</div>
                                <small class="text-muted text-truncate d-inline-block" style="max-width: 150px;">{{ $payment->customer->email }}</small>
                            </td>
                            <td>
                                <div>{{ $payment->provider->name }}</div>
                                <small class="text-muted">{{ $payment->provider->company_name ?? 'Individual' }}</small>
                            </td>
                            <td class="fw-bold">{{ $payment->formatted_amount }}</td>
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
                                <span class="badge bg-{{ $badge[0] }} {{ $badge[0] === 'warning' || $badge[0] === 'info' ? 'text-dark' : '' }}">
                                    <i class="fas {{ $badge[1] }} me-1"></i>{{ $badge[2] }}
                                </span>
                            </td>
                            <td class="small">{{ $payment->payment_date ? $payment->payment_date->format('M d, Y H:i') : $payment->created_at->format('M d, Y H:i') }}</td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($payment->status === 'completed' && ($payment->refund_amount ?? 0) < $payment->amount)
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                        onclick="openRefundModal({{ $payment->id }}, {{ $payment->amount }}, '{{ $payment->transaction_id }}', {{ $payment->refund_amount ?? 0 }})" title="Refund">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-money-bill-wave fa-2x mb-2 d-block"></i> No payments found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($payments->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Refund Modal --}}
<div class="modal fade" id="refundModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-undo me-2"></i>Process Refund (₹)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="refundForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-3">Transaction: <strong id="refundTxID"></strong></p>
                    <div class="bg-light p-2 mb-3 rounded small">
                        <div class="d-flex justify-content-between"><span>Original Amount:</span> <span id="refundOrigLabel"></span></div>
                        <div class="d-flex justify-content-between text-danger"><span>Already Refunded:</span> <span id="refundDoneLabel"></span></div>
                        <div class="d-flex justify-content-between fw-bold border-top mt-1 pt-1"><span>Remaining Balance:</span> <span id="refundLimitLabel"></span></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Refund Amount (₹) *</label>
                        <input type="number" name="refund_amount" id="refundMaxAmount" class="form-control form-control-lg" step="0.01" required>
                        <div class="form-text small">Enter amount in Indian Rupees (₹)</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Refund Reason *</label>
                        <textarea name="refund_reason" class="form-control" rows="3" required placeholder="Describe why this refund is being processed..."></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="process_refund" name="process_refund" value="1" checked>
                        <label class="form-check-label" for="process_refund">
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
function openRefundModal(id, amount, txid, alreadyRefunded) {
    const remaining = (amount - alreadyRefunded).toFixed(2);
    const form = document.getElementById('refundForm');
    form.action = `/admin/payments/${id}/refund`;
    document.getElementById('refundTxID').textContent = txid;
    document.getElementById('refundMaxAmount').value = remaining;
    document.getElementById('refundMaxAmount').max = remaining;
    
    document.getElementById('refundOrigLabel').textContent = '₹' + amount.toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('refundDoneLabel').textContent = '₹' + alreadyRefunded.toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('refundLimitLabel').textContent = '₹' + parseFloat(remaining).toLocaleString('en-IN', {minimumFractionDigits: 2});
    
    new bootstrap.Modal(document.getElementById('refundModal')).show();
}
</script>
@endsection
