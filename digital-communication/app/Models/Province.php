<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Province extends Model
{
    protected $table = 'provinces';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'province'];

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
}
