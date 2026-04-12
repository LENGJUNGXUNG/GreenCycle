<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\PickupRequest;
use App\Models\Point;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Build admin analytics datasets for growth, waste mix, zone performance, and leaderboard.
     */
    public function dashboard(): View
    {
        // Build a complete 12-month time series so chart labels remain stable.
        $growthRows = Collection::selectRaw("DATE_FORMAT(collected_at, '%Y-%m') ym, SUM(collected_weight) total")
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $growthLabels = [];
        $growthValues = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');
            $growthLabels[] = $month->format('M Y');
            $growthValues[] = (float) ($growthRows[$key] ?? 0);
        }

        // Waste mix is computed from collected pickup requests.
        $wasteRows = PickupRequest::selectRaw('waste_type, SUM(estimated_weight) total')
            ->where('status', 'collected')
            ->groupBy('waste_type')
            ->get();

        // Left joins ensure zones with zero collections still appear in the chart.
        $zoneRows = Zone::query()
            ->leftJoin('users', 'users.zone_id', '=', 'zones.id')
            ->leftJoin('pickup_requests', function ($join) {
                $join->on('pickup_requests.user_id', '=', 'users.id')
                    ->where('pickup_requests.status', '=', 'collected');
            })
            ->groupBy('zones.id', 'zones.name')
            ->select('zones.name', DB::raw('COALESCE(SUM(pickup_requests.estimated_weight), 0) as zone_weight_sum'))
            ->get();

        // Leaderboard aggregates total points per resident.
        $leaderboard = User::where('role', 'resident')
            ->withSum('points as total_points', 'points')
            ->orderByDesc('total_points')
            ->take(10)
            ->get();

        return view('admin.dashboard', [
            'growthLabels' => $growthLabels,
            'growthValues' => $growthValues,
            'wasteLabels' => $wasteRows->pluck('waste_type')->values(),
            'wasteValues' => $wasteRows->pluck('total')->map(fn ($value) => (float) $value)->values(),
            'zoneLabels' => $zoneRows->pluck('name')->values(),
            'zoneValues' => $zoneRows->pluck('zone_weight_sum')->map(fn ($value) => (float) ($value ?? 0))->values(),
            'leaderboard' => $leaderboard,
        ]);
    }

    public function users(): View
    {
        // Load users with zone names to avoid N+1 queries in admin table view.
        return view('admin.users', [
            'users' => User::with('zone:id,name')->latest()->get(),
            'zones' => Zone::orderBy('name')->get(),
        ]);
    }

    /**
     * Update account profile and role from admin user management screen.
     */
    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:resident,staff,admin'],
            'zone_id' => ['nullable', 'exists:zones,id'],
        ]);

        // Only validated fields are persisted to prevent unsafe mass updates.
        $user->update($validated);

        return back()->with('success', 'User updated successfully.');
    }

    /**
     * Delete a user account from admin panel.
     */
    public function deleteUser(User $user): RedirectResponse
    {
        // Guardrail to prevent accidental self-deletion while authenticated.
        if ($user->id === auth()->id()) {
            return back()->with('success', 'You cannot delete your own account while logged in.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    /**
     * Display zone management page.
     */
    public function zones(): View
    {
        return view('admin.zones', [
            'zones' => Zone::latest()->get(),
        ]);
    }

    /**
     * Create a new service zone.
     */
    public function storeZone(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:zones,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Zone::create($validated);

        return back()->with('success', 'Zone added successfully.');
    }

    /**
     * Update an existing service zone.
     */
    public function updateZone(Request $request, Zone $zone): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:zones,name,' . $zone->id],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $zone->update($validated);

        return back()->with('success', 'Zone updated successfully.');
    }

    /**
     * Remove a zone from configuration.
     */
    public function deleteZone(Zone $zone): RedirectResponse
    {
        $zone->delete();

        return back()->with('success', 'Zone deleted successfully.');
    }

    /**
     * Build filtered collection report data for analytics and export-style review.
     */
    public function reports(Request $request): View
    {
        $validated = $request->validate([
            'zone_id' => ['nullable', 'exists:zones,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Reports only consider completed collection events.
        $query = PickupRequest::with(['user.zone', 'staff:id,name', 'collection.staff:id,name'])
            ->where('status', 'collected');

        if (isset($validated['zone_id']) && $validated['zone_id']) {
            $query->whereHas('user', fn ($q) => $q->where('zone_id', $validated['zone_id']));
        }

        if (isset($validated['start_date']) && $validated['start_date']) {
            $query->whereDate('pickup_date', '>=', $validated['start_date']);
        }

        if (isset($validated['end_date']) && $validated['end_date']) {
            $query->whereDate('pickup_date', '<=', $validated['end_date']);
        }

        $rows = $query->get();

        // Points are summed from transactions linked to the filtered pickup set.
        $rowsPoints = Point::whereIn('pickup_request_id', $rows->pluck('id'))->sum('points');

        return view('admin.reports', [
            'zones' => Zone::orderBy('name')->get(),
            'filters' => $validated,
            'totalWeight' => round((float) $rows->sum('estimated_weight'), 2),
            'totalPoints' => (int) $rowsPoints,
            'totalCollections' => $rows->count(),
            'rows' => $rows,
        ]);
    }

    /**
     * Display pickup queue for assignment and completion visibility.
     */
    public function pickups(): View
    {
        return view('admin.pickups', [
            'requests' => PickupRequest::with(['user:id,name', 'staff:id,name', 'collection.staff:id,name'])
                ->latest('pickup_date')
                ->get(),
            // Staff list is required for assignment dropdown in pending rows.
            'staffUsers' => User::where('role', 'staff')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Approve pending pickup and assign a staff collector.
     */
    public function approve(Request $request, PickupRequest $pickupRequest): RedirectResponse
    {
        $validated = $request->validate([
            'staff_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'staff')),
            ],
        ]);

        // Approve is idempotent for non-pending records to avoid invalid state rewrites.
        if ($pickupRequest->status === 'pending') {
            // Assignment and status update happen together to keep queue state consistent.
            $pickupRequest->update([
                'status' => 'approved',
                'staff_id' => (int) $validated['staff_id'],
            ]);
        }

        return back()->with('success', 'Pickup approved and assigned to staff.');
    }

    /**
     * Legacy admin-side completion endpoint.
     * Prefer staff completion flow where possible, but keep this path consistent if used.
     */
    public function collect(Request $request, PickupRequest $pickupRequest): RedirectResponse
    {
        $validated = $request->validate([
            'collected_weight' => ['required', 'numeric', 'min:0.1', 'max:5000'],
        ]);

        if ($pickupRequest->status === 'collected') {
            return back()->with('success', 'Pickup already collected.');
        }

        // Keep collection and point award in a single transaction for data consistency.
        DB::transaction(function () use ($pickupRequest, $validated) {
            $pickupRequest->update([
                'status' => 'collected',
                'staff_id' => auth()->id(),
            ]);

            Collection::updateOrCreate(
                ['pickup_request_id' => $pickupRequest->id],
                [
                    'staff_id' => auth()->id(),
                    'collected_weight' => $validated['collected_weight'],
                    'collected_at' => now(),
                ]
            );

            $pointsEarned = (int) round($validated['collected_weight'] * 10);

            // One positive ledger entry is created when a pickup is completed.
            Point::create([
                'user_id' => $pickupRequest->user_id,
                'pickup_request_id' => $pickupRequest->id,
                'points' => $pointsEarned,
                'description' => 'Points earned from collected recycling pickup',
            ]);
        });

        return back()->with('success', 'Pickup marked as collected and points awarded.');
    }
}
