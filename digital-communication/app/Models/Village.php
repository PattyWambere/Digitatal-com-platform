<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Village extends Model
{
    protected $table = 'villages';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'village', 'cell_id'];

    public function cell(): BelongsTo
    {
        return $this->belongsTo(Cell::class);
    }
}
