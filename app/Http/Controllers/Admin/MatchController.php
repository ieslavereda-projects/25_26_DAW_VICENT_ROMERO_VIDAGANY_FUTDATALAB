<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\MatchModel;
use App\Models\Season;
use App\Models\Team;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function create()
    {
        return view('admin.matches.create', [
            'competitions' => Competition::all(),
            'seasons' => Season::with('competition')->get(),
            'teams' => Team::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'competition_id' => ['required', 'exists:competitions,id'],
            'season_id' => ['required', 'exists:seasons,id'],
            'matchday' => ['required', 'integer', 'min:1', 'max:38'],
            'home_team_id' => ['required', 'exists:teams,id', 'different:away_team_id'],
            'away_team_id' => ['required', 'exists:teams,id'],
            'kickoff_at' => ['required', 'date'],
        ]);

        MatchModel::create([
            'thestatsapi_id' => 'manual_' . uniqid(),
            'source' => 'manual',
            'competition_id' => $validated['competition_id'],
            'season_id' => $validated['season_id'],
            'matchday' => $validated['matchday'],
            'home_team_id' => $validated['home_team_id'],
            'away_team_id' => $validated['away_team_id'],
            'kickoff_at' => $validated['kickoff_at'],
            'status' => 'scheduled',
            'home_score' => null,
            'away_score' => null,
        ]);

        return redirect()
            ->route('admin.matches.create')
            ->with('success', 'Partido futuro creado correctamente.');
    }
}