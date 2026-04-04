@extends('layouts.app', ['title' => 'Pickup Management'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Manage Pickups</h3>
        <p class="text-muted mb-0">Approve schedules and process physical collections.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-truck text-success me-2"></i> All Service Requests</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Resident</th>
                        <th>Waste Type</th>
                        <th>Est. Weight</th>
                        <th>Collection Date</th>
                        <th class="text-nowrap" style="width: 130px;">Status</th>
                        <th class="pe-4 text-nowrap" style="width: 260px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requests as $request)
                    <tr>
                        <td class="ps-4 fw-semibold text-dark">{{ $request->user?->name ?? 'Unknown User' }}</td>
                        <td>{{ ucfirst($request->waste_type) }}</td>
                        <td class="fw-bold">{{ number_format($request->estimated_weight, 2) }} kg</td>
                        <td class="text-muted">{{ $request->pickup_date->format('M d, Y') }}</td>
                        <td class="text-nowrap">
                            @if($request->status === 'pending')
                                <span class="badge bg-warning text-dark border border-warning rounded-pill px-3">Pending</span>
                            @elseif($request->status === 'approved')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-3">Approved</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Collected</span>
                            @endif
                        </td>
                        <td class="pe-4">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                @if($request->status === 'pending')
                                    <form method="POST" action="{{ route('admin.pickups.approve', $request) }}" class="d-flex gap-2 align-items-center flex-wrap">
                                        @csrf
                                        <select name="staff_id" class="form-select form-select-sm" style="width: 130px" required>
                                            <option value="" selected disabled>Assign staff</option>
                                            @foreach($staffUsers as $staff)
                                                <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-light text-primary fw-bold border" type="submit">Approve</button>
                                    </form>
                                @elseif($request->status === 'approved')
                                    <span class="text-muted small fst-italic"><i class="bi bi-person-check me-1"></i>Assigned to {{ $request->staff?->name ?? 'staff' }}</span>
                                @else
                                    <span class="text-muted small fst-italic"><i class="bi bi-check-circle-fill text-success"></i> Finished</span>
                                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#pickupDetailModal{{ $request->id }}" title="View details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard-x fs-2 d-block mb-2 text-light"></i>
                            No pickup requests have been submitted yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($requests as $request)
    @if($request->status === 'collected')
        <div class="modal fade" id="pickupDetailModal{{ $request->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold"><i class="bi bi-clipboard-data text-success me-2"></i>Pickup Details #{{ $request->id }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pt-2">
                        <div class="row g-3 small">
                            <div class="col-6">
                                <div class="text-muted">Resident</div>
                                <div class="fw-semibold">{{ $request->user?->name ?? 'Unknown User' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Driver</div>
                                <div class="fw-semibold">{{ $request->collection?->staff?->name ?? $request->staff?->name ?? 'Unknown' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Waste Type</div>
                                <div class="fw-semibold">{{ ucfirst($request->waste_type) }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Estimated Weight</div>
                                <div class="fw-semibold">{{ number_format($request->estimated_weight, 2) }} kg</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Pickup Date</div>
                                <div class="fw-semibold">{{ $request->pickup_date->format('M d, Y') }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Completion Date</div>
                                <div class="fw-semibold">{{ optional($request->collection?->collected_at)->format('M d, Y h:i A') ?? 'Not available' }}</div>
                            </div>
                            <div class="col-12">
                                <div class="text-muted">Collected Weight</div>
                                <div class="fw-semibold">{{ $request->collection ? number_format($request->collection->collected_weight, 2) . ' kg' : 'Not available' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
