<?php

namespace App\Console\Commands;

use App\Models\ImportRun;
use App\Models\MatchModel;
use App\Models\PlayerMatchStat;
use App\Models\Team;
use App\Services\TheStatsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportPlayerMatchStatsCommand extends Command
{
    protected $signature = 'import:player-match-stats {--current-season}';
    protected $description = 'Import player match statistics';


    public function handle(TheStatsApiService $api): int
    {
        $run = ImportRun::create([
            'type' => 'player-match-stats',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
        $matches = MatchModel::query()
            ->where('status', 'finished')
            ->when($this->option('current-season'), function ($query) {
                $query->whereHas('season', function ($seasonQuery) {
                    $seasonQuery->where('start_year', now()->year)
                        ->orWhere('end_year', now()->year);
                });
            })
            ->get();

            foreach ($matches as $match) {
                $this->info("Importando players de: {$match->thestatsapi_id}");

                try {
                    $response = $api->get('/football/matches/' . $match->thestatsapi_id . '/player-stats');
                    $players = $response['data'] ?? [];

                    foreach ($players as $item) {

                        $team = Team::where('thestatsapi_id', $item['team_id'])->first();

                        if (! $team) {
                            continue;
                        }

                        $existing = PlayerMatchStat::where('match_id', $match->id)
                            ->where('player_id', $item['player_id'])
                            ->first();

                        PlayerMatchStat::updateOrCreate(
                            [
                                'match_id' => $match->id,
                                'player_id' => $item['player_id'],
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

                    Log::error('Error importando player stats', [
                        'match_id' => $match->id,
                        'error' => $e->getMessage(),
                    ]);

                    $this->warn("Error en match {$match->thestatsapi_id}");
                }
            }

            $run->update([
                'status' => $run->errors > 0 ? 'partial' : 'success',
                'finished_at' => now(),
            ]);

            $this->info('Player stats importados correctamente.');

            return self::SUCCESS;

        } catch (\Throwable $e) {

            Log::error('Error general player stats', [
                'error' => $e->getMessage(),
            ]);

            $run->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => $e->getMessage(),
            ]);

            $this->error('Error en player stats: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}