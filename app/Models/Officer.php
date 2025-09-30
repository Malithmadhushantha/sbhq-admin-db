<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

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
        'special_bureau_attachment_date',
        'special_bureau_hq_attachment_date',
        'branch_attachment_date',
        'current_rank_date',
        'service_confirmation_date',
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
        'service_joining_date' => 'date',
        'special_bureau_attachment_date' => 'date',
        'special_bureau_hq_attachment_date' => 'date',
        'branch_attachment_date' => 'date',
        'current_rank_date' => 'date',
        'service_confirmation_date' => 'date'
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

    // Calculated Fields - Auto-computed based on dates

    /**
     * නිලධාරියාගේ වයස - Age of the officer
     * Time from date of birth to current date
     */
    public function getAgeAttribute()
    {
        if (!$this->date_of_birth) {
            return null;
        }

        $birthDate = Carbon::parse($this->date_of_birth);
        $now = Carbon::now();

        // Check if birth date is in the future
        if ($birthDate->isFuture()) {
            return "අනාගත දිනයකි";
        }

        $diff = $birthDate->diff($now);

        return "{$diff->y} වසර, {$diff->m} මාස, {$diff->d} දින";
    }    /**
     * විශ්‍රාම යාමට නියමිත දිනය - Date of retirement
     * Date when officer turns 60 years old
     */
    public function getRetirementDateAttribute()
    {
        if (!$this->date_of_birth) {
            return null;
        }

        return Carbon::parse($this->date_of_birth)->addYears(60)->format('Y-m-d');
    }

    /**
     * නිලධාරියාගේ සේවා කාලය - Service period of the officer
     * Time from service joining date to current date
     */
    public function getServicePeriodAttribute()
    {
        if (!$this->service_joining_date) {
            return null;
        }

        $joinDate = Carbon::parse($this->service_joining_date);
        $now = Carbon::now();

        // Check if join date is in the future
        if ($joinDate->isFuture()) {
            return "අනාගත දිනයකි";
        }

        $diff = $joinDate->diff($now);

        return "{$diff->y} වසර, {$diff->m} මාස, {$diff->d} දින";
    }        /**
     * විශේෂ කාර්යාංශයෙහි සේවා කාලය - Service period in Special Bureau
     * Time from special bureau attachment date to current date
     */
    public function getSpecialBureauServicePeriodAttribute()
    {
        if (!$this->special_bureau_attachment_date) {
            return null;
        }

        $attachDate = Carbon::parse($this->special_bureau_attachment_date);
        $now = Carbon::now();

        // Check if attachment date is in the future
        if ($attachDate->isFuture()) {
            return "අනාගත දිනයකි";
        }

        $diff = $attachDate->diff($now);

        return "{$diff->y} වසර, {$diff->m} මාස, {$diff->d} දින";
    }

    /**
     * විශේෂ කාර්යාංශ මූලස්ථානයෙහි සේවා කාලය - Service period in Special Bureau HQ
     * Time from special bureau HQ attachment date to current date
     */
    public function getSpecialBureauHqServicePeriodAttribute()
    {
        if (!$this->special_bureau_hq_attachment_date) {
            return null;
        }

        $attachDate = Carbon::parse($this->special_bureau_hq_attachment_date);
        $now = Carbon::now();

        // Check if attachment date is in the future
        if ($attachDate->isFuture()) {
            return "අනාගත දිනයකි";
        }

        $diff = $attachDate->diff($now);

        return "{$diff->y} වසර, {$diff->m} මාස, {$diff->d} දින";
    }    /**
     * බ්රාන්ච් එකෙහි සේවා කාලය - Service period in the branch
     * Time from branch attachment date to current date
     */
    public function getBranchServicePeriodAttribute()
    {
        if (!$this->branch_attachment_date) {
            return null;
        }

        $attachDate = Carbon::parse($this->branch_attachment_date);
        $now = Carbon::now();

        // Check if attachment date is in the future
        if ($attachDate->isFuture()) {
            return "අනාගත දිනයකි";
        }

        $diff = $attachDate->diff($now);

        return "{$diff->y} වසර, {$diff->m} මාස, {$diff->d} දින";
    }

    /**
     * දැනට සිටින නිලයෙහි සිටන සේවා කාලය - Service period in current rank
     * Time from current rank date to current date
     */
    public function getCurrentRankServicePeriodAttribute()
    {
        if (!$this->current_rank_date) {
            return null;
        }

        $rankDate = Carbon::parse($this->current_rank_date);
        $now = Carbon::now();

        // Check if rank date is in the future
        if ($rankDate->isFuture()) {
            return "අනාගත දිනයකි";
        }

        $diff = $rankDate->diff($now);

        return "{$diff->y} වසර, {$diff->m} මාස, {$diff->d} දින";
    }

    /**
     * සේවය ස්ථිර වූ දින සිට වත්මන් දිනට කාලය - Time since service confirmation
     * Time from service confirmation date to current date
     */
    public function getServiceConfirmationPeriodAttribute()
    {
        if (!$this->service_confirmation_date) {
            return null;
        }

        $confirmDate = Carbon::parse($this->service_confirmation_date);
        $now = Carbon::now();

        // Check if confirmation date is in the future
        if ($confirmDate->isFuture()) {
            return "අනාගත දිනයකි";
        }

        $diff = $confirmDate->diff($now);

        return "{$diff->y} වසර, {$diff->m} මාස, {$diff->d} දින";
    }
}
