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
            $totalRecycledWeight = (float) Collection::sum('collected_weight');
            $totalUsers = User::count();
        } catch (Throwable $exception) {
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
