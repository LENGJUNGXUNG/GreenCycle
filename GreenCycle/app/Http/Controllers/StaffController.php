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
    /**
     * Show workload and recent assignments for the authenticated staff member.
     */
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
            // Staff only sees requests assigned to their account.
            'requests' => PickupRequest::with('user:id,name')
                ->where('staff_id', Auth::id())
                ->whereIn('status', ['approved', 'collected'])
                ->latest('pickup_date')
                ->get(),
        ]);
    }

    /**
     * Complete an approved assigned pickup and post resident reward points.
     */
    public function collect(Request $request, PickupRequest $pickupRequest): RedirectResponse
    {
        $validated = $request->validate([
            'collected_weight' => ['required', 'numeric', 'min:0.1', 'max:5000'],
        ]);

        $today = now()->startOfDay();
        $scheduledDate = $pickupRequest->pickup_date
            ? \Illuminate\Support\Carbon::parse($pickupRequest->pickup_date)->startOfDay()
            : null;

        // Business rule: pickup can only be completed on or after the scheduled date.
        if ($scheduledDate && $today->lt($scheduledDate)) {
            return back()->withErrors([
                'error' => 'This pickup can only be completed on or after ' . $scheduledDate->format('d M Y') . '.',
            ]);
        }

        // Authorization guard: collection updates are restricted to the assigned staff.
        if ($pickupRequest->staff_id !== Auth::id()) {
            abort(403, 'You can only process pickups assigned to you.');
        }

        if ($pickupRequest->status === 'collected') {
            // Safe return on duplicate submission or refresh after completion.
            return back()->with('success', 'Pickup already collected.');
        }

        // Enforce valid state transition approved -> collected.
        if ($pickupRequest->status !== 'approved') {
            return back()->withErrors(['error' => 'Only approved pickups can be marked as collected.']);
        }

        // Persist status, collection, and points in one atomic operation.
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

            // Upsert avoids duplicate points when the same request is retried.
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