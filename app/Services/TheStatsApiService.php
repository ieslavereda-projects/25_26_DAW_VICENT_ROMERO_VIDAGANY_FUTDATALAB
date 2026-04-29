<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TheStatsApiService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.thestatsapi.base_url');
        $this->apiKey = config('services.thestatsapi.key');
    }

    protected function client()
    {
        return Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->withToken($this->apiKey)
            ->timeout(30);
    }

    public function get(string $endpoint, array $query = []): array
{
    $response = $this->client()->get($endpoint, $query);

    // Rate limit
    if ($response->status() === 429) {
        Log::warning('Rate limit alcanzado, esperando...', [
            'endpoint' => $endpoint
        ]);

        sleep(config('services.thestatsapi.sleep_on_rate_limit_seconds', 60));

        $response = $this->client()->get($endpoint, $query);
    }

    if (! $response->successful()) {
        Log::error('Error en TheStatsAPI', [
            'endpoint' => $endpoint,
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        throw new \Exception(
            'Error en API externa. Endpoint: ' . $endpoint .
            ' Status: ' . $response->status() .
            ' Body: ' . $response->body()
        );
    }

    return $response->json();
}
    public function paginate(string $endpoint, array $query, callable $callback): void
    {
        $page = 1;

        do {
            $response = $this->get($endpoint, array_merge($query, [
                'page' => $page
            ]));

            $data = $response['data'] ?? [];
            $meta = $response['meta'] ?? [];

            foreach ($data as $item) {
                $callback($item);
            }

            $totalPages = $meta['total_pages'] ?? 1;

            Log::info("Importando página {$page}/{$totalPages}");

            $page++;

        } while ($page <= $totalPages);
    }

    public function getCompetitions(callable $callback): void
    {
        $this->paginate('/football/competitions', [], $callback);
    }

    public function getTeamsByCompetition(string $competitionId, callable $callback): void
    {
        $this->paginate('/football/teams', [
            'competition_id' => $competitionId
        ], $callback);
    }

    public function getMatchesByCompetition(string $competitionId, callable $callback): void
    {
        $this->paginate('/football/matches', [
            'competition_id' => $competitionId
        ], $callback);
    }

    public function getSeasonsByCompetition(string $competitionId, callable $callback): void
    {
        $this->paginate("/football/competitions/{$competitionId}/seasons", [], $callback);
    }

    public function getTeamsBySeason(string $seasonId, string $competitionId, callable $callback): void
    {
        $this->paginate('/football/teams', [
            'competition_id' => $competitionId,
            'season_id' => $seasonId,
        ], $callback);
    }
    public function getMatchesBySeason(string $seasonId, string $competitionId, callable $callback): void
        {
            $this->paginate('/football/matches', [
                'competition_id' => $competitionId,
                'season_id' => $seasonId,
                'status' => 'finished',
                'per_page' => 100,
            ], $callback);
    }

    public function getMatchStats(string $matchId): array
    {
        return $this->get("/football/matches/{$matchId}/stats");
    }

    public function getPlayerMatchStats(string $matchId): array
    {
        return $this->get("/football/matches/{$matchId}/player-stats");
    }
            
}