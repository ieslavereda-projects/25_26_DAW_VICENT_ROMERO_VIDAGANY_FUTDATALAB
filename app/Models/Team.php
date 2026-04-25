<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'thestatsapi_id',
        'competition_id',
        'name',
        'short_name',
        'country',
        'logo_url',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function players()
    {
        return $this->hasMany(Player::class);
    }

    public function homeMatches()
    {
        return $this->hasMany(MatchModel::class, 'home_team_id');
    }

    public function awayMatches()
    {
        return $this->hasMany(MatchModel::class, 'away_team_id');
    }

    public function teamMatchStats()
    {
        return $this->hasMany(TeamMatchStat::class);
    }
    public function seasons()
    {
        return $this->belongsToMany(Season::class, 'team_season');
    }
}