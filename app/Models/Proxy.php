<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proxy extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip',
        'port',
        'protocol',
        'country',
        'speed',
        'status',
        'last_checked_at'
    ];

    protected $casts = [
        'speed' => 'float',
        'last_checked_at' => 'datetime',
        'status' => 'boolean'
    ];
}
