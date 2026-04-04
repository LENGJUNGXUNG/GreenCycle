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
    public function dashboard(): View
    {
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

        $wasteRows = PickupRequest::selectRaw('waste_type, SUM(estimated_weight) total')
            ->where('status', 'collected')
            ->groupBy('waste_type')
            ->get();

        $zoneRows = Zone::query()
            ->leftJoin('users', 'users.zone_id', '=', 'zones.id')
            ->leftJoin('pickup_requests', function ($join) {
                $join->on('pickup_requests.user_id', '=', 'users.id')
                    ->where('pickup_requests.status', '=', 'collected');
            })
            ->groupBy('zones.id', 'zones.name')
            ->select('zones.name', DB::raw('COALESCE(SUM(pickup_requests.estimated_weight), 0) as zone_weight_sum'))
            ->get();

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
        return view('admin.users', [
            'users' => User::with('zone:id,name')->latest()->get(),
            'zones' => Zone::orderBy('name')->get(),
        ]);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:resident,staff,admin'],
            'zone_id' => ['nullable', 'exists:zones,id'],
        ]);

        $user->update($validated);

        return back()->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('success', 'You cannot delete your own account while logged in.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    public function zones(): View
    {
        return view('admin.zones', [
            'zones' => Zone::latest()->get(),
        ]);
    }

    public function storeZone(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:zones,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Zone::create($validated);

        return back()->with('success', 'Zone added successfully.');
    }

    public function updateZone(Request $request, Zone $zone): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:zones,name,' . $zone->id],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $zone->update($validated);

        return back()->with('success', 'Zone updated successfully.');
    }

    public function deleteZone(Zone $zone): RedirectResponse
    {
        $zone->delete();

        return back()->with('success', 'Zone deleted successfully.');
    }

    public function reports(Request $request): View
    {
        $validated = $request->validate([
            'zone_id' => ['nullable', 'exists:zones,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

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

    public function pickups(): View
    {
        return view('admin.pickups', [
            'requests' => PickupRequest::with(['user:id,name', 'staff:id,name', 'collection.staff:id,name'])
                ->latest('pickup_date')
                ->get(),
            'staffUsers' => User::where('role', 'staff')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function approve(Request $request, PickupRequest $pickupRequest): RedirectResponse
    {
        $validated = $request->validate([
            'staff_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'staff')),
            ],
        ]);

        if ($pickupRequest->status === 'pending') {
            $pickupRequest->update([
                'status' => 'approved',
                'staff_id' => (int) $validated['staff_id'],
            ]);
        }

        return back()->with('success', 'Pickup approved and assigned to staff.');
    }

    public function collect(Request $request, PickupRequest $pickupRequest): RedirectResponse
    {
        $validated = $request->validate([
            'collected_weight' => ['required', 'numeric', 'min:0.1', 'max:5000'],
        ]);

        if ($pickupRequest->status === 'collected') {
            return back()->with('success', 'Pickup already collected.');
        }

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
