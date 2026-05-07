<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Job extends Model
{
    protected $table = 'jobs';
    
    protected $fillable = [
        'title', 'slug', 'description', 'responsibilities', 'requirements', 'benefits',
        'employment_type', 'experience_level', 'gender_preference', 'province_id',
        'district_id', 'address', 'salary_min', 'salary_max', 'currency', 'vacancies',
        'application_deadline', 'is_active', 'is_featured', 'status', 'views_count', 
        'applications_count', 'salary_range'
    ];

    protected $casts = [
        'application_deadline' => 'date',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($job) {
            $job->slug = Str::slug($job->title) . '-' . uniqid();
            if (!isset($job->views_count)) $job->views_count = 0;
            if (!isset($job->applications_count)) $job->applications_count = 0;
        });
        
        static::updating(function ($job) {
            if ($job->isDirty('title')) {
                $job->slug = Str::slug($job->title) . '-' . uniqid();
            }
        });
    }

    // Relationships
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('status', 'published')
                     ->where('application_deadline', '>=', Carbon::today());
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Accessors
    public function getSalaryRangeAttribute()
    {
        if ($this->salary_min && $this->salary_max) {
            return $this->getCurrencySymbol() . number_format($this->salary_min) . ' - ' . 
                   $this->getCurrencySymbol() . number_format($this->salary_max);
        } elseif ($this->salary_min) {
            return $this->getCurrencySymbol() . number_format($this->salary_min) . '+';
        } elseif ($this->salary_max) {
            return 'Up to ' . $this->getCurrencySymbol() . number_format($this->salary_max);
        }
        return 'Negotiable';
    }

    public function getCurrencySymbol()
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'JPY' => '¥',
        ];
        return $symbols[$this->currency] ?? $this->currency;
    }

    public function getEmploymentTypeLabelAttribute()
    {
        $types = [
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'contract' => 'Contract',
            'internship' => 'Internship',
            'remote' => 'Remote'
        ];
        return $types[$this->employment_type] ?? $this->employment_type;
    }

    public function getExperienceLevelLabelAttribute()
    {
        $levels = [
            'entry' => 'Entry Level',
            'junior' => 'Junior',
            'mid' => 'Mid Level',
            'senior' => 'Senior',
            'lead' => 'Lead'
        ];
        return $levels[$this->experience_level] ?? $this->experience_level;
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'published' => '<span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle me-1"></i> Published</span>',
            'draft' => '<span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill"><i class="bi bi-pencil-square me-1"></i> Draft</span>',
            'closed' => '<span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill"><i class="bi bi-lock-fill me-1"></i> Closed</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>'
        };
    }

    public function isOpenForApplications()
    {
        return $this->status === 'published' && 
               $this->is_active && 
               $this->application_deadline && 
               $this->application_deadline->isFuture();
    }

    public function getDaysLeftAttribute()
    {
        if (!$this->application_deadline || $this->application_deadline->isPast()) {
            return 0;
        }
        return Carbon::today()->diffInDays($this->application_deadline);
    }
}