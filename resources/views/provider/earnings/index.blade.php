@extends('provider.layouts.provider')

@section('title', 'Earnings Overview')

@section('content')
<!-- Stats Row -->
<div class="row mb-4">
    @php
        $stats = [
            ['label' => 'Total Earnings', 'value' => \App\Helpers\CurrencyHelper::formatINR($totalEarnings), 'icon' => 'fa-indian-rupee-sign', 'color' => 'success'],
            ['label' => 'This Month', 'value' => \App\Helpers\CurrencyHelper::formatINR($thisMonthTotal), 'icon' => 'fa-calendar-alt', 'color' => 'primary'],
            ['label' => 'This Week', 'value' => \App\Helpers\CurrencyHelper::formatINR($thisWeekTotal), 'icon' => 'fa-calendar-week', 'color' => 'info'],
            ['label' => 'Today', 'value' => \App\Helpers\CurrencyHelper::formatINR($todayTotal), 'icon' => 'fa-sun', 'color' => 'warning'],
            ['label' => 'Pending Amount', 'value' => \App\Helpers\CurrencyHelper::formatINR($pendingAmount), 'icon' => 'fa-clock', 'color' => 'secondary'],
            ['label' => 'Avg. Per Job', 'value' => \App\Helpers\CurrencyHelper::formatINR($averagePerJob), 'icon' => 'fa-chart-line', 'color' => 'dark'],
        ];
    @endphp
    @foreach($stats as $stat)
        <div class="col-md-4 col-xl-2 mb-3">
            <div class="card stat-card text-center h-100 shadow-sm">
                <div class="card-body py-3">
                    <div class="stat-icon bg-{{ $stat['color'] }} bg-opacity-10 text-{{ $stat['color'] }} mx-auto mb-2">
                        <i class="fas {{ $stat['icon'] }}"></i>
                    </div>
                    <h5 class="mb-0 fw-bold">{{ $stat['value'] }}</h5>
                    <small class="text-muted">{{ $stat['label'] }}</small>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Recent Earnings -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Earnings</h5>
                <a href="{{ route('provider.earnings.history') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Booking ID</th>
                            <th>Service</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th class="text-end pe-3">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEarnings as $earning)
                            <tr>
                                <td class="ps-3 text-primary fw-bold">#{{ $earning->id }}</td>
                                <td>{{ $earning->serviceRequest->title ?? 'Service' }}</td>
                                <td>{{ $earning->customer->name }}</td>
                                <td>{{ $earning->booking_date->format('M d, Y') }}</td>
                                <td class="text-end pe-3 text-success fw-bold">{{ $earning->formatted_total_amount }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No earnings yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Request Payout Card -->
        <div class="card shadow-sm mb-4 border-success">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0"><i class="fas fa-hand-holding-usd me-2"></i>Request Payout</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('provider.earnings.payout') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (Min ₹500)</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" min="500" step="1" value="{{ old('amount') }}" required>
                        </div>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="payout_method" class="form-label">Payout Method</label>
                        <select name="payout_method" id="payout_method" class="form-select @error('payout_method') is-invalid @enderror" required>
                            <option value="Bank">Bank Transfer</option>
                            <option value="UPI">UPI</option>
                        </select>
                        @error('payout_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-success w-100">Request Payout</button>
                </form>
            </div>
        </div>

        <!-- Payout History -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Payout History</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($payoutHistory as $payout)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-3">
                            <div>
                                <div class="fw-bold">{{ \App\Helpers\CurrencyHelper::formatINR($payout->amount) }} <small class="text-muted">via {{ $payout->payout_method }}</small></div>
                                <small class="text-muted">{{ $payout->created_at->format('M d, Y') }}</small>
                            </div>
                            @php
                                $badgeClass = match($payout->status) {
                                    'processed' => 'bg-success',
                                    'rejected' => 'bg-danger',
                                    default => 'bg-warning text-dark'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($payout->status) }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center py-4">No payout requests yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
