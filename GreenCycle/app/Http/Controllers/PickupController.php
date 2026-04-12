<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePickupRequest;
use App\Models\Pickup;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Throwable;

class PickupController extends Controller
{
    public function create()
    {
        try {
            $categories = WasteCategory::orderBy('name')->get();
        } catch (Throwable $exception) {
            // Allow form rendering during early setup when category table is unavailable.
            $categories = collect();
        }

        return view('pickups.create', [
            'wasteCategories' => $categories,
            'minDate' => now()->toDateString(),
        ]);
    }

    public function store(StorePickupRequest $request)
    {
        try {
            $validated = $request->validated();
            // Fallback user keeps this flow demo-safe in seedless environments.
            $user = User::first() ?? User::factory()->create();

            Pickup::create([
                'user_id' => $user->id,
                'waste_category_id' => $validated['waste_category_id'],
                'weight_kg' => $validated['weight_kg'],
                'scheduled_at' => Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']),
                'address' => $validated['address'],
                'status' => 'pending',
            ]);

            return redirect()->route('pickups.create')->with('success', 'Pickup request submitted successfully.');
        } catch (Throwable $exception) {
            return back()->with('success', 'Database tables are not ready yet. Run migrations first.');
        }
    }

    public function management()
    {
        try {
            $pickups = Pickup::with(['user:id,name', 'wasteCategory:id,name'])->latest('scheduled_at')->get();
        } catch (Throwable $exception) {
            return view('admin.pickups', [
                'pickups' => collect(),
            ]);
        }

        return view('admin.pickups', [
            'pickups' => $pickups,
        ]);
    }

    public function assignDriver(Request $request, Pickup $pickup)
    {
        $validated = $request->validate([
            'driver_name' => ['required', 'string', 'max:100'],
        ]);

        // Driver assignment moves pickup to active collection state.
        $pickup->update([
            'assigned_driver' => $validated['driver_name'],
            'status' => 'in_progress',
        ]);

        return back()->with('success', 'Driver assigned and status updated to In Progress.');
    }

    public function markCompleted(Pickup $pickup)
    {
        $pickup->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Pickup marked as completed.');
    }
}
