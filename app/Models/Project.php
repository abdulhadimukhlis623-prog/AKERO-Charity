<?php
// app/Models/Project.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'donor_id',
        'title',
        'slug',
        'short_description',
        'full_description',
        'details_text',
        'start_date',
        'end_date',
        'beneficiaries',
        'status',
        'image',
        'beneficiaries_limit',
        'beneficiary_selection_type',
        'expected_beneficiary_count',
    ];

    protected $casts = [
        'beneficiaries_limit' => 'integer',
        'expected_beneficiary_count' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            $project->slug = Str::slug($project->title);
            
            // If number selection type, set beneficiaries_limit to null
            if ($project->beneficiary_selection_type === 'number') {
                $project->beneficiaries_limit = null;
            }
            
            // Ensure expected_beneficiary_count is integer
            if ($project->beneficiary_selection_type === 'number' && $project->expected_beneficiary_count) {
                $project->expected_beneficiary_count = (int)$project->expected_beneficiary_count;
            }
        });

        static::updating(function ($project) {
            $project->slug = Str::slug($project->title);
            
            // If switching to number selection, clear beneficiaries_limit
            if ($project->beneficiary_selection_type === 'number') {
                $project->beneficiaries_limit = null;
            }
            
            // Ensure expected_beneficiary_count is integer
            if ($project->beneficiary_selection_type === 'number' && $project->expected_beneficiary_count) {
                $project->expected_beneficiary_count = (int)$project->expected_beneficiary_count;
            }
        });

        static::saving(function ($project) {
            $project->status = self::calculateStatus(
                $project->start_date,
                $project->end_date
            );
        });
    }

    public static function calculateStatus($start, $end)
    {
        $today = Carbon::today();

        if ($start && $today->lt(Carbon::parse($start))) {
            return 'planned';
        }

        if ($start && $end &&
            $today->between(Carbon::parse($start), Carbon::parse($end))) {
            return 'ongoing';
        }

        if ($end && $today->gt(Carbon::parse($end))) {
            return 'completed';
        }

        return 'planned';
    }

    public function getStatusAttribute($value)
    {
        return self::calculateStatus(
            $this->start_date,
            $this->end_date
        );
    }

    // ========== RELATIONS ==========
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function provinces()
    {
        return $this->belongsToMany(Province::class);
    }
    
    public function beneficiaries()
    {
        return $this->belongsToMany(Beneficiary::class, 'beneficiary_project')
                    ->withPivot('assigned_staff_id', 'assistance_type', 'notes', 'assigned_date', 'id')
                    ->withTimestamps();
    }

    public function staffMembers()
    {
        return $this->hasManyThrough(
            Staff::class,
            \App\Models\BeneficiaryProject::class,
            'project_id',
            'id',
            'id',
            'assigned_staff_id'
        )->distinct();
    }

    public function beneficiaryAssignments()
    {
        return $this->hasMany(\App\Models\BeneficiaryProject::class);
    }

    // ========== HELPER METHODS ==========
    
    public function getTotalBeneficiariesCountAttribute()
    {
        if ($this->beneficiary_selection_type === 'number') {
            return (int)($this->expected_beneficiary_count ?? 0);
        }
        
        return $this->beneficiaryAssignments()
                    ->distinct('beneficiary_id')
                    ->count('beneficiary_id');
    }

    public function getSelectionTypeLabelAttribute()
    {
        return $this->beneficiary_selection_type === 'list' 
            ? 'Select from List' 
            : 'Enter Number Only';
    }

    public function getSelectionTypeBadgeClassAttribute()
    {
        return $this->beneficiary_selection_type === 'list' 
            ? 'bg-info' 
            : 'bg-warning';
    }

    public function isListSelection()
    {
        return $this->beneficiary_selection_type === 'list';
    }

    public function isNumberSelection()
    {
        return $this->beneficiary_selection_type === 'number';
    }

    public function getBeneficiaryDisplayTextAttribute()
    {
        if ($this->isNumberSelection()) {
            return number_format((int)$this->expected_beneficiary_count) . ' (Expected)';
        }
        
        $count = $this->total_beneficiaries_count;
        return number_format($count) . ' Assigned';
    }

    public function getRemainingSlotsAttribute()
    {
        if ($this->isNumberSelection()) {
            return 0;
        }
        
        $assigned = $this->total_beneficiaries_count;
        $limit = $this->beneficiaries_limit ?? 0;
            
        return max(0, $limit - $assigned);
    }

    public function getBeneficiaryProgressPercentageAttribute()
    {
        if ($this->isNumberSelection()) {
            return 0;
        }
        
        $limit = $this->beneficiaries_limit ?? 1;
        $assigned = $this->total_beneficiaries_count;
            
        return min(100, round(($assigned / $limit) * 100));
    }

    public function getBeneficiaryProgressClassAttribute()
    {
        $percentage = $this->beneficiary_progress_percentage;
        
        if ($percentage >= 100) {
            return 'bg-danger';
        }
        if ($percentage >= 80) {
            return 'bg-warning';
        }
        return 'bg-success';
    }

    public function gallery()
    {
        return $this->hasMany(Gallery::class, 'project_id');
    }

    public function getAllGalleryImagesAttribute()
    {
        $allImages = [];
        foreach ($this->gallery as $gallery) {
            if ($gallery->images && is_array($gallery->images)) {
                $allImages = array_merge($allImages, $gallery->images);
            }
        }
        return $allImages;
    }
    
    public function scopeListSelection($query)
    {
        return $query->where('beneficiary_selection_type', 'list');
    }

    public function scopeNumberSelection($query)
    {
        return $query->where('beneficiary_selection_type', 'number');
    }
}