<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodAlert extends Model
{
    protected $fillable = [
        'status',
        'description',
    ];
}
