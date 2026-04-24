<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = [
        'province_id',
        'district_id',
        'village_id',
        'first_name',
        'last_name',
        'phone',
        'email',
        'position',
        'hire_date',
        'salary',
        'photo',
        'status',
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

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Beneficiaries assigned to this staff member (through projects)
     */
    public function beneficiaries()
    {
        return $this->belongsToMany(Beneficiary::class, 'beneficiary_project', 'assigned_staff_id', 'beneficiary_id')
                    ->withPivot('project_id', 'assistance_type', 'notes')
                    ->withTimestamps();
    }

    /**
     * Projects where this staff member is assigned to beneficiaries
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'beneficiary_project', 'assigned_staff_id', 'project_id')
                    ->withPivot('beneficiary_id', 'assistance_type', 'notes')
                    ->withTimestamps();
    }

    /**
     * Get full name attribute
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}