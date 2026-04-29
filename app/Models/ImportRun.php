<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportRun extends Model
{
    protected $fillable = [
        'type',
        'status',
        'processed',
        'created',
        'updated',
        'errors',
        'started_at',
        'finished_at',
        'message',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function importErrors()
    {
        return $this->hasMany(ImportError::class);
    }
}