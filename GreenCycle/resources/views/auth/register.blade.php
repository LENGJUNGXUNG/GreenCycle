@extends('layouts.auth', ['title' => 'Register'])

@section('content')
<div class="text-centerVP mb-4">
    <h4 class="fw-bold text-dark text-center">Join GreenCycle</h4>
    <p class="text-muted small text-center mb-0">Create your account to start recycling.</p>
</div>

<form method="POST" action="{{ route('register.store') }}">
    @csrf
    <div class="row g-3">
        <!-- Name -->
        <div class="col-12">
            <label class="form-label small fw-bold text-muted text-uppercase">Full Name</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-success"></i></span>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-light border-start-0 ps-0" placeholder="John Doe" required>
            </div>
        </div>

        <!-- Email -->
        <div class="col-12">
            <label class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-success"></i></span>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-light border-start-0 ps-0" placeholder="name@example.com" required>
            </div>
        </div>

        <!-- Password -->
        <div class="col-12 col-md-6">
            <label class="form-label small fw-bold text-muted text-uppercase">Password</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-success"></i></span>
                <input type="password" name="password" class="form-control bg-light border-start-0 ps-0" placeholder="••••••••" required>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <label class="form-label small fw-bold text-muted text-uppercase">Confirm</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-check2-circle text-success"></i></span>
                <input type="password" name="password_confirmation" class="form-control bg-light border-start-0 ps-0" placeholder="••••••••" required>
            </div>
        </div>

        <!-- Phone -->
        <div class="col-12">
            <label class="form-label small fw-bold text-muted text-uppercase">Phone Number</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone text-success"></i></span>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control bg-light border-start-0 ps-0" placeholder="+1 234 567 890" required>
            </div>
        </div>

        <!-- Address -->
        <div class="col-12">
            <label class="form-label small fw-bold text-muted text-uppercase">Address</label>
            <textarea name="address" class="form-control bg-light" rows="2" placeholder="Start typing your address..." required>{{ old('address') }}</textarea>
        </div>

        <!-- Zone -->
        <div class="col-12">
            <label class="form-label small fw-bold text-muted text-uppercase">Collection Zone</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt text-success"></i></span>
                <select name="zone_id" class="form-select bg-light border-start-0 ps-0" required>
                    <option value="" selected disabled>Select your local zone...</option>
                    @foreach($zones as $zone)
                        <option value="{{ $zone->id }}" @selected(old('zone_id') == $zone->id)>{{ $zone->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-text small mt-1"><i class="bi bi-info-circle me-1"></i> Determines your pickup schedule.</div>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-auth w-100 shadow-sm py-2" type="submit">
            Create Account <i class="bi bi-arrow-right-short ms-1"></i>
        </button>
    </div>
</form>

<div class="mt-4 text-center border-top pt-3">
    <p class="small text-muted mb-0">Already have an account? <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Sign In</a></p>
</div>
@endsection
