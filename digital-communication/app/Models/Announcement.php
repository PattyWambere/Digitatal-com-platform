<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Announcement extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'announcements';

    protected $fillable = [
        'id',
        'title',
        'date',
        'time',
        'location',
        'details',
        'helpline',
        'province_id',
        'district_id',
        'sector_id',
        'cell_id',
        'village_id',
        'created_by',
        'sent_at',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime',
        'sent_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function province() { return $this->belongsTo(Province::class); }
    public function district() { return $this->belongsTo(District::class); }
    public function sector() { return $this->belongsTo(Sector::class); }
    public function cell() { return $this->belongsTo(Cell::class); }
    public function village() { return $this->belongsTo(Village::class); }
    public function creator() { return $this->belongsTo(Leader::class, 'created_by'); }
}
