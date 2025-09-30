<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barracks extends Model
{
    protected $fillable = [
        'barracks_name_sinhala',
        'barracks_name_english'
    ];

    public function officers()
    {
        return $this->hasMany(Officer::class);
    }
}
