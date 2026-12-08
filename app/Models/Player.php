<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
     protected $fillable = [
        'name',
        'age',
        'shirt_number',
        'matches_played',
        'restricted',
        'club_id',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }
    
}
