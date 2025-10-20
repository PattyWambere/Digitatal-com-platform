<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Idea extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'resident_id',
        'village_id',
        'idea',
        'anonymous',
        'current_level',
        'current_level_id',
        'status',
        'reviewed_at',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    protected $casts = [
        'reviewed_at' => 'datetime',
        'anonymous' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = (string) Str::uuid();
        });
    }

    // 🔁 Relationship: idea belongs to a resident
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    // 🔁 Relationship: idea belongs to a village
    public function village()
    {
        return $this->belongsTo(Village::class);
    }
}
