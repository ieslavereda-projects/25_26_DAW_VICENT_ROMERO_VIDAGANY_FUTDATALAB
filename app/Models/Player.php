<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'thestatsapi_id',
        'team_id',
        'name',
        'firstname',
        'lastname',
        'position',
        'nationality',
        'birthdate',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function matchStats()
    {
        return $this->hasMany(PlayerMatchStat::class);
    }

    public function seasonStats()
    {
        return $this->hasMany(PlayerSeasonStat::class);
    }
}