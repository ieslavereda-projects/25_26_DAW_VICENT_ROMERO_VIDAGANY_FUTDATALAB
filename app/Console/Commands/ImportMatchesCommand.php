<?php

namespace App\Console\Commands;

use App\Models\ImportRun;
use App\Models\MatchModel;
use App\Models\Season;
use App\Models\Team;
use App\Services\TheStatsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class ImportMatchesCommand extends Command
{
    protected $signature = 'import:matches';

    protected $description = 'Import matches by season from TheStatsAPI';

    public function handle(TheStatsApiService $api): int
    {
        $run = ImportRun::create([
            'type' => 'matches',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            $seasons = Season::with('competition')->get();

            foreach ($seasons as $season) {
                $this->info("Importando partidos de: {$season->competition->name} {$season->name}");

                $api->getMatchesBySeason(
                    $season->thestatsapi_id,
                    $season->competition->thestatsapi_id,
                    function (array $item) use ($season, $run) {
                        $homeTeamData = $item['home_team'] ?? null;
                        $awayTeamData = $item['away_team'] ?? null;

                        $homeTeam = $this->findOrCreateTeam($homeTeamData);
                        $awayTeam = $this->findOrCreateTeam($awayTeamData);

                        if ($homeTeam) {
                            $homeTeam->seasons()->syncWithoutDetaching([$season->id]);
                        }

                        if ($awayTeam) {
                            $awayTeam->seasons()->syncWithoutDetaching([$season->id]);
                        }

                        $existing = MatchModel::where('thestatsapi_id', $item['id'])->first();

                        MatchModel::updateOrCreate(
                            ['thestatsapi_id' => $item['id']],
                            [
                                'competition_id' => $season->competition_id,
                                'season_id' => $season->id,
                                'matchday' => $item['matchday'] ?? null,
                                'home_team_id' => $homeTeam?->id,
                                'away_team_id' => $awayTeam?->id,
                                'kickoff_at' => $this->parseDate($item),
                                'status' => $item['status'] ?? null,
                                'home_score' => $item['score']['home'] ?? null,
                                'away_score' => $item['score']['away'] ?? null,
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

            $this->info('Partidos importados correctamente.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('Error importando partidos', [
                'error' => $e->getMessage(),
            ]);

            $run->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => $e->getMessage(),
            ]);

            $this->error('Error en importación de partidos: ' . $e->getMessage());

            return self::FAILURE;
        }
    }

    private function findOrCreateTeam(?array $teamData): ?Team
    {
        if (! $teamData || ! isset($teamData['id'])) {
            return null;
        }

        return Team::updateOrCreate(
            ['thestatsapi_id' => $teamData['id']],
            [
                'name' => $teamData['name'] ?? 'Unknown',
                'short_name' => $teamData['short_name'] ?? null,
                'country' => is_array($teamData['country'] ?? null)
                    ? ($teamData['country']['name'] ?? null)
                    : ($teamData['country'] ?? null),
                'logo_url' => $teamData['logo'] ?? $teamData['logo_url'] ?? null,
            ]
        );
    }

    private function parseDate(array $item): ?Carbon
    {
        $date = $item['utc_date']
            ?? $item['kickoff']
            ?? $item['date']
            ?? $item['start_time']
            ?? $item['datetime']
            ?? null;

        return $date ? Carbon::parse($date) : null;
    }
}