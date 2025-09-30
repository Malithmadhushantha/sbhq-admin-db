<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchList extends Model
{
    protected $table = 'branches_list';

    protected $fillable = [
        'branch_name',
        'branch_name_sinhala'
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'branch_id');
    }

    public function officers()
    {
        return $this->hasMany(Officer::class, 'branch_id');
    }
}
