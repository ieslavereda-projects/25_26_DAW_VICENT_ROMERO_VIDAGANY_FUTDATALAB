<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;

class MatchController extends Controller
{
    public function index()
    {
        return MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->orderByDesc('kickoff_at')
            ->limit(20)
            ->get();
    }

    public function upcoming()
    {
        return MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->where('status', '!=', 'finished')
            ->orderBy('kickoff_at')
            ->limit(12)
            ->get();
    }

    public function finished()
    {
        return MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->where('status', 'finished')
            ->orderByDesc('kickoff_at')
            ->limit(30)
            ->get();
    }
    public function show($id)
    {
        return MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->findOrFail($id);
    }
    public function form($id)
    {
        $match = MatchModel::findOrFail($id);

        $homeTeamId = $match->home_team_id;
        $awayTeamId = $match->away_team_id;

        $homeMatches = MatchModel::with(['homeTeam', 'awayTeam'])
            ->where(function ($q) use ($homeTeamId) {
                $q->where('home_team_id', $homeTeamId)
                ->orWhere('away_team_id', $homeTeamId);
            })
            ->where('status', 'finished')
            ->orderByDesc('kickoff_at')
            ->limit(5)
            ->get();

        $awayMatches = MatchModel::with(['homeTeam', 'awayTeam'])
            ->where(function ($q) use ($awayTeamId) {
                $q->where('home_team_id', $awayTeamId)
                ->orWhere('away_team_id', $awayTeamId);
            })
            ->where('status', 'finished')
            ->orderByDesc('kickoff_at')
            ->limit(5)
            ->get();

        return response()->json([
            'home' => $homeMatches,
            'away' => $awayMatches,
        ]);
    }
}