<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'type',
        'participation_rate',
        'voting_rate',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'participation_rate' => 'float',
        'voting_rate' => 'float',
    ];
}
