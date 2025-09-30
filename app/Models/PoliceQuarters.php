<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoliceQuarters extends Model
{
    protected $table = 'police_quarters_list';

    protected $fillable = [
        'quarters_name_sinhala',
        'location_sinhala',
        'quarters_name_english',
        'location_english'
    ];
}
