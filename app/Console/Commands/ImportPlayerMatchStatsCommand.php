<?php

namespace App\Console\Commands;

use App\Models\ImportRun;
use App\Models\MatchModel;
use App\Models\Player;
use App\Models\PlayerMatchStat;
use App\Models\Team;
use App\Services\TheStatsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportPlayerMatchStatsCommand extends Command
{
    protected $signature = 'import:player-match-stats {--limit=}';

    protected $description = 'Import player match statistics for current season';

    public function handle(TheStatsApiService $api): int
    {
        $run = ImportRun::create([
            'type' => 'player-match-stats',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            $matchesQuery = MatchModel::with(['season', 'homeTeam', 'awayTeam'])
                ->where('status', 'finished')
                ->whereHas('season', function ($query) {
                    $query->where('start_year', now()->year)
                        ->orWhere('end_year', now()->year);
                });

            if ($this->option('limit')) {
                $matchesQuery->limit((int) $this->option('limit'));
            }

            $matches = $matchesQuery->get();

            $this->info("Partidos encontrados: {$matches->count()}");

            foreach ($matches as $match) {
                $this->info("Importando stats jugadores partido: {$match->thestatsapi_id}");

                try {
                    $response = $api->getPlayerMatchStats($match->thestatsapi_id);
                    $players = $response['data'] ?? [];

                    foreach ($players as $item) {
                        if (! isset($item['player_id'], $item['team_id'])) {
                            continue;
                        }

                        $team = Team::where('thestatsapi_id', $item['team_id'])->first();

                        if (! $team) {
                            continue;
                        }

                        $player = Player::updateOrCreate(
                            ['thestatsapi_id' => $item['player_id']],
                            [
                                'team_id' => $team->id,
                                'name' => $item['player_name'] ?? 'Unknown',
                                'position' => $item['position'] ?? null,
                            ]
                        );

                        $existing = PlayerMatchStat::where('match_id', $match->id)
                            ->where('player_id', $player->id)
                            ->first();

                        PlayerMatchStat::updateOrCreate(
                            [
                                'match_id' => $match->id,
                                'player_id' => $player->id,
                            ],
                            [
                                'team_id' => $team->id,
                                'minutes' => $item['minutes_played'] ?? null,
                                'goals' => data_get($item, 'shooting.goals'),
                                'assists' => data_get($item, 'passing.assists'),
                                'shots' => data_get($item, 'shooting.total_shots'),
                                'passes' => data_get($item, 'passing.total_passes'),
                                'rating' => $item['rating'] ?? null,
                                'raw_stats' => $item,
                            ]
                        );

                        $run->increment('processed');

                        $existing
                            ? $run->increment('updated')
                            : $run->increment('created');
                    }
                } catch (\Throwable $e) {
                    $run->increment('errors');

                    Log::error('Error importando player match stats', [
                        'match_id' => $match->id,
                        'thestatsapi_id' => $match->thestatsapi_id,
                        'error' => $e->getMessage(),
                    ]);

                    $this->warn("Error en partido {$match->thestatsapi_id}: {$e->getMessage()}");
                }
            }

            $run->update([
                'status' => $run->errors > 0 ? 'partial' : 'success',
                'finished_at' => now(),
            ]);

            $this->info('Estadísticas de jugadores importadas correctamente.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('Error general importando player match stats', [
                'error' => $e->getMessage(),
            ]);

            $run->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => $e->getMessage(),
            ]);

            $this->error('Error en importación de estadísticas de jugadores: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}