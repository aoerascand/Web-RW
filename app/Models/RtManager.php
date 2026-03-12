<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RtManager extends Model
{
    protected $fillable = [
        'rt_number',
        'name',
        'photo',
    ];
}
