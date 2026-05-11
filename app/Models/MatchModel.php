<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchModel extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'thestatsapi_id',
        'source',
        'competition_id',
        'season_id',
        'matchday',
        'home_team_id',
        'away_team_id',
        'kickoff_at',
        'status',
        'home_score',
        'away_score',
    ];

    protected $casts = [
        'kickoff_at' => 'datetime',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function season()
    {
        return $this->belongsTo(Season::class);
    }

    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function teamStats()
    {
        return $this->hasMany(TeamMatchStat::class, 'match_id');
    }

    public function playerStats()
    {
        return $this->hasMany(PlayerMatchStat::class, 'match_id');
    }
}