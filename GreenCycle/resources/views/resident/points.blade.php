@extends('layouts.app', ['title' => 'Rewards'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Rewards & Points</h3>
        <p class="text-muted mb-0">Redeem your points for eco-friendly rewards.</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <div class="text-muted small text-uppercase fw-bold">Available Balance</div>
            <div class="display-6 fw-bolder text-success mb-0">{{ number_format($totalPoints) }} <span class="fs-5 text-muted">pts</span></div>
        </div>
        <div class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
            <i class="bi bi-stars me-1"></i> Keep recycling to unlock more rewards
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    @foreach($rewards as $key => $reward)
        @php
            $canRedeem = $totalPoints >= $reward['cost'];
        @endphp
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3">
                            <i class="bi {{ $reward['icon'] }} fs-4"></i>
                        </div>
                        <span class="badge {{ $canRedeem ? 'bg-success bg-opacity-10 text-success border border-success' : 'bg-secondary bg-opacity-10 text-secondary border border-secondary' }} rounded-pill px-3">
                            {{ number_format($reward['cost']) }} pts
                        </span>
                    </div>

                    <h6 class="fw-bold text-dark mb-2">{{ $reward['name'] }}</h6>
                    <p class="text-muted small mb-4">Redeem points for this reward item.</p>

                    <form method="POST" action="{{ route('resident.points.redeem') }}" class="mt-auto">
                        @csrf
                        <input type="hidden" name="reward_key" value="{{ $key }}">
                        <button type="submit" class="btn w-100 fw-bold {{ $canRedeem ? 'btn-success' : 'btn-light text-muted border' }}" {{ $canRedeem ? '' : 'disabled' }}>
                            {{ $canRedeem ? 'Redeem Now' : 'Not Enough Points' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 py-3 ps-4">
        <h5 class="fw-bold mb-0"><i class="bi bi-clock-history text-secondary me-2"></i> Points History</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Transaction Details</th>
                        <th class="text-end pe-4">Amount</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($points as $entry)
                    <tr>
                        <td class="ps-4 text-muted">{{ $entry->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $entry->description ?? 'Points transaction' }}</td>
                        <td class="text-end pe-4 fw-bold {{ $entry->points >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $entry->points >= 0 ? '+' : '' }}{{ number_format($entry->points) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No points history yet. Start recycling to earn points!
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
