<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    protected $fillable = [
        'thestatsapi_id',
        'competition_id',
        'name',
        'start_year',
        'end_year',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_season');
    }

    public function matches()
    {
        return $this->hasMany(MatchModel::class);
    }
}