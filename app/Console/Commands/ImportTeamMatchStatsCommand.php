<?php

namespace App\Console\Commands;

use App\Models\ImportRun;
use App\Models\MatchModel;
use App\Models\TeamMatchStat;
use App\Services\TheStatsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportTeamMatchStatsCommand extends Command
{
    protected $signature = 'import:team-match-stats';

    protected $description = 'Import team match statistics from TheStatsAPI';

    public function handle(TheStatsApiService $api): int
    {
        $run = ImportRun::create([
            'type' => 'team-match-stats',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            $matches = MatchModel::with(['homeTeam', 'awayTeam', 'season'])
                ->where('status', 'finished')
                ->whereHas('season', function ($query) {
                    $query->where('start_year', now()->year)
                        ->orWhere('end_year', now()->year);
                })
                ->get();

            foreach ($matches as $match) {
                $this->info("Importando stats del partido: {$match->thestatsapi_id}");

                try {
                    $response = $api->getMatchStats($match->thestatsapi_id);
                    $stats = $response['data'] ?? $response;

                    $this->saveStatsForTeam($match, $match->homeTeam, $stats, 'home', $run);
                    $this->saveStatsForTeam($match, $match->awayTeam, $stats, 'away', $run);
                } catch (\Throwable $e) {
                    $run->increment('errors');

                    Log::error('Error importando stats de partido', [
                        'match_id' => $match->id,
                        'thestatsapi_id' => $match->thestatsapi_id,
                        'error' => $e->getMessage(),
                    ]);

                    $this->warn("No se pudieron importar stats de {$match->thestatsapi_id}");
                }
            }

            $run->update([
                'status' => $run->errors > 0 ? 'partial' : 'success',
                'finished_at' => now(),
            ]);

            $this->info('Estadísticas de equipo importadas correctamente.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('Error general importando estadísticas de equipo', [
                'error' => $e->getMessage(),
            ]);

            $run->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => $e->getMessage(),
            ]);

            $this->error('Error en importación de estadísticas de equipo: ' . $e->getMessage());

            return self::FAILURE;
        }
    }

    private function saveStatsForTeam(MatchModel $match, $team, array $stats, string $side, ImportRun $run): void
    {
        if (! $team) {
            return;
        }

        $existing = TeamMatchStat::where('match_id', $match->id)
            ->where('team_id', $team->id)
            ->first();

        TeamMatchStat::updateOrCreate(
            [
                'match_id' => $match->id,
                'team_id' => $team->id,
            ],
            [
                'possession' => $this->stat($stats, [
                    "overview.ball_possession.all.{$side}",
                ]),

                'shots' => $this->stat($stats, [
                    "shots.total_shots.all.{$side}",
                ]),

                'shots_on_target' => $this->stat($stats, [
                    "shots.shots_on_target.all.{$side}",
                ]),

                'corners' => $this->stat($stats, [
                    "overview.corner_kicks.all.{$side}",
                    "attack.corner_kicks.all.{$side}",
                ]),

                'fouls' => $this->stat($stats, [
                    "overview.fouls.all.{$side}",
                ]),

                'yellow_cards' => $this->stat($stats, [
                    "overview.yellow_cards.all.{$side}",
                ]),

                'red_cards' => $this->stat($stats, [
                    "overview.red_cards.all.{$side}",
                ]),

                'raw_stats' => [
                    'side' => $side,
                    'team_thestatsapi_id' => $team->thestatsapi_id,
                    'stats' => $stats,
                ],
            ]
        );

        $run->increment('processed');

        $existing
            ? $run->increment('updated')
            : $run->increment('created');
    }

    private function stat(array $stats, array $paths): mixed
    {
        foreach ($paths as $path) {
            $value = data_get($stats, $path);

            if ($value !== null) {
                return $value;
            }
        }

        return null;
    }
}