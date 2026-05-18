<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\MatchModel;
use App\Models\Season;
use App\Models\Team;
use Illuminate\Http\Request;


class AdminMatchController extends Controller
{
    public function index()
    {
        $matches = MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->where('status', 'scheduled')
            ->orderBy('kickoff_at')
            ->get();

        return view('admin.dashboard', compact('matches'));
    }

    public function create()
    {
        $teams = Team::with('seasons')->orderBy('name')->get();

        return view('admin.matches.create', [
            'competitions' => Competition::orderBy('name')->get(),
            'seasons' => Season::orderByDesc('start_year')->get(),
            'teams' => $teams,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'competition_id' => ['required', 'exists:competitions,id'],
            'season_id' => ['required', 'exists:seasons,id'],
            'matchday' => ['required', 'integer', 'min:1', 'max:60'],
            'home_team_id' => ['required', 'exists:teams,id'],
            'away_team_id' => [
                'required',
                'exists:teams,id',
                'different:home_team_id',
            ],
            'kickoff_at' => ['required', 'date', 'after:now'],
        ]);

        $season = Season::where('id', $validated['season_id'])
            ->where('competition_id', $validated['competition_id'])
            ->firstOrFail();

        MatchModel::create([
            'thestatsapi_id' => 'manual_' . now()->format('YmdHis') . '_' . $validated['home_team_id'] . '_' . $validated['away_team_id'],
            'source' => 'manual',
            'competition_id' => $validated['competition_id'],
            'season_id' => $season->id,
            'matchday' => $validated['matchday'],
            'home_team_id' => $validated['home_team_id'],
            'away_team_id' => $validated['away_team_id'],
            'kickoff_at' => $validated['kickoff_at'],
            'status' => 'scheduled',
            'home_score' => null,
            'away_score' => null,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Partido futuro creado correctamente.');
    }
}