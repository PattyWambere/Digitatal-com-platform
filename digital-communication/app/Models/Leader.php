<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Leader extends Authenticatable
{
    use Notifiable;

    public $incrementing = false;
    protected $keyType = 'uuid';

    protected $fillable = [
        'id',
        'full_name',
        'phone',
        'password',
        'level',
        'level_id',
        'is_active',
        'created_by',
        'last_login_at',
        'password_changed_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'password_changed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id = $model->id ?? (string) Str::uuid();
        });
    }

    public function location()
    {
        return match ($this->level) {
            'province' => $this->belongsTo(\App\Models\Province::class, 'level_id'),
            'village' => $this->belongsTo(\App\Models\Village::class, 'level_id'),
            'cell' => $this->belongsTo(\App\Models\Cell::class, 'level_id'),
            'sector' => $this->belongsTo(\App\Models\Sector::class, 'level_id'),
            'district' => $this->belongsTo(\App\Models\District::class, 'level_id'),
            default => null,
        };
    }

    // New relationships for better location access
    public function province()
    {
        return $this->belongsTo(Province::class, 'level_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'level_id');
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class, 'level_id');
    }

    public function cell()
    {
        return $this->belongsTo(Cell::class, 'level_id');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'level_id');
    }

    // Creator relationship
    public function creator()
    {
        return $this->belongsTo(Leader::class, 'created_by');
    }

    // Helper methods for role checking
    public function isProvinceLeader(): bool
    {
        return $this->level === 'province';
    }

    public function isDistrictLeader(): bool
    {
        return $this->level === 'district';
    }

    public function isSectorLeader(): bool
    {
        return $this->level === 'sector';
    }

    public function isCellLeader(): bool
    {
        return $this->level === 'cell';
    }

    public function isVillageLeader(): bool
    {
        return $this->level === 'village';
    }

    // Get location name
    public function getLocationNameAttribute(): ?string
    {
        return $this->location?->name ?? 'Unknown Location';
    }

    // Check if using default password
    public function isUsingDefaultPassword(): bool
    {
        return is_null($this->password_changed_at);
    }

    // Get full location path
    public function getFullLocationPathAttribute(): string
    {
        switch ($this->level) {
            case 'province':
                return $this->province?->province ?? 'Unknown Province';
            case 'district':
                return $this->district?->district ?? 'Unknown District';
            case 'sector':
                $sector = $this->sector;
                $district = $sector?->district;
                return $sector && $district ? "{$sector->sector}, {$district->district}" : 'Unknown Sector';
            case 'cell':
                $cell = $this->cell;
                $sector = $cell?->sector;
                $district = $sector?->district;
                return $cell && $sector && $district ? "{$cell->cell}, {$sector->sector}, {$district->district}" : 'Unknown Cell';
            case 'village':
                $village = $this->village;
                $cell = $village?->cell;
                $sector = $cell?->sector;
                $district = $sector?->district;
                return $village && $cell && $sector && $district ? "{$village->village}, {$cell->cell}, {$sector->sector}, {$district->district}" : 'Unknown Village';
            default:
                return 'Unknown Location';
        }
    }

    protected $hidden = ['password'];
}
