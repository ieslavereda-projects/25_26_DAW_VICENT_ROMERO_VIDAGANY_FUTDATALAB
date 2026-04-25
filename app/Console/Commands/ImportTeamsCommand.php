<?php

namespace App\Console\Commands;

use App\Models\Competition;
use App\Models\ImportRun;
use App\Models\Team;
use App\Services\TheStatsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportTeamsCommand extends Command
{
    protected $signature = 'import:teams';
    protected $description = 'Import teams from TheStatsAPI';

    public function handle(TheStatsApiService $api): int
    {
        $run = ImportRun::create([
            'type' => 'teams',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            // 1. Ver las competiciones desde mi BD
            $competitions = Competition::all();

            foreach ($competitions as $competition) {

                $this->info("Importando equipos de: {$competition->name}");

                // 2. Llamar a la API
                $api->getTeamsByCompetition(
                    $competition->thestatsapi_id,
                    function (array $item) use ($competition, $run) {

                        $existing = Team::where('thestatsapi_id', $item['id'])->first();

                        // 3. Guardar equipo
                        Team::updateOrCreate(
                            ['thestatsapi_id' => $item['id']],
                            [
                                'competition_id' => $competition->id,
                                'name' => $item['name'] ?? 'Unknown',
                                'short_name' => $item['short_name'] ?? null,
                                'country' => $item['country']['name'] ?? null,
                                'logo_url' => $item['logo'] ?? null,
                            ]
                        );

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

            $this->error('Error en importación de equipos.');

            return self::FAILURE;
        }
    }
}