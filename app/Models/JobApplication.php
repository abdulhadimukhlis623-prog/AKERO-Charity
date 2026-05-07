<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $table = 'job_applications';
    
    protected $fillable = [
        'job_id', 'full_name', 'email', 'phone', 'current_location', 'experience_years',
        'current_company', 'current_position', 'cover_letter', 'resume_path',
        'portfolio_url', 'linkedin_url', 'status', 'admin_notes', 'reviewed_at', 'reviewed_by'
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'experience_years' => 'integer',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Pending Review',
            'reviewed' => 'Reviewed',
            'shortlisted' => 'Shortlisted',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'reviewed' => 'info',
            'shortlisted' => 'primary',
            'accepted' => 'success',
            'rejected' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusBadgeAttribute()
    {
        return '<span class="badge bg-' . $this->status_color . ' bg-opacity-10 text-' . $this->status_color . ' px-3 py-2 rounded-pill">
                    <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> 
                    ' . $this->status_label . '
                </span>';
    }
}