@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-user-circle me-2"></i> Application Details
                </h1>
                <p class="page-subtitle">Review applicant information and update status</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.applications.index') }}" class="btn-secondary-custom">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Applications</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- LEFT COLUMN - Application Details -->
        <div class="col-lg-8">
            <!-- Personal Information Card -->
            <div class="detail-card mb-4">
                <div class="detail-card-header">
                    <i class="fas fa-user"></i>
                    <h5>Personal Information</h5>
                </div>
                <div class="detail-card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-field">
                                <label>Full Name</label>
                                <div class="field-value">{{ $application->full_name }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-field">
                                <label>Email Address</label>
                                <div class="field-value">
                                    <a href="mailto:{{ $application->email }}">{{ $application->email }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-field">
                                <label>Phone Number</label>
                                <div class="field-value">
                                    <a href="tel:{{ $application->phone }}">{{ $application->phone }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-field">
                                <label>Current Location</label>
                                <div class="field-value">{{ $application->current_location ?? 'Not specified' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Professional Information Card -->
            <div class="detail-card mb-4">
                <div class="detail-card-header">
                    <i class="fas fa-briefcase"></i>
                    <h5>Professional Information</h5>
                </div>
                <div class="detail-card-body">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="info-field">
                                <label>Experience Years</label>
                                <div class="field-value">{{ $application->experience_years }} years</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-field">
                                <label>Current Company</label>
                                <div class="field-value">{{ $application->current_company ?? 'Not specified' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-field">
                                <label>Current Position</label>
                                <div class="field-value">{{ $application->current_position ?? 'Not specified' }}</div>
                            </div>
                        </div>
                    </div>
                    
                    @if($application->portfolio_url || $application->linkedin_url)
                    <div class="row mt-3">
                        @if($application->portfolio_url)
                        <div class="col-md-6">
                            <div class="info-field">
                                <label>Portfolio URL</label>
                                <div class="field-value">
                                    <a href="{{ $application->portfolio_url }}" target="_blank" class="external-link">
                                        <i class="fas fa-external-link-alt"></i> View Portfolio
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($application->linkedin_url)
                        <div class="col-md-6">
                            <div class="info-field">
                                <label>LinkedIn URL</label>
                                <div class="field-value">
                                    <a href="{{ $application->linkedin_url }}" target="_blank" class="external-link">
                                        <i class="fab fa-linkedin"></i> View LinkedIn
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Cover Letter Card -->
            @if($application->cover_letter)
            <div class="detail-card mb-4">
                <div class="detail-card-header">
                    <i class="fas fa-file-alt"></i>
                    <h5>Cover Letter</h5>
                </div>
                <div class="detail-card-body">
                    <div class="cover-letter-content">
                        {!! nl2br(e($application->cover_letter)) !!}
                    </div>
                </div>
            </div>
            @endif

            <!-- Admin Notes Card -->
            @if($application->admin_notes)
            <div class="detail-card mb-4">
                <div class="detail-card-header">
                    <i class="fas fa-sticky-note"></i>
                    <h5>Admin Notes</h5>
                </div>
                <div class="detail-card-body">
                    <div class="admin-notes">
                        {{ $application->admin_notes }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Application Timeline Card -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-clock"></i>
                    <h5>Application Timeline</h5>
                </div>
                <div class="detail-card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-icon bg-primary">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-time">{{ $application->created_at->format('F d, Y \a\t h:i A') }}</div>
                                <div class="timeline-title">Application Submitted</div>
                                <div class="timeline-desc">{{ $application->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        
                        @if($application->reviewed_at)
                        <div class="timeline-item">
                            <div class="timeline-icon bg-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-time">{{ $application->reviewed_at->format('F d, Y \a\t h:i A') }}</div>
                                <div class="timeline-title">Status Updated to {{ $application->status_label }}</div>
                                <div class="timeline-desc">
                                    Reviewed by: {{ $application->reviewer->name ?? 'Admin' }}
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN - Actions -->
        <div class="col-lg-4">
            <!-- Status Update Card -->
            <div class="action-card mb-4">
                <div class="action-card-header">
                    <i class="fas fa-pencil-alt"></i>
                    <span>Update Status</span>
                </div>
                <div class="action-card-body">
                    <div class="current-status mb-3">
                        <label>Current Status</label>
                        <div class="mt-2">
                            {!! $application->status_badge !!}
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.applications.status', $application) }}" method="POST" id="statusForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>Change Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>
                                    Pending Review
                                </option>
                                <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>
                                    Reviewed
                                </option>
                                <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>
                                    Shortlisted
                                </option>
                                <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>
                                    Accepted
                                </option>
                                <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>
                                    Rejected
                                </option>
                            </select>
                        </div>
                        
                        <div class="form-group mt-3">
                            <label>Admin Notes (Optional)</label>
                            <textarea name="admin_notes" rows="4" class="form-control" 
                                      placeholder="Add any notes about this applicant...">{{ $application->admin_notes }}</textarea>
                            <small class="form-hint">These notes will be included in the email to the applicant.</small>
                        </div>
                        
                        <button type="submit" class="btn-update-status w-100 mt-3" 
                                onclick="return confirm('Are you sure you want to update the status? An email will be sent to the applicant.')">
                            <i class="fas fa-paper-plane"></i> Update Status & Send Email
                        </button>
                    </form>
                </div>
            </div>

            <!-- Resume Card -->
            <div class="action-card mb-4">
                <div class="action-card-header">
                    <i class="fas fa-file-pdf"></i>
                    <span>Resume / CV</span>
                </div>
                <div class="action-card-body text-center">
                    <i class="fas fa-file-pdf pdf-icon"></i>
                    <p class="mt-2">Applicant's Resume</p>
                    <a href="{{ route('admin.applications.download', $application) }}" class="btn-download-resume">
                        <i class="fas fa-download"></i> Download Resume
                    </a>
                </div>
            </div>

            <!-- Job Details Card -->
            <div class="action-card mb-4">
                <div class="action-card-header">
                    <i class="fas fa-briefcase"></i>
                    <span>Job Details</span>
                </div>
                <div class="action-card-body">
                    <div class="info-row">
                        <span class="info-label">Position</span>
                        <span class="info-value">{{ $application->job->title }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Employment Type</span>
                        <span class="info-value">{{ $application->job->employment_type_label }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Location</span>
                        <span class="info-value">
                            @if($application->job->province)
                                {{ $application->job->province->name }}
                                @if($application->job->district)
                                    , {{ $application->job->district->name }}
                                @endif
                            @else
                                Remote
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Vacancies</span>
                        <span class="info-value">{{ $application->job->vacancies }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Deadline</span>
                        <span class="info-value">{{ $application->job->application_deadline->format('M d, Y') }}</span>
                    </div>
                    <a href="{{ route('admin.jobs.show', $application->job) }}" class="btn-view-job mt-3">
                        <i class="fas fa-eye"></i> View Job Posting
                    </a>
                </div>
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

/* Info Field */
.info-field {
    margin-bottom: 15px;
}

.info-field label {
    font-size: 0.7rem;
    text-transform: uppercase;
    font-weight: 600;
    color: #64748b;
    display: block;
    margin-bottom: 5px;
    letter-spacing: 0.3px;
}

.info-field .field-value {
    font-size: 0.9rem;
    color: #0f172a;
    font-weight: 500;
}

.info-field .field-value a {
    color: #0d6efd;
    text-decoration: none;
}

.info-field .field-value a:hover {
    text-decoration: underline;
}

.external-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Cover Letter */
.cover-letter-content {
    line-height: 1.6;
    color: #334155;
    white-space: pre-wrap;
}

/* Admin Notes */
.admin-notes {
    background: #f8fafc;
    padding: 15px;
    border-radius: 12px;
    color: #475569;
    border-left: 3px solid #0d6efd;
}

/* Timeline */
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline:before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e2e8f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 25px;
}

.timeline-icon {
    position: absolute;
    left: -30px;
    top: 0;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.timeline-icon.bg-primary { background: #0d6efd; }
.timeline-icon.bg-success { background: #198754; }

.timeline-icon i {
    font-size: 0.8rem;
}

.timeline-content {
    background: #f8fafc;
    border-radius: 12px;
    padding: 12px 15px;
}

.timeline-time {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-bottom: 5px;
}

.timeline-title {
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 4px;
}

.timeline-desc {
    font-size: 0.75rem;
    color: #64748b;
}

/* Action Card */
.action-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.action-card-header {
    background: #f8fafc;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.action-card-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.action-card-header span {
    font-weight: 600;
    color: #0f172a;
}

.action-card-body {
    padding: 20px;
}

/* Current Status */
.current-status label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 8px;
    display: block;
}

/* Form Controls */
.form-group {
    margin-bottom: 15px;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    background: white;
}

.form-control:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.form-hint {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 5px;
    display: block;
}

.text-danger {
    color: #dc3545 !important;
}

/* Buttons */
.btn-update-status {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
    padding: 12px 20px;
    border-radius: 12px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-update-status:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.pdf-icon {
    font-size: 4rem;
    color: #dc3545;
}

.btn-download-resume {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #198754;
    color: white;
    padding: 10px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-download-resume:hover {
    background: #157347;
    transform: translateY(-2px);
    color: white;
}

.btn-view-job {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #f1f5f9;
    color: #475569;
    padding: 10px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-view-job:hover {
    background: #e2e8f0;
    color: #0f172a;
}

/* Info Row */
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
}

.info-value {
    font-size: 0.85rem;
    font-weight: 500;
    color: #0f172a;
}

/* Status Badge Styles */
.badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.badge.bg-warning {
    background-color: rgba(255, 193, 7, 0.1) !important;
    color: #e0a800 !important;
}

.badge.bg-info {
    background-color: rgba(13, 202, 240, 0.1) !important;
    color: #0dcaf0 !important;
}

.badge.bg-primary {
    background-color: rgba(13, 110, 253, 0.1) !important;
    color: #0d6efd !important;
}

.badge.bg-success {
    background-color: rgba(25, 135, 84, 0.1) !important;
    color: #198754 !important;
}

.badge.bg-danger {
    background-color: rgba(220, 53, 69, 0.1) !important;
    color: #dc3545 !important;
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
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
    
    .timeline {
        padding-left: 25px;
    }
    
    .timeline-icon {
        width: 28px;
        height: 28px;
        left: -25px;
    }
    
    .timeline-icon i {
        font-size: 0.7rem;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .detail-card-header {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-success-custom, .alert-danger-custom');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        });
    }, 4000);

    // Success message from session
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            background: 'white',
            customClass: {
                popup: 'rounded-3'
            }
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#dc3545'
        });
    @endif
});
</script>
@endsection