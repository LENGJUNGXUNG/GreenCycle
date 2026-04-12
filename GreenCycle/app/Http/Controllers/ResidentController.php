<?php

namespace App\Http\Controllers;

use App\Models\PickupRequest;
use App\Models\Point;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResidentController extends Controller
{
    /**
     * Show resident impact metrics and chart datasets.
     */
    public function dashboard(): View
    {
        $user = Auth::user();

        // Collected requests drive environmental and reward impact numbers.
        $totalWeight = (float) PickupRequest::where('user_id', $user->id)
            ->where('status', 'collected')
            ->sum('estimated_weight');

        $totalPoints = (int) Point::where('user_id', $user->id)->sum('points');
        $co2Saved = $totalWeight * 1.8;

        // Generate a fixed 6-month series for predictable chart rendering.
        $monthlyRows = PickupRequest::selectRaw("DATE_FORMAT(pickup_date, '%Y-%m') ym, SUM(estimated_weight) total")
            ->where('user_id', $user->id)
            ->where('status', 'collected')
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $monthLabels = [];
        $monthValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');
            $monthLabels[] = $month->format('M');
            $monthValues[] = (float) ($monthlyRows[$key] ?? 0);
        }

        // Breakdown by waste type is used for the dashboard pie chart.
        $wasteRows = PickupRequest::selectRaw('waste_type, SUM(estimated_weight) total')
            ->where('user_id', $user->id)
            ->where('status', 'collected')
            ->groupBy('waste_type')
            ->get();

        $totalCollections = PickupRequest::where('user_id', $user->id)->where('status', 'collected')->count();
        $requestCount = PickupRequest::where('user_id', $user->id)->count();

        return view('resident.dashboard', [
            'totalWeight' => round($totalWeight, 2),
            'totalPoints' => $totalPoints,
            'totalCollections' => $totalCollections,
            'requestCount' => $requestCount,
            'co2Saved' => round($co2Saved, 2),
            'monthLabels' => $monthLabels,
            'monthValues' => $monthValues,
            'wasteLabels' => $wasteRows->pluck('waste_type')->values(),
            'wasteValues' => $wasteRows->pluck('total')->map(fn ($value) => (float) $value)->values(),
        ]);
    }

    public function createPickup(): View
    {
        // Form-only page for new pickup creation.
        return view('resident.submit');
    }

    /**
     * Persist resident pickup request as a pending workflow item.
     */
    public function storePickup(Request $request): RedirectResponse
    {
        // Prevent invalid historical scheduling and unrealistic weight values.
        $validated = $request->validate([
            'waste_type' => ['required', 'string', 'max:100'],
            'estimated_weight' => ['required', 'numeric', 'min:0.1', 'max:5000'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        PickupRequest::create([
            'user_id' => Auth::id(),
            'waste_type' => $validated['waste_type'],
            'estimated_weight' => $validated['estimated_weight'],
            'pickup_date' => $validated['pickup_date'],
            'status' => 'pending',
        ]);

        return redirect()->route('resident.history')->with('success', 'Recycling pickup submitted.');
    }

    public function cancelPickup(PickupRequest $pickupRequest): RedirectResponse
    {
        // Users can only cancel their own request while still pending.
        if ($pickupRequest->user_id !== Auth::id()) {
            abort(403);
        }

        if ($pickupRequest->status !== 'pending') {
            // Once approved/collected, cancellation is blocked to protect workflow integrity.
            return back()->withErrors(['error' => 'Cannot cancel a pickup that has already been processed.']);
        }

        $pickupRequest->delete();

        return back()->with('success', 'Pickup request cancelled successfully.');
    }

    /**
     * Show resident request history ordered by scheduled pickup date.
     */
    public function history(): View
    {
        return view('resident.history', [
            'requests' => PickupRequest::where('user_id', Auth::id())->latest('pickup_date')->get(),
        ]);
    }

    public const REWARDS = [
        // Reward catalog keys are used by redeem validation.
        'bottle' => ['name' => 'Eco-Friendly Water Bottle', 'cost' => 500, 'icon' => 'bi-droplet'],
        'bag' => ['name' => 'Reusable Tote Bag', 'cost' => 200, 'icon' => 'bi-bag'],
        'discount5' => ['name' => '$5 Partner Store Discount', 'cost' => 1000, 'icon' => 'bi-tag'],
        'discount10' => ['name' => '$10 Partner Store Discount', 'cost' => 1800, 'icon' => 'bi-tags'],
    ];

    /**
     * Show rewards page with current balance and points ledger.
     */
    public function points(): View
    {
        $points = Point::where('user_id', Auth::id())->latest()->get();

        return view('resident.points', [
            'totalPoints' => (int) $points->sum('points'),
            'points' => $points,
            'rewards' => self::REWARDS,
        ]);
    }

    /**
     * Redeem a reward by creating a negative points transaction.
     */
    public function redeemReward(Request $request): RedirectResponse
    {
        $request->validate([
            'reward_key' => ['required', 'string', 'in:' . implode(',', array_keys(self::REWARDS))],
        ]);

        $rewardKey = $request->input('reward_key');
        $reward = self::REWARDS[$rewardKey];
        $cost = $reward['cost'];

        // Recompute live balance from ledger to avoid stale in-memory totals.
        $totalPoints = (int) Point::where('user_id', Auth::id())->sum('points');

        // Guard against negative balances before creating deduction entry.
        if ($totalPoints < $cost) {
            return back()->withErrors(['error' => 'Not enough points to redeem ' . $reward['name'] . '.']);
        }

        Point::create([
            'user_id' => Auth::id(),
            'points' => -$cost,
            'description' => 'Redeemed: ' . $reward['name'],
        ]);

        return back()->with('success', 'Successfully redeemed ' . $reward['name'] . '!');
    }
}
