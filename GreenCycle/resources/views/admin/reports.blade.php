@extends('layouts.app', ['title' => 'System Reports'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Analytics & Reports</h3>
        <p class="text-muted mb-0">Filter and view granular data on collections and points.</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4 bg-white">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-funnel text-primary me-2"></i>Filter Reports</h6>
        <form method="GET" action="{{ route('admin.reports') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted">Zone</label>
                <select class="form-select border-0 bg-light" name="zone_id">
                    <option value="">All Zones</option>
                    @foreach($zones as $zone)
                        <option value="{{ $zone->id }}" @selected(($filters['zone_id'] ?? null) == $zone->id)>{{ $zone->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted">Start Date</label>
                <input type="date" class="form-control border-0 bg-light" name="start_date" value="{{ $filters['start_date'] ?? '' }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted">End Date</label>
                <input type="date" class="form-control border-0 bg-light" name="end_date" value="{{ $filters['end_date'] ?? '' }}">
            </div>
            <div class="col-12 col-md-3">
                <button class="btn btn-primary w-100 fw-bold shadow-sm" type="submit"><i class="bi bi-search me-2"></i> Generate Report</button>
            </div>
        </form>
    </div>
</div>

<!-- Aggregated Totals -->
<div class="row g-4 mb-5">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm stat-card h-100 bg-white">
            <div class="card-body p-4 text-center">
                <div class="d-inline-flex bg-success bg-opacity-10 text-success p-3 rounded-circle mb-3">
                    <i class="bi bi-box-seam fs-3"></i>
                </div>
                <h4 class="fw-bolder text-dark mb-1">{{ number_format($totalWeight, 2) }} kg</h4>
                <div class="text-muted fw-bold text-uppercase small">Filtered Weight</div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm stat-card h-100 bg-white">
            <div class="card-body p-4 text-center">
                <div class="d-inline-flex bg-info bg-opacity-10 text-info p-3 rounded-circle mb-3">
                    <i class="bi bi-truck fs-3"></i>
                </div>
                <h4 class="fw-bolder text-dark mb-1">{{ $totalCollections }}</h4>
                <div class="text-muted fw-bold text-uppercase small">Total Pickups</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm stat-card h-100 bg-white">
            <div class="card-body p-4 text-center">
                <div class="d-inline-flex bg-warning bg-opacity-10 text-warning p-3 rounded-circle mb-3">
                    <i class="bi bi-star-fill fs-3"></i>
                </div>
                <h4 class="fw-bolder text-dark mb-1">{{ number_format($totalPoints) }} pts</h4>
                <div class="text-muted fw-bold text-uppercase small">Points Distributed</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-table text-secondary me-2"></i> Collection History</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>User</th>
                        <th>Zone</th>
                        <th>Waste Type</th>
                        <th>Driver</th>
                        <th class="text-end pe-4">Weight</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td class="ps-4 text-muted">{{ $row->pickup_date->format('M d, Y') }}</td>
                        <td class="fw-semibold text-dark">{{ $row->user?->name }}</td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill">{{ $row->user?->zone?->name ?? 'Unknown' }}</span>
                        </td>
                        <td>{{ ucfirst($row->waste_type) }}</td>
                        <td>{{ $row->staff?->name ?? $row->collection?->staff?->name ?? 'Unknown' }}</td>
                        <td class="text-end pe-4 fw-bold text-success">{{ number_format($row->estimated_weight, 2) }} kg</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard-x fs-2 d-block mb-2"></i>
                            No collection records found for the selected dates/zone.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
