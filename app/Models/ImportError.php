<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportError extends Model
{
    protected $fillable = [
        'import_run_id',
        'resource_type',
        'resource_external_id',
        'message',
        'context',
    ];

    protected $casts = [
        'context' => 'array',
    ];

    public function importRun()
    {
        return $this->belongsTo(ImportRun::class);
    }
}