@extends('layouts.app', ['title' => 'Dashboard Overview'])

@section('content')
@php
    $nextMilestone = ceil(($totalPoints + 1) / 500) * 500;
    $percentage = min(100, ($totalPoints / max($nextMilestone, 1)) * 100);
    $circumference = 2 * pi() * 45; // r=45
    $dashOffset = $circumference - ($percentage / 100 * $circumference);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Welcome back, {{ auth()->user()->name }}! </h3>
        <p class="text-muted mb-0">Here is your recycling activity and environmental impact.</p>
    </div>
    <div class="d-none d-md-block">
        <a href="{{ route('resident.submit') }}" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm hover-lift">
            <i class="bi bi-plus-circle me-1"></i> New Pickup
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-5">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm stat-card h-100 bg-white">
            <div class="card-body p-4 text-center d-flex flex-column align-items-center justify-content-center">
                <div class="d-inline-flex bg-success bg-opacity-10 text-success p-3 rounded-circle mb-3 animate__animated animate__bounceIn">
                    <i class="bi bi-trash fs-2"></i>
                </div>
                <h6 class="text-muted fw-bold text-uppercase small mb-2">Total Recycled</h6>
                <h2 class="fw-bolder text-dark mb-0 display-6">{{ number_format($totalWeight, 2) }} <span class="fs-5 text-muted fw-normal">kg</span></h2>
                <div class="mt-2 text-success small fw-bold">
                    <i class="bi bi-arrow-up-right me-1"></i> Great job!
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm stat-card h-100 bg-white overflow-hidden">
            <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center position-relative">
                <h6 class="text-muted fw-bold text-uppercase small mb-3">Progress to Reward</h6>
                
                <!-- Circular Progress -->
                <div class="position-relative d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                    <svg width="120" height="120" class="transform-rotate-negative-90">
                        <circle cx="60" cy="60" r="45" stroke="#e9ecef" stroke-width="8" fill="none"></circle>
                        <circle cx="60" cy="60" r="45" stroke="#ffc107" stroke-width="8" fill="none"
                            stroke-dasharray="{{ $circumference }}"
                            stroke-dashoffset="{{ $dashOffset }}"
                            stroke-linecap="round"
                            style="transition: stroke-dashoffset 1s ease-in-out;"></circle>
                    </svg>
                    <div class="position-absolute text-center">
                        <div class="h4 fw-bolder mb-0 text-dark">{{ number_format($totalPoints) }}</div>
                        <div class="small text-muted" style="font-size: 0.65rem;">PTS</div>
                    </div>
                </div>

                <div class="mt-3 text-center">
                    <span class="badge bg-warning text-dark border border-warning rounded-pill px-2 py-1 small mb-2">
                        Next: {{ $nextMilestone }} pts
                    </span>
                    <div>
                        <a href="{{ route('resident.points') }}" class="text-decoration-none small fw-bold text-primary stretched-link">
                            Redeem Rewards <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm stat-card h-100 bg-white">
            <div class="card-body p-4 text-center d-flex flex-column align-items-center justify-content-center">
                <div class="d-inline-flex bg-info bg-opacity-10 text-info p-3 rounded-circle mb-3 animate__animated animate__bounceIn animate__delay-1s">
                    <i class="bi bi-cloud-haze2 fs-2"></i>
                </div>
                <h6 class="text-muted fw-bold text-uppercase small mb-2">CO₂ Prevention</h6>
                <h2 class="fw-bolder text-dark mb-0 display-6">{{ number_format($co2Saved, 2) }} <span class="fs-5 text-muted fw-normal">kg</span></h2>
                <div class="mt-2 text-info small fw-bold">
                    <i class="bi bi-tree-fill me-1"></i> Saving the planet
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-bar-chart-line text-success me-2"></i> Monthly Recycling Activity</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="residentBar" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-pie-chart text-primary me-2"></i> Waste Breakdown</h5>
            </div>
            <div class="card-body p-4 d-flex align-items-center justify-content-center position-relative">
                 <div style="width: 100%; height: 250px;">
                    <canvas id="residentPie"></canvas>
                 </div>
            </div>
        </div>
    </div>
</div>

<!-- Confetti Trigger Check -->
@if(isset($requestCount) && $requestCount > 0 && $requestCount % 10 === 0 && session('success')) 
<div id="confetti-trigger" data-active="true"></div>
@endif

<style>
    .transform-rotate-negative-90 { transform: rotate(-90deg); }
    .hover-lift { transition: transform 0.2s; }
    .hover-lift:hover { transform: translateY(-3px); }
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    // Confetti Effect
    if (document.getElementById('confetti-trigger')) {
        var duration = 3 * 1000;
        var animationEnd = Date.now() + duration;
        var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

        function randomInRange(min, max) {
            return Math.random() * (max - min) + min;
        }

        var interval = setInterval(function() {
            var timeLeft = animationEnd - Date.now();

            if (timeLeft <= 0) {
                return clearInterval(interval);
            }

            var particleCount = 50 * (timeLeft / duration);
            confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
            confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
        }, 250);
    }

    // Chart Configuration
    Chart.defaults.font.family = "'Nunito', sans-serif";
    Chart.defaults.color = '#6c757d';
    
    // Bar Chart
    const ctxBar = document.getElementById('residentBar').getContext('2d');
    
    // Create gradient for bar chart
    let gradientBar = ctxBar.createLinearGradient(0, 0, 0, 400);
    gradientBar.addColorStop(0, 'rgba(25, 135, 84, 0.8)');
    gradientBar.addColorStop(1, 'rgba(25, 135, 84, 0.2)');

    new Chart(ctxBar, {
        type: 'bar',
        data: { 
            labels: @json($monthLabels), 
            datasets: [{ 
                label: 'Recycled Weight (kg)', 
                data: @json($monthValues), 
                backgroundColor: gradientBar,
                borderColor: '#198754',
                borderWidth: 1,
                borderRadius: 4,
                barPercentage: 0.5
            }] 
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#343a40', padding: 10, cornerRadius: 8 }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [2, 4], color: '#e9ecef' } },
                x: { grid: { display: false } }
            }
        }
    });

    // Pie Chart
    new Chart(document.getElementById('residentPie'), {
        type: 'doughnut',
        data: { 
            labels: @json($wasteLabels), 
            datasets: [{ 
                data: @json($wasteValues), 
                backgroundColor: ['#198754', '#0dcaf0', '#ffc107', '#6f42c1', '#fd7e14'],
                borderWidth: 0,
                hoverOffset: 4
            }] 
        },
        options: {
            responsive: true,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });
</script>
@endpush
