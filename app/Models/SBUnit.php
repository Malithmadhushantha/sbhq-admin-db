<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SBUnit extends Model
{
    protected $table = 'sb_units';

    protected $fillable = [
        'province',
        'unit_code',
        'unit_name_sinhala',
        'unit_name_english',
        'unit_telephone',
        'unit_email',
        'officer_in_charge_rank_name',
        'officer_in_charge_telephone',
        'under_provincial_oic'
    ];

    // Sri Lankan provinces list
    public static function getProvinces()
    {
        return [
            'Western Province' => 'බස්නාහිර පළාත',
            'Central Province' => 'මධ්‍යම පළාත',
            'Southern Province' => 'දකුණු පළාත',
            'Northern Province' => 'උතුරු පළාත',
            'Eastern Province' => 'නැගෙනහිර පළාත',
            'North Western Province' => 'වයඹ පළාත',
            'North Central Province' => 'උතුරු මැද පළාත',
            'Uva Province' => 'ඌව පළාත',
            'Sabaragamuwa Province' => 'සබරගමුව පළාත'
        ];
    }
}
