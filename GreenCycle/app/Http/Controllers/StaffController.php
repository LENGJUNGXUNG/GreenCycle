<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\PickupRequest;
use App\Models\Point;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function dashboard(): View
    {
        $staffId = Auth::id();

        $assignedCount = PickupRequest::where('staff_id', $staffId)
            ->whereIn('status', ['approved', 'collected'])
            ->count();

        $pendingCollectionCount = PickupRequest::where('staff_id', $staffId)
            ->where('status', 'approved')
            ->count();

        $completedCount = PickupRequest::where('staff_id', $staffId)
            ->where('status', 'collected')
            ->count();

        $totalCollectedWeight = (float) Collection::where('staff_id', $staffId)
            ->sum('collected_weight');

        $recentRequests = PickupRequest::with('user:id,name')
            ->where('staff_id', $staffId)
            ->latest('pickup_date')
            ->take(8)
            ->get();

        return view('staff.dashboard', [
            'assignedCount' => $assignedCount,
            'pendingCollectionCount' => $pendingCollectionCount,
            'completedCount' => $completedCount,
            'totalCollectedWeight' => round($totalCollectedWeight, 2),
            'recentRequests' => $recentRequests,
        ]);
    }

    public function pickups(): View
    {
        return view('staff.pickups', [
            'requests' => PickupRequest::with('user:id,name')
                ->where('staff_id', Auth::id())
                ->whereIn('status', ['approved', 'collected'])
                ->latest('pickup_date')
                ->get(),
        ]);
    }

    public function collect(Request $request, PickupRequest $pickupRequest): RedirectResponse
    {
        $validated = $request->validate([
            'collected_weight' => ['required', 'numeric', 'min:0.1', 'max:5000'],
        ]);

        if ($pickupRequest->staff_id !== Auth::id()) {
            abort(403, 'You can only process pickups assigned to you.');
        }

        if ($pickupRequest->status === 'collected') {
            return back()->with('success', 'Pickup already collected.');
        }

        if ($pickupRequest->status !== 'approved') {
            return back()->withErrors(['error' => 'Only approved pickups can be marked as collected.']);
        }

        DB::transaction(function () use ($pickupRequest, $validated) {
            $pickupRequest->update([
                'status' => 'collected',
            ]);

            Collection::updateOrCreate(
                ['pickup_request_id' => $pickupRequest->id],
                [
                    'staff_id' => Auth::id(),
                    'collected_weight' => $validated['collected_weight'],
                    'collected_at' => now(),
                ]
            );

            $pointsEarned = (int) round($validated['collected_weight'] * 10);

            Point::updateOrCreate(
                ['pickup_request_id' => $pickupRequest->id],
                [
                    'user_id' => $pickupRequest->user_id,
                    'points' => $pointsEarned,
                    'description' => 'Points earned from collected recycling pickup',
                ]
            );
        });

        return back()->with('success', 'Pickup completed and points awarded to resident.');
    }
}