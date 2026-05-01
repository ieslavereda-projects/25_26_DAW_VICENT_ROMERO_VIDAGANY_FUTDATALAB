<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Team;
use App\Models\Player;
use App\Models\MatchModel;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'competitions' => Competition::count(),
            'teams' => Team::count(),
            'players' => Player::count(),
            'matches' => MatchModel::where('status', 'finished')->count(),
            'recent_matches' => MatchModel::with(['homeTeam', 'awayTeam', 'competition'])
                ->where('status', 'finished')
                ->orderByDesc('match_date')
                ->limit(5)
                ->get(),
        ]);
    }
}