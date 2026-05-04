<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;

class MatchController extends Controller
{
    public function index()
    {
        return MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->orderByDesc('kickoff_at')
            ->limit(20)
            ->get();
    }

    public function upcoming()
    {
        return MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->where('status', '!=', 'finished')
            ->orderBy('kickoff_at')
            ->limit(12)
            ->get();
    }

    public function finished()
    {
        return MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->where('status', 'finished')
            ->orderByDesc('kickoff_at')
            ->limit(30)
            ->get();
    }
    public function show($id)
    {
        return MatchModel::with(['homeTeam', 'awayTeam', 'competition', 'season'])
            ->findOrFail($id);
    }
}