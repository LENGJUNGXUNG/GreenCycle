<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\User;
use Throwable;

class PublicController extends Controller
{
    public function home()
    {
        try {
            // Homepage counters are derived from live collections/users.
            $totalRecycledWeight = (float) Collection::sum('collected_weight');
            $totalUsers = User::count();
        } catch (Throwable $exception) {
            // Keep public landing page accessible even before DB initialization.
            $totalRecycledWeight = 0;
            $totalUsers = 0;
        }

        $co2Saved = $totalRecycledWeight * 1.8;

        return view('public.home', [
            'totalRecycledWeight' => round($totalRecycledWeight, 2),
            'totalUsers' => $totalUsers,
            'co2Saved' => round($co2Saved, 2),
        ]);
    }

    public function about()
    {
        return view('public.about');
    }
}
