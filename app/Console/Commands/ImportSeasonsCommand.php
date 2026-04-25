<?php

namespace App\Console\Commands;

use App\Models\Competition;
use App\Models\ImportRun;
use App\Models\Season;
use App\Services\TheStatsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportSeasonsCommand extends Command
{
    protected $signature = 'import:seasons';
    protected $description = 'Import latest seasons from TheStatsAPI';

    public function handle(TheStatsApiService $api): int
    {
        $run = ImportRun::create([
            'type' => 'seasons',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            $limit = config('futdatalab.years_back', 5);
            $competitions = Competition::all();

            foreach ($competitions as $competition) {
                $this->info("Importando temporadas de: {$competition->name}");

                $seasons = [];

                $api->getSeasonsByCompetition(
                    $competition->thestatsapi_id,
                    function (array $item) use (&$seasons) {
                        $parsedSeason = $this->parseSeasonYears($item['year'] ?? null);

                        if (! $parsedSeason) {
                            return;
                        }

                        $seasons[] = [
                            'id' => $item['id'],
                            'name' => $item['name'] ?? '',
                            'start_year' => $parsedSeason['start_year'],
                            'end_year' => $parsedSeason['end_year'],
                        ];
                    }
                );

                collect($seasons)
                    ->sortByDesc('start_year')
                    ->take($limit)
                    ->each(function (array $season) use ($competition, $run) {
                        $existing = Season::where('thestatsapi_id', $season['id'])->first();

                        Season::updateOrCreate(
                            ['thestatsapi_id' => $season['id']],
                            [
                                'competition_id' => $competition->id,
                                'name' => $season['name'],
                                'start_year' => $season['start_year'],
                                'end_year' => $season['end_year'],
                            ]
                        );

                        $run->increment('processed');

                        $existing
                            ? $run->increment('updated')
                            : $run->increment('created');
                    });
            }

            $run->update([
                'status' => 'success',
                'finished_at' => now(),
            ]);

            $this->info('Temporadas importadas correctamente.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('Error importando temporadas', [
                'error' => $e->getMessage(),
            ]);

            $run->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => $e->getMessage(),
            ]);

            $this->error('Error en importación de temporadas: ' . $e->getMessage());

            return self::FAILURE;
        }
    }

    private function parseSeasonYears(?string $seasonYear): ?array
    {
        if (! $seasonYear) {
            return null;
        }

        if (! preg_match('/(\d{2})\/(\d{2})/', $seasonYear, $matches)) {
            return null;
        }

        $start = (int) $matches[1];
        $end = (int) $matches[2];

        return [
            'start_year' => $start >= 90 ? 1900 + $start : 2000 + $start,
            'end_year' => $end >= 90 ? 1900 + $end : 2000 + $end,
        ];
    }
}