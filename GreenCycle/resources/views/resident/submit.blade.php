@extends('layouts.app', ['title' => 'Submit Recycling'])

@section('content')
<div class="row justify-content-center">
    <!-- Form Card -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-success text-white p-4 border-0">
                <h4 class="fw-bold mb-1"><i class="bi bi-truck me-2"></i> Schedule a Pickup</h4>
                <p class="mb-0 text-white-50 small">Fill in the details below to request a collection from your registered zone.</p>
            </div>
            
            <form method="POST" action="{{ route('resident.submit.store') }}">
                @csrf
                <div class="card-body p-4 p-md-5">
                    <div class="row g-4">
                        <!-- Waste Type -->
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Waste Type</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-recycle text-success"></i></span>
                                <select name="waste_type" class="form-select border-start-0 ps-0 bg-light" required>
                                    <option value="" selected disabled>Select material...</option>
                                    @foreach(['Plastic', 'Paper', 'Metal', 'Glass', 'E-Waste'] as $type)
                                        <option value="{{ $type }}" @selected(old('waste_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Estimated Weight -->
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Est. Weight (kg)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-speedometer2 text-success"></i></span>
                                <input type="number" step="0.1" min="0.1" name="estimated_weight" value="{{ old('estimated_weight') }}" class="form-control border-start-0 ps-0 bg-light" placeholder="e.g. 2.5" required>
                            </div>
                        </div>

                        <!-- Pickup Date -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase text-muted">Preferred Date</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar-event text-success"></i></span>
                                <input type="date" min="{{ now()->toDateString() }}" name="pickup_date" value="{{ old('pickup_date') }}" class="form-control border-start-0 ps-0 bg-light" required>
                            </div>
                            <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Pickups are usually processed between 8 AM and 5 PM.</div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light border-0 p-4 text-end">
                    <button class="btn btn-success rounded-pill px-5 fw-bold shadow-sm hover-scale" type="submit">
                        <i class="bi bi-check-lg me-1"></i> Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Info Sidebar -->
    <div class="col-12 col-lg-4 mt-4 mt-lg-0">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4 text-dark">Recycling Guidelines</h5>
                
                <div class="d-flex mb-3">
                    <div class="text-success me-3"><i class="bi bi-check-circle-fill fs-5"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Clean & Dry</h6>
                        <p class="text-muted small mb-0">Ensure all containers are rinsed and free of food residue.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-3">
                    <div class="text-success me-3"><i class="bi bi-check-circle-fill fs-5"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Separate Items</h6>
                        <p class="text-muted small mb-0">Keep different material types in separate bags/boxes.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-3">
                    <div class="text-success me-3"><i class="bi bi-check-circle-fill fs-5"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">No Hazardous Waste</h6>
                        <p class="text-muted small mb-0">Batteries and chemicals require special handling.</p>
                    </div>
                </div>

                <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark small mt-4">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <strong>Note:</strong> Large appliances may require a special bulk pickup request.
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .input-group-text { border-color: #dee2e6; }
    .form-control:focus, .form-select:focus { 
        border-color: #198754; 
        box-shadow: none; 
        background-color: #fff !important;
    }
    .form-control:focus ~ .input-group-text, .form-select:focus ~ .input-group-text {
        background-color: #fff !important;
        border-color: #198754;
    }
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: translateY(-2px); }
</style>
@endsection
