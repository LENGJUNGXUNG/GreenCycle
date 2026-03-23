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
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requests as $request)
                    <tr>
                        <td class="ps-4 fw-semibold text-dark">{{ $request->user?->name ?? 'Unknown User' }}</td>
                        <td>{{ ucfirst($request->waste_type) }}</td>
                        <td class="fw-bold">{{ number_format($request->estimated_weight, 2) }} kg</td>
                        <td class="text-muted">{{ $request->pickup_date->format('M d, Y') }}</td>
                        <td>
                            @if($request->status === 'pending')
                                <span class="badge bg-warning text-dark border border-warning rounded-pill px-3">Pending</span>
                            @elseif($request->status === 'approved')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-3">Approved</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Collected</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end flex-wrap gap-2">
                                @if($request->status === 'pending')
                                    <form method="POST" action="{{ route('admin.pickups.approve', $request) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-light text-primary fw-bold border" type="submit">Approve Route</button>
                                    </form>
                                @endif

                                @if($request->status !== 'collected')
                                    <form method="POST" action="{{ route('admin.pickups.collect', $request) }}" class="d-flex gap-2 align-items-center">
                                        @csrf
                                        <input type="number" step="0.1" min="0.1" name="collected_weight" value="{{ $request->estimated_weight }}" class="form-control form-control-sm border-0 bg-light" style="max-width:90px" placeholder="kg" required>
                                        <button class="btn btn-sm btn-success fw-bold px-3 shadow-sm" type="submit">Complete</button>
                                    </form>
                                @endif
                                @if($request->status === 'collected')
                                    <span class="text-muted small fst-italic"><i class="bi bi-check-circle-fill text-success"></i> Finished</span>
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
@endsection
