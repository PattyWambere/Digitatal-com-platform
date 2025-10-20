<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProblemReport extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'resident_id',
        'village_id',
        'problem_type',
        'time',
        'location',
        'description',
        'status',
        'current_level',
        'current_level_id',
        'anonymous',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->id = (string) Str::uuid();
        });
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    public function currentLeader()
    {
        return $this->belongsTo(Leader::class, 'current_level_id');
    }
}
