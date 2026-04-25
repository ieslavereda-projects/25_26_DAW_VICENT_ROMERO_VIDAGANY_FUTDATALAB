<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMatchStat extends Model
{
    protected $fillable = [
        'match_id',
        'team_id',
        'possession',
        'shots',
        'shots_on_target',
        'corners',
        'fouls',
        'yellow_cards',
        'red_cards',
        'raw_stats',
    ];

    protected $casts = [
        'raw_stats' => 'array',
    ];

    public function match()
    {
        return $this->belongsTo(MatchModel::class, 'match_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}