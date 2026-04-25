<?php

namespace App\Console\Commands;

use App\Models\ImportRun;
use App\Models\Season;
use App\Models\Team;
use App\Services\TheStatsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportTeamsCommand extends Command
{
    protected $signature = 'import:teams';

    protected $description = 'Import teams by season from TheStatsAPI';

    public function handle(TheStatsApiService $api): int
    {
        $run = ImportRun::create([
            'type' => 'teams',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            $seasons = Season::with('competition')->get();

            foreach ($seasons as $season) {
                $this->info("Importando equipos de: {$season->competition->name} {$season->name}");
                
                $api->getTeamsBySeason(
                    $season->thestatsapi_id,
                    $season->competition->thestatsapi_id,
                    function (array $item) use ($season, $run) {
                        $existing = Team::where('thestatsapi_id', $item['id'])->first();

                        $team = Team::updateOrCreate(
                            ['thestatsapi_id' => $item['id']],
                            [
                                'name' => $item['name'] ?? 'Unknown',
                                'short_name' => $item['short_name'] ?? null,
                                'country' => is_array($item['country'] ?? null)
                                    ? ($item['country']['name'] ?? null)
                                    : ($item['country'] ?? null),
                                'logo_url' => $item['logo'] ?? $item['logo_url'] ?? null,
                            ]
                        );

                        $team->seasons()->syncWithoutDetaching([
                            $season->id,
                        ]);

                        $run->increment('processed');

                        $existing
                            ? $run->increment('updated')
                            : $run->increment('created');
                    }
                );
            }

            $run->update([
                'status' => 'success',
                'finished_at' => now(),
            ]);

            $this->info('Equipos importados correctamente.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('Error importando equipos', [
                'error' => $e->getMessage(),
            ]);

            $run->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => $e->getMessage(),
            ]);

            $this->error('Error en importación de equipos: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}