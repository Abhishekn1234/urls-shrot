<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Url extends Model
{
    protected $fillable = [
        'long_url',
        'code',
        'short_url',
        'expires_at',
    ];

   
    protected $casts = [
        'expires_at' => 'datetime',
    ];
}

