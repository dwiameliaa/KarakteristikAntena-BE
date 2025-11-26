<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Measurement extends Model
{
    protected $fillable = ['filename', 'sudut', 'gain'];

    protected $casts = [
    'sudut' => 'array',
    'gain' => 'array',
];

}
