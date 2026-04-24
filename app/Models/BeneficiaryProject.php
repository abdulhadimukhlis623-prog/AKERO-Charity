<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeneficiaryProject extends Model
{
    protected $table = 'beneficiary_project';

    protected $fillable = [
        'project_id',
        'beneficiary_id',
        'assigned_staff_id',
        'assistance_type',
        'notes',
        'assigned_date',
    ];

    protected $casts = [
        'assigned_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function assignedStaff()
    {
        return $this->belongsTo(Staff::class, 'assigned_staff_id');
    }
}