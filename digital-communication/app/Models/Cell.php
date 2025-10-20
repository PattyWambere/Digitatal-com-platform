<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cell extends Model
{
    protected $table = 'cells';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'cell', 'sector_id'];

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function villages(): HasMany
    {
        return $this->hasMany(Village::class);
    }
}
