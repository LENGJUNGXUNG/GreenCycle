@extends('layouts.app', ['title' => 'Staff Dashboard'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Staff Operations Dashboard</h3>
        <p class="text-muted mb-0">Track your assigned requests and complete field collections.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted fw-bold text-uppercase small mb-2">Assigned</h6>
                <h2 class="fw-bolder mb-0">{{ $assignedCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted fw-bold text-uppercase small mb-2">Awaiting Collection</h6>
                <h2 class="fw-bolder mb-0 text-primary">{{ $pendingCollectionCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted fw-bold text-uppercase small mb-2">Completed</h6>
                <h2 class="fw-bolder mb-0 text-success">{{ $completedCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted fw-bold text-uppercase small mb-2">Total Collected</h6>
                <h2 class="fw-bolder mb-0">{{ number_format($totalCollectedWeight, 2) }} <span class="fs-6 text-muted">kg</span></h2>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="bi bi-truck text-success me-2"></i>Recent Assigned Requests</h5>
        <a href="{{ route('staff.pickups') }}" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">Open Work Queue</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Resident</th>
                        <th>Waste Type</th>
                        <th>Weight</th>
                        <th>Pickup Date</th>
                        <th class="pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($recentRequests as $request)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $request->user?->name ?? 'Unknown User' }}</td>
                        <td>{{ ucfirst($request->waste_type) }}</td>
                        <td>{{ number_format($request->estimated_weight, 2) }} kg</td>
                        <td>{{ $request->pickup_date->format('M d, Y') }}</td>
                        <td class="pe-4">
                            @if($request->status === 'approved')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-3">Approved</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Collected</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No assigned requests yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
