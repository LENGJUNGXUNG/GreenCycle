@extends('layouts.app', ['title' => 'Resident Dashboard'])

@section('content')
<h1 class="section-title">Resident Dashboard</h1>

<div class="grid-3">
    <div class="card card-green">
        <h3>Total Points Earned</h3>
        <p style="font-size: 1.7rem; font-weight: 700; margin: 0.4rem 0 0;">{{ number_format($totalPoints) }}</p>
    </div>
    <div class="card card-blue">
        <h3>Total Weight Recycled (kg)</h3>
        <p style="font-size: 1.7rem; font-weight: 700; margin: 0.4rem 0 0;">{{ number_format($totalWeight, 2) }}</p>
    </div>
    <div class="card card-orange">
        <h3>Pending Pickups</h3>
        <p style="font-size: 1.7rem; font-weight: 700; margin: 0.4rem 0 0;">{{ $pendingPickups }}</p>
    </div>
</div>

<section class="card" style="margin-top: 1rem;">
    <h2 class="section-title">Your Recycling Mix</h2>
    <div class="chart-wrap">
        <div class="chart-skeleton" id="mix-chart-skeleton"></div>
        <canvas id="mix-chart" height="120"></canvas>
    </div>
</section>

<a class="float-action" href="{{ route('pickups.create') }}">+ Schedule New Pickup</a>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('mix-chart');
        const skeleton = document.getElementById('mix-chart-skeleton');

        if (!ctx || typeof Chart === 'undefined') {
            return;
        }

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: @json($mixLabels),
                datasets: [{
                    data: @json($mixValues),
                    backgroundColor: ['#22c55e', '#3b82f6', '#f97316', '#8b5cf6'],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        if (skeleton) {
            skeleton.classList.add('hidden');
        }
    });
</script>
@endpush
