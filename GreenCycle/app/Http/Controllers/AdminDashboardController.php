<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use App\Models\User;
use Carbon\Carbon;
use Throwable;

class AdminDashboardController extends Controller
{
    public function index()
    {
        try {
            $activeUsers = User::count();

            $collectorsOnRoad = Pickup::where('status', 'in_progress')
                ->whereNotNull('assigned_driver')
                ->distinct('assigned_driver')
                ->count('assigned_driver');

            $completedWeight = (float) Pickup::where('status', 'completed')->sum('weight_kg');
            $totalPoints = (int) round($completedWeight * 10);

            $rawMonthly = Pickup::selectRaw("DATE_FORMAT(scheduled_at, '%Y-%m') as ym, SUM(weight_kg) as total_weight")
                ->groupBy('ym')
                ->pluck('total_weight', 'ym');

            $recentCompleted = Pickup::with(['user:id,name', 'wasteCategory:id,name'])
                ->where('status', 'completed')
                ->latest('completed_at')
                ->take(5)
                ->get();
        } catch (Throwable $exception) {
            $activeUsers = 0;
            $collectorsOnRoad = 0;
            $totalPoints = 0;
            $rawMonthly = collect();
            $recentCompleted = collect();
        }

        $labels = [];
        $values = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');
            $labels[] = $month->format('M Y');
            $values[] = (float) ($rawMonthly[$key] ?? 0);
        }

        return view('admin.dashboard', [
            'activeUsers' => $activeUsers,
            'collectorsOnRoad' => $collectorsOnRoad,
            'totalPoints' => $totalPoints,
            'volumeLabels' => $labels,
            'volumeValues' => $values,
            'recentCompleted' => $recentCompleted,
        ]);
    }
}
