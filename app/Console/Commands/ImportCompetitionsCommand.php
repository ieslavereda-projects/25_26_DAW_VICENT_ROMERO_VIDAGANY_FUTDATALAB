<?php

namespace App\Console\Commands;

use App\Models\Competition;
use App\Models\ImportRun;
use App\Services\TheStatsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportCompetitionsCommand extends Command
{
    protected $signature = 'import:competitions';
    protected $description = 'Import target competitions from TheStatsAPI';

    public function handle(TheStatsApiService $api): int
    {
        $run = ImportRun::create([
            'type' => 'competitions',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            $targets = config('futdatalab.target_competitions');

            $api->getCompetitions(function (array $item) use ($targets, $run) {
                $name = $item['name'] ?? null;
                $country = $item['country']['name'] ?? $item['country'] ?? null;

                $isTarget = collect($targets)->contains(function ($target) use ($name, $country) {
                    return strtolower($target['name']) === strtolower($name)
                        && strtolower($target['country']) === strtolower($country);
                });

                if (! $isTarget) {
                    return;
                }

                $existing = Competition::where('thestatsapi_id', $item['id'])->first();

                Competition::updateOrCreate(
                    ['thestatsapi_id' => $item['id']],
                    [
                        'name' => $name,
                        'country' => $country,
                        'season_thestatsapi_id' => $item['current_season']['id'] ?? null,
                        'season_name' => $item['current_season']['name'] ?? null,
                    ]
                );

                $run->increment('processed');

                $existing
                    ? $run->increment('updated')
                    : $run->increment('created');
            });

            $run->update([
                'status' => 'success',
                'finished_at' => now(),
            ]);

            $this->info('Competitions imported successfully.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('Competition import failed', [
                'error' => $e->getMessage(),
            ]);

            $run->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => $e->getMessage(),
            ]);

            $this->error('Competition import failed.');

            return self::FAILURE;
        }
    }
}