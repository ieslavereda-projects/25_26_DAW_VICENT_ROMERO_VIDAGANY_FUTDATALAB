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
}