@extends('layouts.app', ['title' => 'User Management'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Manage Users</h3>
        <p class="text-muted mb-0">View, update, or remove users across the platform.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
        <h5 class="fw-bold"><i class="bi bi-people-fill text-success me-2"></i> All Registered Users</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Zone</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" class="rounded-circle" width="40" height="40" alt="Profile">
                                <div>
                                    <div class="fw-bold text-dark">{{ $user->name }}</div>
                                    <div class="small text-muted">ID: #{{ $user->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3">Admin</span>
                            @elseif($user->role === 'staff')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-3">Staff</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Resident</span>
                            @endif
                        </td>
                        <td>
                            @if($user->zone)
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3"><i class="bi bi-geo-alt-fill me-1"></i> {{ $user->zone->name }}</span>
                            @else
                                <span class="text-muted small fst-italic">Not assigned</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-primary fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#editUser{{ $user->id }}">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Inline Edit Form (Hidden by default) -->
                    <tr class="collapse bg-light" id="editUser{{ $user->id }}">
                        <td colspan="5" class="p-4 border-bottom shadow-inner">
                            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-gear me-2"></i>Edit Settings for {{ $user->name }}</h6>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="d-flex flex-wrap align-items-center gap-3 flex-grow-1">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label class="small text-muted fw-bold mb-1">Name</label>
                                        <input class="form-control" name="name" value="{{ $user->name }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="small text-muted fw-bold mb-1">Email</label>
                                        <input class="form-control" type="email" name="email" value="{{ $user->email }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="small text-muted fw-bold mb-1">Role</label>
                                        <select class="form-select" name="role" required>
                                            @foreach(['resident', 'staff', 'admin'] as $role)
                                                <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="small text-muted fw-bold mb-1">Zone</label>
                                        <select class="form-select" name="zone_id">
                                            <option value="">No zone</option>
                                            @foreach($zones as $zone)
                                                <option value="{{ $zone->id }}" @selected($user->zone_id === $zone->id)>{{ $zone->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group mt-auto">
                                        <button class="btn btn-success fw-bold px-4" style="margin-top: 24px;" type="submit">Save Changes</button>
                                    </div>
                                </form>

                                <!-- Delete Form -->
                                <form method="POST" action="{{ route('admin.users.delete', $user) }}" onsubmit="return confirm('Are you sure you want to completely delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger fw-bold" style="margin-top: 24px;" type="submit"><i class="bi bi-trash3-fill"></i> Delete User</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
