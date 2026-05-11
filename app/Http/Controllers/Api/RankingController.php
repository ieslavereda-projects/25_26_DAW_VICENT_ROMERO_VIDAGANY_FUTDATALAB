<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PlayerSeasonStat;

class RankingController extends Controller
{
    public function topScorers()
    {
        $laliga = PlayerSeasonStat::with(['player', 'team'])
            ->where('competition_id', 1)
            ->orderByDesc('goals')
            ->limit(10)
            ->get();

        $premier = PlayerSeasonStat::with(['player', 'team'])
            ->where('competition_id', 2)
            ->orderByDesc('goals')
            ->limit(10)
            ->get();

        return response()->json([
            'laliga' => $laliga,
            'premier_league' => $premier,
        ]);
    }

    public function topAssists()
    {
        $laliga = PlayerSeasonStat::with(['player', 'team'])
            ->where('competition_id', 1)
            ->orderByDesc('assists')
            ->limit(10)
            ->get();

        $premier = PlayerSeasonStat::with(['player', 'team'])
            ->where('competition_id', 2)
            ->orderByDesc('assists')
            ->limit(10)
            ->get();

        return response()->json([
            'laliga' => $laliga,
            'premier_league' => $premier,
        ]);
    }
}