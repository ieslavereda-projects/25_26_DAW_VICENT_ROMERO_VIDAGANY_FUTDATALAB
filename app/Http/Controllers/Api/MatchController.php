<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;
use App\Models\PlayerMatchStat;
use App\Models\TeamMatchStat;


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
    private function fantasyForTeam($teamId)
{
    $recentMatchIds = MatchModel::where(function ($q) use ($teamId) {
            $q->where('home_team_id', $teamId)
              ->orWhere('away_team_id', $teamId);
        })
        ->where('status', 'finished')
        ->orderByDesc('kickoff_at')
        ->limit(5)
        ->pluck('id');

    $players = PlayerMatchStat::with('player')
        ->whereIn('match_id', $recentMatchIds)
        ->where('team_id', $teamId)
        ->selectRaw('
            player_id,
            team_id,
            SUM(goals) as goals,
            SUM(assists) as assists,
            SUM(minutes) as minutes
        ')
        ->groupBy('player_id', 'team_id')
        ->get();

    $playerInForm = $players->sortByDesc('goals')->first();
    $topAssistant = $players->sortByDesc('assists')->first();
    $regularPlayer = $players->sortByDesc('minutes')->first();

    return [
        'player_in_form' => [
            'player' => $playerInForm?->player,
            'goals' => $playerInForm?->goals ?? 0,
            'reason' => $playerInForm
                ? $playerInForm->player->name . ' ha marcado ' . $playerInForm->goals . ' goles en los últimos 5 partidos.'
                : 'No hay datos suficientes.',
        ],
        'top_assistant' => [
            'player' => $topAssistant?->player,
            'assists' => $topAssistant?->assists ?? 0,
            'reason' => $topAssistant
                ? $topAssistant->player->name . ' suma ' . $topAssistant->assists . ' asistencias en los últimos 5 partidos.'
                : 'No hay datos suficientes.',
        ],
        'regular_player' => [
            'player' => $regularPlayer?->player,
            'minutes' => $regularPlayer?->minutes ?? 0,
            'reason' => $regularPlayer
                ? $regularPlayer->player->name . ' destaca por regularidad con ' . $regularPlayer->minutes . ' minutos en los últimos 5 partidos.'
                : 'No hay datos suficientes.',
        ],
    ];
    }

    public function fantasy($id)
    {
        $match = MatchModel::with(['homeTeam', 'awayTeam'])->findOrFail($id);

        return response()->json([
            'home' => [
                'team' => $match->homeTeam,
                'recommendations' => $this->fantasyForTeam($match->home_team_id),
            ],
            'away' => [
                'team' => $match->awayTeam,
                'recommendations' => $this->fantasyForTeam($match->away_team_id),
            ],
        ]);
    }


    /*public function fantasy($id)
    {
        $match = MatchModel::findOrFail($id);

        $teamIds = [$match->home_team_id, $match->away_team_id];

        $recentMatchIds = MatchModel::where(function ($q) use ($teamIds) {
                $q->whereIn('home_team_id', $teamIds)
                ->orWhereIn('away_team_id', $teamIds);
            })
            ->where('status', 'finished')
            ->orderByDesc('kickoff_at')
            ->limit(10)
            ->pluck('id');

        $recentPlayers = PlayerMatchStat::with('player')
            ->whereIn('match_id', $recentMatchIds)
            ->whereIn('team_id', $teamIds)
            ->selectRaw('
                player_id,
                team_id,
                SUM(goals) as goals,
                SUM(assists) as assists,
                SUM(minutes) as minutes
            ')
            ->groupBy('player_id', 'team_id')
            ->get();

        $playerInForm = $recentPlayers->sortByDesc('goals')->first();
        $topAssistant = $recentPlayers->sortByDesc('assists')->first();
        $regularPlayer = $recentPlayers->sortByDesc('minutes')->first();

        return response()->json([
            'player_in_form' => [
                'player' => $playerInForm?->player,
                'goals' => $playerInForm?->goals ?? 0,
                'reason' => $playerInForm
                    ? $playerInForm->player->name . ' llega en buen momento tras marcar ' . $playerInForm->goals . ' goles en partidos recientes.'
                    : 'No hay datos suficientes para calcular jugador en racha.',
            ],
            'top_assistant' => [
                'player' => $topAssistant?->player,
                'assists' => $topAssistant?->assists ?? 0,
                'reason' => $topAssistant
                    ? $topAssistant->player->name . ' destaca por su capacidad de generar ocasiones, con ' . $topAssistant->assists . ' asistencias recientes.'
                    : 'No hay datos suficientes para calcular asistente destacado.',
            ],
            'regular_player' => [
                'player' => $regularPlayer?->player,
                'minutes' => $regularPlayer?->minutes ?? 0,
                'reason' => $regularPlayer
                    ? $regularPlayer->player->name . ' es una opción regular por su continuidad, acumulando ' . $regularPlayer->minutes . ' minutos recientes.'
                    : 'No hay datos suficientes para calcular jugador regular.',
            ],
        ]);
    }*/

    private function calculateStats($teamId, $matches)
    {
        $totalMatches = $matches->count();

        if ($totalMatches === 0) {
            return null;
        }

        $btts = 0;
        $over25 = 0;
        $goalsFor = 0;
        $goalsAgainst = 0;

        $shots = 0;
        $shotsOnTarget = 0;
        $corners = 0;
        $possession = 0;

        foreach ($matches as $m) {

            $homeGoals = $m->home_score;
            $awayGoals = $m->away_score;

            // BTTS
            if ($homeGoals > 0 && $awayGoals > 0) {
                $btts++;
            }

            // Over 2.5
            if (($homeGoals + $awayGoals) > 2) {
                $over25++;
            }

            // Goles
            if ($m->home_team_id == $teamId) {
                $goalsFor += $homeGoals;
                $goalsAgainst += $awayGoals;
            } else {
                $goalsFor += $awayGoals;
                $goalsAgainst += $homeGoals;
            }

            // Team stats
            $teamStats = TeamMatchStat::where('match_id', $m->id)
                ->where('team_id', $teamId)
                ->first();

            if ($teamStats) {
                $shots += $teamStats->shots ?? 0;
                $shotsOnTarget += $teamStats->shots_on_target ?? 0;
                $corners += $teamStats->corners ?? 0;
                $possession += $teamStats->possession ?? 0;
            }
        }

        return [
            'matches' => $totalMatches,

            'btts' => round(($btts / $totalMatches) * 100, 1),

            'over25' => round(($over25 / $totalMatches) * 100, 1),

            'avg_goals_for' => round($goalsFor / $totalMatches, 2),

            'avg_goals_against' => round($goalsAgainst / $totalMatches, 2),

            'avg_shots' => round($shots / $totalMatches, 1),

            'avg_shots_on_target' => round($shotsOnTarget / $totalMatches, 1),

            'avg_corners' => round($corners / $totalMatches, 1),

            'avg_possession' => round($possession / $totalMatches, 1),
        ];
    }

    public function teamStats($id)
    {
        $match = MatchModel::with(['homeTeam', 'awayTeam'])->findOrFail($id);

        $homeGeneral = MatchModel::where(function ($q) use ($match) {
                $q->where('home_team_id', $match->home_team_id)
                ->orWhere('away_team_id', $match->home_team_id);
            })
            ->where('status', 'finished')
            ->where('season_id', $match->season_id)
            ->where('competition_id', $match->competition_id)
            ->orderByDesc('kickoff_at')
            ->limit(10)
            ->get();

        $homeAtHome = MatchModel::where('home_team_id', $match->home_team_id)
            ->where('status', 'finished')
            ->where('season_id', $match->season_id)
            ->where('competition_id', $match->competition_id)
            ->orderByDesc('kickoff_at')
            ->get();

        $awayGeneral = MatchModel::where(function ($q) use ($match) {
                $q->where('home_team_id', $match->away_team_id)
                ->orWhere('away_team_id', $match->away_team_id);
            })
            ->where('status', 'finished')
            ->where('season_id', $match->season_id)
            ->where('competition_id', $match->competition_id)
            ->orderByDesc('kickoff_at')
            ->limit(10)
            ->get();

        $awayAway = MatchModel::where('away_team_id', $match->away_team_id)
            ->where('status', 'finished')
            ->where('season_id', $match->season_id)
            ->where('competition_id', $match->competition_id)
            ->orderByDesc('kickoff_at')
            ->get();

        return response()->json([
            'home' => [
                'team' => $match->homeTeam,
                'general' => $this->calculateStats($match->home_team_id, $homeGeneral),
                'home_only' => $this->calculateStats($match->home_team_id, $homeAtHome),
            ],
            'away' => [
                'team' => $match->awayTeam,
                'general' => $this->calculateStats($match->away_team_id, $awayGeneral),
                'away_only' => $this->calculateStats($match->away_team_id, $awayAway),
            ],
        ]);
    }

    public function summary($id)
    {
        $match = MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->findOrFail($id);

        $teamStats = TeamMatchStat::where('match_id', $id)
            ->with('team')
            ->get();

        $playerStats = PlayerMatchStat::where('match_id', $id)
            ->with(['player', 'team'])
            ->orderByDesc('rating')
            ->get();

        return response()->json([
            'match' => $match,
            'team_stats' => $teamStats,
            'player_stats' => $playerStats,
        ]);
    }
}