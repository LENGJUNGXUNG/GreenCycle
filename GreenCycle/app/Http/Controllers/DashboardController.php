<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use App\Models\User;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $user = User::first();
            $query = Pickup::query();

            if ($user) {
                $query->where('user_id', $user->id);
            }

            $totalWeight = (float) $query->sum('weight_kg');
            $totalPoints = (int) round($totalWeight * 10);
            $pendingPickups = (clone $query)->where('status', 'pending')->count();

            $mix = (clone $query)
                ->selectRaw('waste_category_id, SUM(weight_kg) as total_weight')
                ->with('wasteCategory:id,name')
                ->groupBy('waste_category_id')
                ->get()
                ->map(function ($row) {
                    return [
                        'label' => $row->wasteCategory?->name ?? 'Unknown',
                        'value' => (float) $row->total_weight,
                    ];
                })
                ->filter(fn ($row) => $row['value'] > 0)
                ->values();
        } catch (Throwable $exception) {
            $totalPoints = 0;
            $totalWeight = 0;
            $pendingPickups = 0;
            $mix = collect();
        }

        if ($mix->isEmpty()) {
            return view('dashboard', [
                'totalPoints' => $totalPoints,
                'totalWeight' => $totalWeight,
                'pendingPickups' => $pendingPickups,
                'mixLabels' => ['Paper', 'Plastic', 'Metal'],
                'mixValues' => [50, 30, 20],
            ]);
        }

        return view('dashboard', [
            'totalPoints' => $totalPoints,
            'totalWeight' => round($totalWeight, 2),
            'pendingPickups' => $pendingPickups,
            'mixLabels' => $mix->pluck('label')->values(),
            'mixValues' => $mix->pluck('value')->values(),
        ]);
    }
}
