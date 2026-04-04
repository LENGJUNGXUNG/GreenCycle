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
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-graph-up text-success me-2"></i> Recycling Growth</h5>
                <div class="btn-group btn-group-sm" role="group" aria-label="Growth range filter">
                    <button type="button" class="btn btn-outline-success active growth-filter" data-months="3">3M</button>
                    <button type="button" class="btn btn-outline-success growth-filter" data-months="6">6M</button>
                    <button type="button" class="btn btn-outline-success growth-filter" data-months="12">12M</button>
                </div>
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
            <div class="card-body p-4">
                <div class="mx-auto" style="max-width: 250px;">
                    <canvas id="wasteChart"></canvas>
                </div>
                <div id="wasteLegend" class="mt-3 d-grid gap-2"></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-map text-info me-2"></i> Zone Comparison</h5>
                <select id="zoneSort" class="form-select form-select-sm" style="width: 190px;">
                    <option value="desc" selected>Sort by highest weight</option>
                    <option value="asc">Sort by lowest weight</option>
                    <option value="name">Sort by zone name</option>
                </select>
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
    const allGrowthLabels = @json($growthLabels);
    const allGrowthValues = @json($growthValues);
    const ctxGrowth = document.getElementById('growthChart').getContext('2d');
    let gradientGrowth = ctxGrowth.createLinearGradient(0, 0, 0, 400);
    gradientGrowth.addColorStop(0, 'rgba(25, 135, 84, 0.4)');
    gradientGrowth.addColorStop(1, 'rgba(25, 135, 84, 0.0)');

    const growthChart = new Chart(ctxGrowth, {
        type: 'line',
        data: { 
            labels: allGrowthLabels.slice(-3), 
            datasets: [{ 
                label: 'Total Collected (kg)', 
                data: allGrowthValues.slice(-3), 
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
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' ' + Number(context.parsed.y).toFixed(2) + ' kg';
                        },
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [2, 4] } },
                x: { grid: { display: false } }
            }
        }
    });

    document.querySelectorAll('.growth-filter').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.growth-filter').forEach(function(el) {
                el.classList.remove('active');
            });
            btn.classList.add('active');

            const months = Number(btn.dataset.months || 12);
            growthChart.data.labels = allGrowthLabels.slice(-months);
            growthChart.data.datasets[0].data = allGrowthValues.slice(-months);
            growthChart.update();
        });
    });

    // Waste Pie Chart
    const wasteLabels = @json($wasteLabels);
    const wasteValues = @json($wasteValues);
    const wasteColors = ['#198754', '#0dcaf0', '#ffc107', '#6f42c1', '#fd7e14'];
    const wasteLegend = document.getElementById('wasteLegend');

    function renderWasteLegend(labels, values, colors) {
        const total = values.reduce(function(sum, value) { return sum + Number(value || 0); }, 0);

        if (!labels.length || total === 0) {
            wasteLegend.innerHTML = '<div class="text-muted small text-center">No waste data available yet.</div>';
            return;
        }

        wasteLegend.innerHTML = labels.map(function(label, index) {
            const value = Number(values[index] || 0);
            const pct = total > 0 ? ((value / total) * 100).toFixed(1) : '0.0';
            return '<div class="d-flex align-items-center justify-content-between bg-light rounded-3 px-2 py-1">'
                + '<div class="d-flex align-items-center gap-2">'
                + '<span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:' + colors[index % colors.length] + '"></span>'
                + '<span class="small fw-semibold text-dark">' + label + '</span>'
                + '</div>'
                + '<span class="small text-muted">' + value.toFixed(2) + ' kg (' + pct + '%)</span>'
                + '</div>';
        }).join('');
    }

    renderWasteLegend(wasteLabels, wasteValues, wasteColors);

    new Chart(document.getElementById('wasteChart'), {
        type: 'doughnut',
        data: { 
            labels: wasteLabels, 
            datasets: [{ 
                data: wasteValues, 
                backgroundColor: wasteColors,
                borderWidth: 0,
                hoverOffset: 4
            }] 
        },
        options: {
            responsive: true,
            cutout: '65%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = Number(context.raw || 0).toFixed(2);
                            return ' ' + label + ': ' + value + ' kg';
                        }
                    }
                }
            }
        }
    });

    // Zone Bar Chart
    const rawZoneLabels = @json($zoneLabels);
    const rawZoneValues = @json($zoneValues);

    const ctxZone = document.getElementById('zoneChart').getContext('2d');
    let gradientZone = ctxZone.createLinearGradient(0, 0, 0, 400);
    gradientZone.addColorStop(0, 'rgba(13, 110, 253, 0.8)');
    gradientZone.addColorStop(1, 'rgba(13, 110, 253, 0.2)');

    const zoneChart = new Chart(ctxZone, {
        type: 'bar',
        data: { 
            labels: rawZoneLabels, 
            datasets: [{ 
                label: 'Collected kg', 
                data: rawZoneValues, 
                backgroundColor: gradientZone,
                borderColor: '#0d6efd',
                borderWidth: 1,
                borderRadius: 6,
                barPercentage: 0.6
            }] 
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' ' + Number(context.parsed.y).toFixed(2) + ' kg';
                        },
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [2, 4] } },
                x: { grid: { display: false } }
            }
        }
    });

    document.getElementById('zoneSort').addEventListener('change', function(e) {
        const mode = e.target.value;
        const rows = rawZoneLabels.map(function(label, index) {
            return { label: label, value: Number(rawZoneValues[index] || 0) };
        });

        if (mode === 'asc') {
            rows.sort(function(a, b) { return a.value - b.value; });
        } else if (mode === 'desc') {
            rows.sort(function(a, b) { return b.value - a.value; });
        } else {
            rows.sort(function(a, b) { return a.label.localeCompare(b.label); });
        }

        zoneChart.data.labels = rows.map(function(row) { return row.label; });
        zoneChart.data.datasets[0].data = rows.map(function(row) { return row.value; });
        zoneChart.update();
    });
</script>
@endpush
