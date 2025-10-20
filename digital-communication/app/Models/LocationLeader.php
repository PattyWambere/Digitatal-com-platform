<?php

// app/Models/LocationLeader.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationLeader extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = ['id', 'level', 'location_id', 'leader_id'];

    public $incrementing = false;
    protected $keyType = 'string';
}
