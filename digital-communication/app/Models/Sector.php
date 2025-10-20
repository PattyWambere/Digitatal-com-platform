<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sector extends Model
{
    protected $table = 'sectors';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'sector', 'district_id'];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function cells(): HasMany
    {
        return $this->hasMany(Cell::class);
    }
}
