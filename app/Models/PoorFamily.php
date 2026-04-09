<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoorFamily extends Model
{
    protected $fillable = [
        'family_code',
        'head_name',
        'father_name',
        'tazkira_number',
        'phone',
        'province_id',
        'district_id',
        'village_id',
        'family_members_count',
        'monthly_income',
        'house_status',
        'priority_level',
        'photo',
        'description',
        'status',
        'created_by'
    ];

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'created_by');
    }
}