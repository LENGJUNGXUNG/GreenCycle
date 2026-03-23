@extends('layouts.app', ['title' => 'Admin Dashboard'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Platform Overview</h3>
        <p class="text-muted mb-0">Monitor system analytics and top recyclers.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Main Growth Chart -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-graph-up text-success me-2"></i> Recycling Growth (12 Months)</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="growthChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Waste Distribution Chart -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-pie-chart text-primary me-2"></i> Waste Mix</h5>
            </div>
            <div class="card-body p-4 d-flex align-items-center justify-content-center">
                <canvas id="wasteChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-map text-info me-2"></i> Zone Comparison</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="zoneChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center justify-content-between">
        <h5 class="fw-bold mb-0"><i class="bi bi-trophy text-warning me-2"></i> Top 10 Recyclers</h5>
        <span class="badge bg-warning text-dark border border-warning rounded-pill">All Time</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 50px;">Rank</th>
                        <th>User</th>
                        <th>Email</th>
                        <th class="text-end pe-4">Total Points</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($leaderboard as $index => $user)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" class="rounded-circle" width="32" height="32" alt="Profile">
                                <span class="fw-semibold text-dark">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td class="text-end pe-4">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                {{ number_format((int)($user->total_points ?? 0)) }} pts
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No leaderboard data available yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    Chart.defaults.font.family = "'Nunito', sans-serif";
    Chart.defaults.color = '#6c757d';

    // Growth Line Chart
    const ctxGrowth = document.getElementById('growthChart').getContext('2d');
    let gradientGrowth = ctxGrowth.createLinearGradient(0, 0, 0, 400);
    gradientGrowth.addColorStop(0, 'rgba(25, 135, 84, 0.4)');
    gradientGrowth.addColorStop(1, 'rgba(25, 135, 84, 0.0)');

    new Chart(ctxGrowth, {
        type: 'line',
        data: { 
            labels: @json($growthLabels), 
            datasets: [{ 
                label: 'Total Collected (kg)', 
                data: @json($growthValues), 
                borderColor: '#198754', 
                backgroundColor: gradientGrowth,
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#198754',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }] 
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [2, 4] } },
                x: { grid: { display: false } }
            }
        }
    });

    // Waste Pie Chart
    new Chart(document.getElementById('wasteChart'), {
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
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } }
        }
    });

    // Zone Bar Chart
    const ctxZone = document.getElementById('zoneChart').getContext('2d');
    let gradientZone = ctxZone.createLinearGradient(0, 0, 0, 400);
    gradientZone.addColorStop(0, 'rgba(13, 110, 253, 0.8)');
    gradientZone.addColorStop(1, 'rgba(13, 110, 253, 0.2)');

    new Chart(ctxZone, {
        type: 'bar',
        data: { 
            labels: @json($zoneLabels), 
            datasets: [{ 
                label: 'Collected kg', 
                data: @json($zoneValues), 
                backgroundColor: gradientZone,
                borderColor: '#0d6efd',
                borderWidth: 1,
                borderRadius: 6,
                barPercentage: 0.6
            }] 
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [2, 4] } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
