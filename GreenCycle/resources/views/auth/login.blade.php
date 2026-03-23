@extends('layouts.auth', ['title' => 'Login'])

@section('content')
<div class="text-center mb-4">
    <h4 class="fw-bold text-dark">Welcome Back!</h4>
    <p class="text-muted small">Please sign in to continue.</p>
</div>

<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <div class="mb-4">
        <label class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-success"></i></span>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-light border-start-0 ps-0" placeholder="name@example.com" required autofocus>
        </div>
    </div>
    
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label small fw-bold text-muted text-uppercase mb-0">Password</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-success text-decoration-none fw-bold">Forgot password?</a>
            @endif
        </div>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-success"></i></span>
            <input type="password" name="password" class="form-control bg-light border-start-0 ps-0" placeholder="••••••••" required>
        </div>
    </div>
    
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" value="1" id="rememberCheck">
        <label class="form-check-label small text-muted" for="rememberCheck">Remember me on this device</label>
    </div>
    
    <button class="btn btn-auth w-100 shadow-sm" type="submit">
        Sign In <i class="bi bi-arrow-right-short ms-1"></i>
    </button>
</form>

<div class="mt-4 text-center border-top pt-3">
    <p class="small text-muted mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Create Account</a></p>
</div>
@endsection
