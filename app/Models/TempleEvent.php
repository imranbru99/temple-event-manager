<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempleEvent extends Model
{
    protected $table = 'temple_events';

    protected $fillable = ['program_name', 'meets_on', 'hall_name', 'priest_name', 'expected', 'confirmed', 'plan'];

    protected $casts = ['meets_on' => 'datetime', 'confirmed' => 'boolean'];
}
