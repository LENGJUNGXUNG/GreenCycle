@extends('layouts.app', ['title' => 'Assigned Pickups'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Assigned Pickups</h3>
        <p class="text-muted mb-0">Complete approved pickups assigned to your staff account.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-list-task text-success me-2"></i>My Pickup Queue</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Resident</th>
                        <th>Waste Type</th>
                        <th>Est. Weight</th>
                        <th>Pickup Date</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requests as $request)
                    @php
                        $canCollectToday = !($request->pickup_date && $request->pickup_date->isFuture());
                    @endphp
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $request->user?->name ?? 'Unknown User' }}</td>
                        <td>{{ ucfirst($request->waste_type) }}</td>
                        <td>{{ number_format($request->estimated_weight, 2) }} kg</td>
                        <td>{{ $request->pickup_date->format('M d, Y') }}</td>
                        <td>
                            @if($request->status === 'approved')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-3">Approved</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Collected</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            @if($request->status === 'approved')
                                @if($canCollectToday)
                                    <form method="POST" action="{{ route('staff.pickups.collect', $request) }}" class="d-inline-flex gap-2 align-items-center">
                                        @csrf
                                        <input type="number" step="0.1" min="0.1" name="collected_weight" value="{{ $request->estimated_weight }}" class="form-control form-control-sm border-0 bg-light" style="max-width:90px" placeholder="kg" required>
                                        <button class="btn btn-sm btn-success fw-bold px-3 shadow-sm" type="submit">Mark Collected</button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary fw-bold" type="button" disabled>Not Yet Available</button>
                                    <div class="small text-muted mt-1">Available on {{ $request->pickup_date->format('M d, Y') }}</div>
                                @endif
                            @else
                                <span class="text-muted small fst-italic"><i class="bi bi-check-circle-fill text-success me-1"></i>Done</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No assigned pickups available.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
