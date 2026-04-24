<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Beneficiary extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'full_name',
        'father_name',
        'date_of_birth',
        'gender',
        'tazkira_number',
        'province_id',
        'district_id',
        'village_id',
        'phone_number',
        'photo',
        'registered_by',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'status' => 'boolean',
    ];

    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    // Relations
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

    public function registeredBy()
    {
        return $this->belongsTo(Staff::class, 'registered_by');
    }

    /**
     * Projects this beneficiary is assigned to
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'beneficiary_project')
                    ->withPivot('assigned_staff_id', 'assistance_type', 'notes', 'assigned_date', 'id')
                    ->withTimestamps();
    }

    /**
     * Staff member assigned to this beneficiary for a specific project
     */
    public function assignedStaff()
    {
        return $this->belongsToMany(Staff::class, 'beneficiary_project', 'beneficiary_id', 'assigned_staff_id')
                    ->withPivot('project_id', 'assistance_type', 'notes');
    }

    /**
     * Get all assignments for this beneficiary
     */
    public function assignments()
    {
        return $this->hasMany(\App\Models\BeneficiaryProject::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('full_name', 'like', "%{$search}%")
                     ->orWhere('father_name', 'like', "%{$search}%")
                     ->orWhere('tazkira_number', 'like', "%{$search}%")
                     ->orWhere('phone_number', 'like', "%{$search}%");
    }
}