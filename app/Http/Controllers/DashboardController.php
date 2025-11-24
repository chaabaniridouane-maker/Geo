<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $locations = Location::all();
        $totalLocations = $locations->count();
        $avgParticipation = round($locations->avg('participation_rate'), 2);
        $avgVoting = round($locations->avg('voting_rate'), 2);

        $chartData = [
            'labels' => $locations->pluck('name'),
            'participation' => $locations->pluck('participation_rate'),
            'voting' => $locations->pluck('voting_rate'),
        ];

        return view('dashboard.index', compact(
            'totalLocations',
            'avgParticipation',
            'avgVoting',
            'chartData',
            'locations'
        ));
    }
}
