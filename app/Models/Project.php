<?php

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
        'beneficiaries', // Keep this for backward compatibility, but we'll use relations
        'status',
        'image',
        'beneficiaries_limit',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            $project->slug = Str::slug($project->title);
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
    
    /**
     * Get all beneficiaries associated with this project
     * Each beneficiary has pivot data including assigned staff
     */
    public function beneficiaries()
    {
        return $this->belongsToMany(Beneficiary::class, 'beneficiary_project')
                    ->withPivot('assigned_staff_id', 'assistance_type', 'notes', 'assigned_date', 'id')
                    ->withTimestamps();
    }

    /**
     * Get all staff members associated with beneficiaries in this project
     * This is a through relationship
     */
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

    /**
     * Get the pivot records for this project
     */
    public function beneficiaryAssignments()
    {
        return $this->hasMany(\App\Models\BeneficiaryProject::class);
    }
}