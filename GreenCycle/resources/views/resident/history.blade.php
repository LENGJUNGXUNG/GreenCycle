@extends('layouts.app', ['title' => 'Recycling History'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">My History</h3>
        <p class="text-muted mb-0">Track your past recycling requests and their status.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i> All Requests</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Waste Details</th>
                        <th>Est. Weight</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requests as $request)
                    <tr>
                        <td class="ps-4 text-muted">{{ $request->pickup_date->format('d M Y') }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ ucfirst($request->waste_type) }}</div>
                        </td>
                        <td class="fw-bold">{{ number_format($request->estimated_weight, 2) }} kg</td>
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
                            @if($request->status === 'pending')
                                <form method="POST" action="{{ route('resident.submit.cancel', $request) }}" onsubmit="return confirm('Are you sure you want to cancel this request?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger fw-bold border-0" type="submit">
                                        <i class="bi bi-x-circle me-1"></i> Cancel
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small fst-italic">No actions</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard-x fs-2 d-block mb-2 text-light"></i>
                            No recycling history found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
