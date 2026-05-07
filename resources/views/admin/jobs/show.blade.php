@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-eye me-2"></i> Job Details
                </h1>
                <p class="page-subtitle">Complete information about this job position</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.jobs.edit', $job) }}" class="btn-edit">
                    <i class="fas fa-edit"></i>
                    <span>Edit Job</span>
                </a>
                <a href="{{ route('admin.jobs.index') }}" class="btn-secondary-custom">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Jobs</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Status Banner -->
    <div class="status-banner mb-4">
        <div class="d-flex flex-wrap gap-3 align-items-center">
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted">Status:</span>
                {!! $job->status_badge !!}
            </div>
            
            @if($job->is_featured)
                <div class="featured-badge-large">
                    <i class="fas fa-star"></i> Featured Job
                </div>
            @endif
            
            @if(!$job->is_active)
                <div class="inactive-badge">
                    <i class="fas fa-eye-slash"></i> Inactive
                </div>
            @endif
            
            <div class="ms-auto">
                <small class="text-muted">
                    <i class="fas fa-calendar-alt me-1"></i> Posted: {{ $job->created_at ? $job->created_at->format('F d, Y') : 'N/A' }}
                </small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- LEFT COLUMN - Main Content -->
        <div class="col-lg-8">
            <!-- Job Title Section -->
            <div class="detail-card mb-4">
                <div class="detail-card-body">
                    <h1 class="job-title">{{ $job->title }}</h1>
                    <div class="job-meta">
                        <span class="meta-item">
                            <i class="fas fa-briefcase"></i> {{ $job->employment_type_label }}
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-chart-line"></i> {{ $job->experience_level_label }}
                        </span>
                        @if($job->vacancies)
                            <span class="meta-item">
                                <i class="fas fa-users"></i> {{ $job->vacancies }} Vacanc{{ $job->vacancies > 1 ? 'ies' : 'y' }}
                            </span>
                        @endif
                    </div>
                    
                    @if($job->application_deadline)
                        <div class="deadline-alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-check fs-5 me-3"></i>
                                <div>
                                    <strong>Application Deadline:</strong>
                                    {{ $job->application_deadline->format('F d, Y') }}
                                    @if($job->application_deadline->isPast())
                                        <span class="text-danger ms-2">(Passed)</span>
                                    @else
                                        <span class="text-success ms-2">({{ $job->application_deadline->diffForHumans() }})</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Description Card -->
            <div class="detail-card mb-4">
                <div class="detail-card-header">
                    <i class="fas fa-align-left"></i>
                    <h5>Job Description</h5>
                </div>
                <div class="detail-card-body">
                    <div class="description-content">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                </div>
            </div>
            
            <!-- Responsibilities Card -->
            @if($job->responsibilities)
            <div class="detail-card mb-4">
                <div class="detail-card-header">
                    <i class="fas fa-tasks"></i>
                    <h5>Key Responsibilities</h5>
                </div>
                <div class="detail-card-body">
                    <div class="description-content">
                        {!! nl2br(e($job->responsibilities)) !!}
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Requirements Card -->
            @if($job->requirements)
            <div class="detail-card mb-4">
                <div class="detail-card-header">
                    <i class="fas fa-check-circle"></i>
                    <h5>Requirements & Qualifications</h5>
                </div>
                <div class="detail-card-body">
                    <div class="description-content">
                        {!! nl2br(e($job->requirements)) !!}
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Benefits Card -->
            @if($job->benefits)
            <div class="detail-card mb-4">
                <div class="detail-card-header">
                    <i class="fas fa-gift"></i>
                    <h5>Benefits & Perks</h5>
                </div>
                <div class="detail-card-body">
                    <div class="description-content">
                        {!! nl2br(e($job->benefits)) !!}
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- RIGHT COLUMN - Sidebar Information -->
        <div class="col-lg-4">
            <!-- Quick Info Card -->
            <div class="info-sidebar-card mb-4">
                <div class="info-sidebar-header">
                    <i class="fas fa-info-circle"></i>
                    <span>Quick Information</span>
                </div>
                <div class="info-sidebar-body">
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-tag"></i> Job ID
                        </div>
                        <div class="info-value">#{{ $job->id }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-briefcase"></i> Employment Type
                        </div>
                        <div class="info-value">{{ $job->employment_type_label }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-chart-line"></i> Experience Level
                        </div>
                        <div class="info-value">{{ $job->experience_level_label }}</div>
                    </div>
                    @if($job->gender_preference && $job->gender_preference != 'both')
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-venus-mars"></i> Gender Preference
                        </div>
                        <div class="info-value">{{ ucfirst($job->gender_preference) }}</div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-users"></i> Vacancies
                        </div>
                        <div class="info-value">{{ $job->vacancies }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-calendar-plus"></i> Posted Date
                        </div>
                        <div class="info-value">{{ $job->created_at ? $job->created_at->format('M d, Y') : 'N/A' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-calendar-edit"></i> Last Updated
                        </div>
                        <div class="info-value">{{ $job->updated_at ? $job->updated_at->format('M d, Y') : 'N/A' }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Compensation Card -->
            @if($job->salary_min || $job->salary_max)
            <div class="info-sidebar-card mb-4">
                <div class="info-sidebar-header">
                    <i class="fas fa-dollar-sign"></i>
                    <span>Compensation</span>
                </div>
                <div class="info-sidebar-body text-center py-3">
                    <div class="salary-display">
                        <div class="salary-amount">{{ $job->salary_range }}</div>
                        <div class="salary-currency">{{ $job->currency }} per year</div>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Location Card -->
            @if($job->province || $job->address)
            <div class="info-sidebar-card mb-4">
                <div class="info-sidebar-header">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Location</span>
                </div>
                <div class="info-sidebar-body">
                    @if($job->province)
                    <div class="info-row">
                        <div class="info-label">Province</div>
                        <div class="info-value">{{ $job->province->name ?? $job->province_id }}</div>
                    </div>
                    @endif
                    
                    @if($job->district)
                    <div class="info-row">
                        <div class="info-label">District</div>
                        <div class="info-value">{{ $job->district->name ?? $job->district_id }}</div>
                    </div>
                    @endif
                    
                    @if($job->address)
                    <div class="info-row">
                        <div class="info-label">Address</div>
                        <div class="info-value">{{ $job->address }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- Statistics Card -->
            <div class="info-sidebar-card mb-4">
                <div class="info-sidebar-header">
                    <i class="fas fa-chart-line"></i>
                    <span>Statistics</span>
                </div>
                <div class="info-sidebar-body">
                    <div class="stat-row">
                        <div class="stat-item">
                            <i class="fas fa-eye"></i>
                            <div>
                                <span class="stat-label">Total Views</span>
                                <strong class="stat-number">{{ $job->views_count ?? 0 }}</strong>
                            </div>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <span class="stat-label">Applications</span>
                                <strong class="stat-number">{{ $job->applications_count ?? 0 }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons-sidebar">
                <a href="{{ route('admin.jobs.edit', $job) }}" class="btn-action-primary">
                    <i class="fas fa-edit"></i> Edit This Job
                </a>
                <button type="button" class="btn-action-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="fas fa-trash-alt"></i> Delete Job
                </button>
                <a href="{{ route('admin.applications.index', ['job_id' => $job->id]) }}" class="btn-action-secondary">
                    <i class="fas fa-users"></i> View Applications
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i> Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the job <strong>{{ $job->title }}</strong>?</p>
                <p class="text-muted small mb-0">This action cannot be undone. All applications for this job will also be removed.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete Job</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

* {
    font-family: 'Inter', sans-serif;
}

.backend-header {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
}

.page-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}

.page-subtitle {
    color: #64748b;
    margin: 0;
    font-size: 0.85rem;
}

.btn-secondary-custom {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-secondary-custom:hover {
    background: #e2e8f0;
    color: #475569;
    transform: translateX(-2px);
}

.btn-edit {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    color: white;
}

/* Status Banner */
.status-banner {
    background: white;
    border-radius: 20px;
    padding: 15px 25px;
    border: 1px solid #eef2f6;
}

.featured-badge-large {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    background: rgba(255, 193, 7, 0.1);
    border-radius: 50px;
    color: #ffc107;
    font-size: 0.8rem;
    font-weight: 500;
}

.inactive-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    background: rgba(108, 117, 125, 0.1);
    border-radius: 50px;
    color: #6c757d;
    font-size: 0.8rem;
    font-weight: 500;
}

/* Detail Card */
.detail-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    border: 1px solid #eef2f6;
}

.detail-card-header {
    padding: 18px 24px;
    background: #f8fafc;
    border-bottom: 1px solid #eef2f6;
    display: flex;
    align-items: center;
    gap: 10px;
}

.detail-card-header i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.detail-card-header h5 {
    margin: 0;
    font-weight: 600;
    color: #0f172a;
}

.detail-card-body {
    padding: 24px;
}

.job-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
}

.job-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eef2f6;
}

.meta-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 12px;
    background: #f8fafc;
    border-radius: 50px;
    font-size: 0.8rem;
    color: #475569;
}

.meta-item i {
    color: #0d6efd;
}

.deadline-alert {
    background: #f8fafc;
    border-radius: 16px;
    padding: 15px 20px;
    border-left: 4px solid #0d6efd;
}

.description-content {
    line-height: 1.7;
    color: #334155;
}

.description-content p {
    margin-bottom: 1rem;
}

/* Info Sidebar Card */
.info-sidebar-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.info-sidebar-header {
    background: #f8fafc;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.info-sidebar-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.info-sidebar-header span {
    font-weight: 600;
    color: #0f172a;
}

.info-sidebar-body {
    padding: 15px 20px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #eef2f6;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    font-size: 0.8rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 6px;
}

.info-label i {
    font-size: 0.75rem;
    color: #94a3b8;
}

.info-value {
    font-size: 0.85rem;
    font-weight: 500;
    color: #0f172a;
}

/* Salary Display */
.salary-display {
    text-align: center;
}

.salary-amount {
    font-size: 1.8rem;
    font-weight: 800;
    color: #0d6efd;
}

.salary-currency {
    font-size: 0.8rem;
    color: #64748b;
    margin-top: 5px;
}

/* Statistics Row */
.stat-row {
    display: flex;
    gap: 15px;
}

.stat-item {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #f8fafc;
    border-radius: 16px;
}

.stat-item i {
    font-size: 1.3rem;
    color: #0d6efd;
}

.stat-item .stat-label {
    font-size: 0.7rem;
    color: #64748b;
    display: block;
    margin-bottom: 3px;
}

.stat-item .stat-number {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
}

/* Action Buttons Sidebar */
.action-buttons-sidebar {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.btn-action-primary {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
    padding: 12px 20px;
    border-radius: 12px;
    text-align: center;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-action-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    color: white;
}

.btn-action-danger {
    background: #fef2f2;
    color: #dc3545;
    padding: 12px 20px;
    border-radius: 12px;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: none;
    cursor: pointer;
}

.btn-action-danger:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

.btn-action-secondary {
    background: #f1f5f9;
    color: #475569;
    padding: 12px 20px;
    border-radius: 12px;
    text-align: center;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-action-secondary:hover {
    background: #e2e8f0;
    color: #0f172a;
    transform: translateY(-2px);
}

/* Status Badge Styles (if status_badge uses these classes) */
.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-badge.draft {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.status-badge.published {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.status-badge.closed {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

/* Modal Styles */
.modal-content {
    border-radius: 20px;
    border: none;
    overflow: hidden;
}

.modal-header {
    background: #f8fafc;
    border-bottom: 1px solid #eef2f6;
    padding: 20px 24px;
}

.modal-footer {
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
    padding: 16px 24px;
}

/* Responsive */
@media (max-width: 992px) {
    .job-title {
        font-size: 1.5rem;
    }
    
    .salary-amount {
        font-size: 1.5rem;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .detail-card-body {
        padding: 18px;
    }
    
    .job-meta {
        gap: 10px;
    }
    
    .meta-item {
        font-size: 0.7rem;
    }
    
    .stat-row {
        flex-direction: column;
    }
    
    .status-banner .ms-auto {
        margin-left: 0 !important;
        margin-top: 10px;
    }
}
</style>
@endsection