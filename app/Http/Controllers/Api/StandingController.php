<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;

class StandingController extends Controller
{
    public function index()
    {
        return response()->json([
            'laliga' => $this->buildStanding('LaLiga', 'LaLiga 25/26'),
            'premier_league' => $this->buildStanding('Premier League', 'Premier League 25/26'),
        ]);
    }

private function buildStanding(string $competitionName, string $seasonName): array
    {
            $matches = MatchModel::with([
                    'competition',
                    'season',
                    'homeTeam',
                    'awayTeam'
                ])
                ->where('status', 'finished')
                ->whereHas('competition', fn ($q) =>
                    $q->where('name', $competitionName)
                )
                ->whereHas('season', fn ($q) =>
                    $q->where('name', $seasonName)
                )
                ->whereNotNull('home_score')
                ->whereNotNull('away_score')
                ->get();

        $table = [];

        foreach ($matches as $match) {
            $home = $match->homeTeam;
            $away = $match->awayTeam;

            if (!$home || !$away) continue;

            foreach ([$home, $away] as $team) {
                if (!isset($table[$team->id])) {
                    $table[$team->id] = [
                        'team_id' => $team->id,
                        'team_name' => $team->name,
                        'logo_url' => $team->logo_url,
                        'played' => 0,
                        'wins' => 0,
                        'draws' => 0,
                        'losses' => 0,
                        'goals_for' => 0,
                        'goals_against' => 0,
                        'goal_difference' => 0,
                        'points' => 0,
                    ];
                }
            }

            $homeScore = (int) $match->home_score;
            $awayScore = (int) $match->away_score;

            $table[$home->id]['played']++;
            $table[$away->id]['played']++;

            $table[$home->id]['goals_for'] += $homeScore;
            $table[$home->id]['goals_against'] += $awayScore;

            $table[$away->id]['goals_for'] += $awayScore;
            $table[$away->id]['goals_against'] += $homeScore;

            if ($homeScore > $awayScore) {
                $table[$home->id]['wins']++;
                $table[$home->id]['points'] += 3;
                $table[$away->id]['losses']++;
            } elseif ($homeScore < $awayScore) {
                $table[$away->id]['wins']++;
                $table[$away->id]['points'] += 3;
                $table[$home->id]['losses']++;
            } else {
                $table[$home->id]['draws']++;
                $table[$away->id]['draws']++;
                $table[$home->id]['points']++;
                $table[$away->id]['points']++;
            }
        }

        foreach ($table as &$team) {
            $team['goal_difference'] = $team['goals_for'] - $team['goals_against'];
        }

        return collect($table)
            ->sortByDesc('goals_for')
            ->sortByDesc('goal_difference')
            ->sortByDesc('points')
            ->values()
            ->all();
    }
}