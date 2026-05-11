<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerSeasonStat extends Model
{
    protected $fillable = [
        'player_id',
        'team_id',
        'competition_id',
        'season_id',
        'matches_played',
        'minutes',
        'goals',
        'assists',
        'shots',
        'passes',
        'average_rating',
        'raw_stats',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function season()
    {
        return $this->belongsTo(Season::class);
    }
}