<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Player;

class PlayerMatchStat extends Model
{
    protected $fillable = [
        'match_id',
        'player_id',
        'team_id',
        'minutes',
        'goals',
        'assists',
        'shots',
        'passes',
        'rating',
        'raw_stats',
    ];

    protected $casts = [
        'raw_stats' => 'array',
    ];

    public function match()
    {
        return $this->belongsTo(MatchModel::class, 'match_id');
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    
}