@extends('layouts.app', ['title' => 'Request Pickup'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Request Pickup</h3>
        <p class="text-muted mb-0">Submit your recycling pickup request.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('resident.submit.store') }}" class="row g-3">
                    @csrf

                    <div class="col-12">
                        <label for="waste_type" class="form-label fw-bold text-muted small text-uppercase">Waste Type</label>
                        <select name="waste_type" id="waste_type" class="form-select" required>
                            <option value="" disabled @selected(!old('waste_type'))>Select waste type</option>
                            @foreach(['Plastic', 'Paper', 'Metal', 'Glass', 'E-Waste'] as $type)
                                <option value="{{ $type }}" @selected(old('waste_type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="estimated_weight" class="form-label fw-bold text-muted small text-uppercase">Estimated Weight (kg)</label>
                        <input type="number" step="0.1" min="0.1" id="estimated_weight" name="estimated_weight" value="{{ old('estimated_weight') }}" class="form-control" placeholder="e.g. 5.0" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="pickup_date" class="form-label fw-bold text-muted small text-uppercase">Pickup Date</label>
                        <input type="date" id="pickup_date" name="pickup_date" min="{{ now()->toDateString() }}" value="{{ old('pickup_date') }}" class="form-control" required>
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-success fw-bold px-4">
                            <i class="bi bi-check-circle me-1"></i> Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-success me-2"></i>Guidelines</h5>
                <ul class="text-muted small mb-0 ps-3" style="line-height: 1.8;">
                    <li>Separate different waste types before pickup.</li>
                    <li>Provide a realistic weight estimate.</li>
                    <li>Only future dates are accepted.</li>
                    <li>Pending requests can be cancelled from history page.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
