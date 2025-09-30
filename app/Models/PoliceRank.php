<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoliceRank extends Model
{
    protected $table = 'police_ranks';

    protected $fillable = [
        'sinhala_rank',
        'english_rank',
        'rank_order'
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'rank', 'english_rank');
    }

    public function officers()
    {
        return $this->hasMany(Officer::class, 'police_rank_id');
    }
}
