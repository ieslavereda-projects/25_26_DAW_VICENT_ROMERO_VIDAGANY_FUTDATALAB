<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;
use App\Models\Player;
use App\Models\Team;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'matchesCount' => MatchModel::count(),
            'teamsCount' => Team::count(),
            'playersCount' => Player::count(),
        ]);
    }
}