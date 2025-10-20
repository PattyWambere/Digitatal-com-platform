<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UssdSession extends Model
{
    // Disable auto-incrementing because we use UUIDs
    public $incrementing = false;

    // Set primary key type to string
    protected $keyType = 'string';

    // Allow mass assignment on these fields
    protected $fillable = [
        'id',
        'phone',
        'session_id',
        'current_step',
        'data',
        'is_active',
    ];

    // Cast fields to correct types
    protected $casts = [
        'data' => 'array',
        'is_active' => 'boolean',
    ];

    // Automatically generate a UUID when creating a new model
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->id = (string) Str::uuid();
        });
    }
}
