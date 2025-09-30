<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Officer extends Model
{
    protected $fillable = [
        'police_rank_id',
        'office_number',
        'full_name_sinhala',
        'name_with_initials_sinhala',
        'attached_location',
        'branch_id',
        'attached_duty',
        'other_notes',
        'whatsapp_number',
        'mobile_number',
        'email_address',
        'permanent_address',
        'permanent_address_police_division',
        'temporary_address',
        'temporary_address_police_division',
        'duty_reporting_from',
        'barracks_id',
        'quarters_id',
        'duty_status',
        'availability_for_other_duty',
        'date_of_birth',
        'national_id',
        'service_joining_date',
        'police_id_number',
        'widow_orphan_number',
        'academic_status',
        'marital_status',
        'ethnicity',
        'religion',
        'blood_type',
        'officer_status',
        'officer_availability_status'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'service_joining_date' => 'date'
    ];

    public function policeRank()
    {
        return $this->belongsTo(PoliceRank::class);
    }

    public function branch()
    {
        return $this->belongsTo(BranchList::class);
    }

    public function barracks()
    {
        return $this->belongsTo(Barracks::class);
    }

    public function quarters()
    {
        return $this->belongsTo(PoliceQuarters::class);
    }
}
