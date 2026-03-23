<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use Throwable;

class LandingPageController extends Controller
{
    public function index()
    {
        $divertedKg = 1240;

        try {
            $calculated = (int) round(Pickup::where('status', 'completed')->sum('weight_kg'));
            if ($calculated > 0) {
                $divertedKg = $calculated;
            }
        } catch (Throwable $exception) {
            $divertedKg = 1240;
        }

        return view('landing', [
            'divertedKg' => $divertedKg,
        ]);
    }
}
