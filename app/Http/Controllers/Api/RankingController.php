<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PlayerSeasonStat;

class RankingController extends Controller
{
    public function topScorers()
    {
        return response()->json([
            'laliga' => PlayerSeasonStat::with(['player', 'team', 'competition'])
                ->whereHas('competition', function ($query) {
                    $query->where('name', 'LIKE', '%LaLiga%');
                })
                ->orderByDesc('goals')
                ->limit(10)
                ->get(),

            'premier_league' => PlayerSeasonStat::with(['player', 'team', 'competition'])
                ->whereHas('competition', function ($query) {
                    $query->where('name', 'LIKE', '%Premier%');
                })
                ->orderByDesc('goals')
                ->limit(10)
                ->get(),
        ]);
    }

    public function topAssists()
    {
        return response()->json([
            'laliga' => PlayerSeasonStat::with(['player', 'team', 'competition'])
                ->whereHas('competition', function ($query) {
                    $query->where('name', 'LIKE', '%LaLiga%');
                })
                ->orderByDesc('assists')
                ->limit(10)
                ->get(),

            'premier_league' => PlayerSeasonStat::with(['player', 'team', 'competition'])
                ->whereHas('competition', function ($query) {
                    $query->where('name', 'LIKE', '%Premier%');
                })
                ->orderByDesc('assists')
                ->limit(10)
                ->get(),
        ]);
    }
}