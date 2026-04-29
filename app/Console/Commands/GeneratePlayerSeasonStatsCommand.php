<?php

namespace App\Console\Commands;

use App\Models\PlayerMatchStat;
use App\Models\PlayerSeasonStat;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GeneratePlayerSeasonStatsCommand extends Command
{
    protected $signature = 'generate:player-season-stats';

    protected $description = 'Generate aggregated player season statistics';

    public function handle(): int
    {
        $this->info('Generando estadísticas de temporada de jugadores...');

        // Agrupar stats
        $stats = PlayerMatchStat::query()
            ->join('matches', 'player_match_stats.match_id', '=', 'matches.id')
            ->select(
                'player_match_stats.player_id',
                'player_match_stats.team_id',
                'matches.competition_id',
                'matches.season_id',
                DB::raw('COUNT(*) as matches_played'),
                DB::raw('SUM(player_match_stats.minutes) as minutes'),
                DB::raw('SUM(player_match_stats.goals) as goals'),
                DB::raw('SUM(player_match_stats.assists) as assists'),
                DB::raw('SUM(player_match_stats.shots) as shots'),
                DB::raw('SUM(player_match_stats.passes) as passes'),
                DB::raw('AVG(player_match_stats.rating) as average_rating')
            )
            ->groupBy(
                'player_match_stats.player_id',
                'player_match_stats.team_id',
                'matches.competition_id',
                'matches.season_id'
            )
            ->get();

        $this->info("Registros calculados: {$stats->count()}");

        foreach ($stats as $stat) {
            PlayerSeasonStat::updateOrCreate(
                [
                    'player_id' => $stat->player_id,
                    'competition_id' => $stat->competition_id,
                ],
                [
                    'team_id' => $stat->team_id,
                    'season_id' => $stat->season_id,
                    'matches_played' => $stat->matches_played,
                    'minutes' => $stat->minutes,
                    'goals' => $stat->goals,
                    'assists' => $stat->assists,
                    'shots' => $stat->shots,
                    'passes' => $stat->passes,
                    'average_rating' => round($stat->average_rating, 2),
                ]
            );
        }

        $this->info('Estadísticas de temporada generadas correctamente.');

        return self::SUCCESS;
    }
}