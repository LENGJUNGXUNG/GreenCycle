@extends('layouts.app', ['title' => 'Rewards'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Reward Points</h3>
        <p class="text-muted mb-0">Turn your recycling efforts into exclusive rewards.</p>
    </div>
</div>

<div class="row mb-5 g-4 align-items-stretch">
    <!-- Points Tracker -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white h-100 rounded-4" style="background: linear-gradient(135deg, #198754 0%, #146c43 100%);">
            <div class="card-body p-4 d-flex flex-column justify-content-center py-5">
                <div class="text-center">
                    <h6 class="text-uppercase fw-bold text-success-emphasis mb-2 opacity-75">Your Balance</h6>
                    <h1 class="display-3 fw-bolder mb-0">{{ number_format($totalPoints) }}</h1>
                    <p class="mb-0 mt-2 opacity-75">Available Points</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Rewards Store -->
    <div class="col-12 col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold"><i class="bi bi-shop text-success me-2"></i> Reward Store</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    @foreach($rewards as $key => $reward)
                    <div class="col-12 col-sm-6">
                        <div class="border rounded-3 p-3 position-relative overflow-hidden reward-card bg-light h-100 d-flex flex-column">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success bg-opacity-10 text-success p-2 rounded me-3 fs-4">
                                    <i class="bi {{ $reward['icon'] }}"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark lh-sm">{{ $reward['name'] }}</div>
                                    <div class="text-muted small fw-semibold mt-1">{{ number_format($reward['cost']) }} Points</div>
                                </div>
                            </div>
                            <div class="mt-auto">
                                @if($totalPoints >= $reward['cost'])
                                    <form method="POST" action="{{ route('resident.points.redeem') }}">
                                        @csrf
                                        <input type="hidden" name="reward_key" value="{{ $key }}">
                                        <button class="btn btn-success w-100 btn-sm fw-bold shadow-sm" type="submit">Redeem Now</button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary w-100 btn-sm fw-bold border-0 bg-secondary bg-opacity-10 text-secondary" disabled>Not Enough Points</button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold mb-0"><i class="bi bi-gift text-primary me-2"></i> My Claimed Rewards</h5>
            </div>
            <div class="card-body p-4 pt-2">
                @php
                    $claimedRewards = $points->where('points', '<', 0);
                @endphp

                @if($claimedRewards->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-box2-heart fs-2 d-block mb-2 text-light"></i>
                        You haven't claimed any rewards yet. Spend your points above!
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($claimedRewards as $claim)
                        <div class="col-12 col-md-4 col-lg-3">
                            <div class="border border-primary border-opacity-25 rounded-3 p-3 bg-primary bg-opacity-10 h-100 position-relative">
                                <div class="position-absolute top-0 end-0 p-2">
                                    <i class="bi bi-check-circle-fill text-primary"></i>
                                </div>
                                <div class="fw-bold text-dark lh-sm pe-4 mb-2">{{ str_replace('Redeemed: ', '', $claim->description) }}</div>
                                <span class="badge bg-white text-dark border shadow-sm">Claimed: {{ $claim->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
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
                @forelse($points as $item)
                    <tr>
                        <td class="ps-4 text-muted">{{ $item->created_at->format('d M Y') }} <span class="small opacity-50 ms-1">{{ $item->created_at->format('H:i') }}</span></td>
                        <td class="fw-semibold text-dark">{{ $item->description ?? 'Recycling reward' }}</td>
                        <td class="text-end pe-4 fw-bold {{ $item->points > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $item->points > 0 ? '+' : '' }}{{ $item->points }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard-x fs-2 d-block mb-2 text-light"></i>
                            No points history yet. Start recycling to earn points!
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.reward-card { transition: all 0.2s ease-in-out; border-color: #dee2e6 !important; }
.reward-card:hover { border-color: #198754 !important; background-color: #fff !important; transform: translateY(-3px); box-shadow: 0 0.25rem 0.5rem rgba(0,0,0,0.05); }
</style>
@endsection
