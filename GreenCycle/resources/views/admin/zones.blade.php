@extends('layouts.app', ['title' => 'System Zones'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Zone Configurator</h3>
        <p class="text-muted mb-0">Manage operating districts and associated boundaries.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Add Zone Form -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt text-success me-2"></i>Create New Zone</h6>
                <form method="POST" action="{{ route('admin.zones.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Zone Name</label>
                        <input type="text" class="form-control border-0 bg-light" name="name" placeholder="E.g. North District" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Description</label>
                        <textarea class="form-control border-0 bg-light" name="description" rows="3" placeholder="Optional details..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> Register Zone
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Zones Roster -->
    <div class="col-12 col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-map text-primary me-2"></i> Active Zones</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Zone Information</th>
                                <th>Active Residents</th>
                                <th class="text-end pe-4">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($zones as $zone)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-3 me-3">
                                            <i class="bi bi-map-fill"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $zone->name }}</div>
                                            <div class="small text-muted">{{ $zone->description ?? 'No description provided' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $zone->users->count() ?? 0 }} Users</span>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-light text-primary fw-bold px-3 border" type="button" data-bs-toggle="collapse" data-bs-target="#editZone{{ $zone->id }}">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                            <tr class="collapse bg-light" id="editZone{{ $zone->id }}">
                                <td colspan="3" class="p-4 border-0">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-3 fw-bold text-muted">Modify {{ $zone->name }}</h6>
                                        <!-- Inline Delete -->
                                        <form method="POST" action="{{ route('admin.zones.delete', $zone) }}" onsubmit="return confirm('Are you sure you want to delete this zone?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0 text-decoration-underline"><i class="bi bi-trash"></i> Remove Zone</button>
                                        </form>
                                    </div>
                                    <form method="POST" action="{{ route('admin.zones.update', $zone) }}" class="row g-3">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-12 col-md-5">
                                            <label class="form-label small fw-bold">Update Name</label>
                                            <input type="text" class="form-control" name="name" value="{{ $zone->name }}" required>
                                        </div>
                                        <div class="col-12 col-md-5">
                                            <label class="form-label small fw-bold">Update Details</label>
                                            <input type="text" class="form-control" name="description" value="{{ $zone->description }}">
                                        </div>
                                        <div class="col-12 col-md-2 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100 fw-bold">Save</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <i class="bi bi-geo-alt-fill fs-2 d-block mb-2 text-light"></i>
                                    No zones registered yet. Use the sidebar form to add one.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
