<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerSeasonStat extends Model
{
    protected $fillable = [
        'player_id',
        'competition_id',
        'matches_played',
        'goals',
        'assists',
        'minutes',
        'raw_stats',
    ];

    protected $casts = [
        'raw_stats' => 'array',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }
}