<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalcHistory extends Model
{
    protected $table = 'calc_history'; 
    
    protected $fillable = [
        'type',
        'input_data',
        'output_data',
    ];

    protected $casts = [
        'input_data'  => 'array',
        'output_data' => 'array',
    ];
}
