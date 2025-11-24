<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Measurement extends Model
{
    protected $fillable = ['filename', 'data'];

    protected $casts = [
        'data' => 'array'
    ];
}
