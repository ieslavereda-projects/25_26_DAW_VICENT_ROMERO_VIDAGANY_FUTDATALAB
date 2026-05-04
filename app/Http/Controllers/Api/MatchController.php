<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;
use App\Models\PlayerMatchStat;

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

    public function highlightedPlayers($id)
    {
        $match = MatchModel::findOrFail($id);

        $homePlayers = PlayerMatchStat::with('player')
            ->where('team_id', $match->home_team_id)
            ->selectRaw('player_id, SUM(goals) as goals, SUM(assists) as assists, SUM(minutes) as minutes')
            ->groupBy('player_id')
            ->orderByDesc('goals')
            ->limit(5)
            ->get();

        $awayPlayers = PlayerMatchStat::with('player')
            ->where('team_id', $match->away_team_id)
            ->selectRaw('player_id, SUM(goals) as goals, SUM(assists) as assists, SUM(minutes) as minutes')
            ->groupBy('player_id')
            ->orderByDesc('goals')
            ->limit(5)
            ->get();

        return response()->json([
            'home' => $homePlayers,
            'away' => $awayPlayers,
        ]);
    }

    public function fantasy($id)
    {
        $match = MatchModel::findOrFail($id);

        $players = PlayerMatchStat::with('player')
            ->whereIn('team_id', [$match->home_team_id, $match->away_team_id])
            ->selectRaw('player_id, SUM(goals) as goals, SUM(assists) as assists, SUM(minutes) as minutes')
            ->groupBy('player_id')
            ->get();

        $topScorer = $players->sortByDesc('goals')->first();
        $topAssist = $players->sortByDesc('assists')->first();
        $mostMinutes = $players->sortByDesc('minutes')->first();

        return response()->json([
            'top_scorer' => $topScorer,
            'top_assist' => $topAssist,
            'most_minutes' => $mostMinutes,
        ]);
    }
}