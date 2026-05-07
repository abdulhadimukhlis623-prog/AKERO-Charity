@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-users me-2"></i> Job Applications
                </h1>
                <p class="page-subtitle">Manage and review all job applications</p>
            </div>
            <a href="{{ route('admin.jobs.index') }}" class="btn-secondary-custom">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Jobs</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-mini-card">
                <i class="fas fa-file-alt"></i>
                <div>
                    <span class="stat-label">Total Applications</span>
                    <strong class="stat-value">{{ $applications->total() }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-mini-card">
                <i class="fas fa-clock"></i>
                <div>
                    <span class="stat-label">Pending Review</span>
                    <strong class="stat-value">{{ $applications->where('status', 'pending')->count() }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-mini-card">
                <i class="fas fa-check-circle"></i>
                <div>
                    <span class="stat-label">Accepted</span>
                    <strong class="stat-value">{{ $applications->where('status', 'accepted')->count() }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-mini-card">
                <i class="fas fa-times-circle"></i>
                <div>
                    <span class="stat-label">Rejected</span>
                    <strong class="stat-value">{{ $applications->where('status', 'rejected')->count() }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="form-card mb-4">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-filter"></i>
            </div>
            <div class="header-title">
                <h3>Filter Applications</h3>
                <p>Search and filter applications by job or status</p>
            </div>
        </div>
        <div class="form-card-body">
            <form method="GET" action="{{ route('admin.applications.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-5">
                        <select name="job_id" class="form-control">
                            <option value="">All Jobs</option>
                            @foreach($jobs as $job)
                                <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Review</option>
                            <option value="reviewed" {{ request('status') == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="shortlisted" {{ request('status') == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn-submit flex-grow-1" style="justify-content: center;">
                                <i class="fas fa-search me-2"></i> Filter
                            </button>
                            <a href="{{ route('admin.applications.index') }}" class="btn-cancel">
                                <i class="fas fa-undo-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-list-ul"></i>
            </div>
            <div class="header-title">
                <h3>All Applications</h3>
                <p>Total: {{ $applications->total() }} applications found</p>
            </div>
        </div>
        <div class="form-card-body p-0">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th width="20%">Job Position</th>
                            <th width="20%">Applicant Name</th>
                            <th width="20%">Contact</th>
                            <th width="8%">Experience</th>
                            <th width="10%">Applied Date</th>
                            <th width="10%">Status</th>
                            <th width="7%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $application)
                        <tr>
                            <td data-label="ID">#{{ $application->id }}</td>
                            <td data-label="Job Position">
                                <div class="job-info-cell">
                                    <strong>{{ $application->job->title }}</strong>
                                    <small class="text-muted d-block">{{ $application->job->employment_type_label }}</small>
                                </div>
                            </td>
                            <td data-label="Applicant Name">
                                <div class="applicant-info">
                                    <strong>{{ $application->full_name }}</strong>
                                    @if($application->current_position)
                                        <small class="text-muted d-block">{{ $application->current_position }}</small>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Contact">
                                <div class="contact-info">
                                    <small><i class="fas fa-envelope"></i> {{ $application->email }}</small>
                                    <small class="d-block"><i class="fas fa-phone"></i> {{ $application->phone }}</small>
                                </div>
                            </td>
                            <td data-label="Experience">
                                <span class="experience-badge">{{ $application->experience_years }} years</span>
                            </td>
                            <td data-label="Applied Date">
                                <div class="date-info">
                                    <span>{{ $application->created_at->format('M d, Y') }}</span>
                                    <small class="text-muted d-block">{{ $application->created_at->diffForHumans() }}</small>
                                </div>
                            </td>
                            <td data-label="Status">
                                {!! $application->status_badge !!}
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.applications.show', $application) }}" class="action-btn view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.applications.download', $application) }}" class="action-btn download" title="Download Resume">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h5>No applications found</h5>
                                    <p>When candidates apply for jobs, they will appear here</p>
                                    <a href="{{ route('admin.jobs.index') }}" class="btn-submit" style="display: inline-flex; text-decoration: none;">
                                        <i class="fas fa-briefcase me-2"></i> View Jobs
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($applications->hasPages())
        <div class="form-card-footer">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="text-muted small">
                    Showing {{ $applications->firstItem() ?? 0 }} to {{ $applications->lastItem() ?? 0 }} of {{ $applications->total() }} applications
                </div>
                {{ $applications->appends(request()->query())->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<style>
/* Additional styles for applications index using the same theme */

.form-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-card-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.header-icon {
    width: 55px;
    height: 55px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.6rem;
    color: #ffc107;
}

.header-title h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 5px;
    font-size: 1.3rem;
}

.header-title p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.8rem;
}

.form-card-body {
    padding: 35px;
}

.form-card-body.p-0 {
    padding: 0;
}

.form-card-footer {
    padding: 20px 35px 30px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    flex-wrap: wrap;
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

.btn-submit {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-cancel:hover {
    background: #e2e8f0;
    transform: translateX(-2px);
    color: #64748b;
}

.stat-mini-card {
    background: white;
    border-radius: 16px;
    padding: 15px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.stat-mini-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.stat-mini-card i {
    font-size: 1.5rem;
    color: #0d6efd;
    background: rgba(13, 110, 253, 0.1);
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}

.stat-mini-card .stat-label {
    font-size: 0.7rem;
    color: #64748b;
    display: block;
    margin-bottom: 4px;
}

.stat-mini-card .stat-value {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
}

/* Modern Table Styles */
.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table thead th {
    padding: 16px 20px;
    background: #f8fafc;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    border-bottom: 1px solid #eef2f6;
}

.modern-table tbody td {
    padding: 16px 20px;
    font-size: 0.85rem;
    color: #334155;
    border-bottom: 1px solid #eef2f6;
    vertical-align: middle;
}

.modern-table tbody tr:hover {
    background-color: #f8fafc;
}

/* Cell content styles */
.job-info-cell strong,
.applicant-info strong {
    font-size: 0.85rem;
    color: #0f172a;
}

.contact-info {
    font-size: 0.75rem;
}

.contact-info i {
    width: 20px;
    color: #94a3b8;
}

.experience-badge {
    display: inline-block;
    padding: 4px 10px;
    background: #f1f5f9;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 500;
    color: #475569;
}

.date-info span {
    font-size: 0.8rem;
    font-weight: 500;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
}

.action-btn {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.action-btn.view {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.action-btn.view:hover {
    background: #0d6efd;
    color: white;
    transform: translateY(-2px);
}

.action-btn.download {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.action-btn.download:hover {
    background: #198754;
    color: white;
    transform: translateY(-2px);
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

/* Empty State */
.empty-state {
    text-align: center;
    padding: 40px 20px;
}

.empty-state i {
    font-size: 3rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-state h5 {
    font-size: 1.1rem;
    color: #475569;
    margin-bottom: 8px;
}

.empty-state p {
    font-size: 0.85rem;
    color: #94a3b8;
    margin-bottom: 20px;
}

/* Pagination Styles */
.pagination {
    display: flex;
    gap: 8px;
    margin: 0;
    padding: 0;
}

.pagination .page-item .page-link {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 14px;
    font-size: 0.8rem;
    color: #475569;
    transition: all 0.3s ease;
}

.pagination .page-item.active .page-link {
    background: #0d6efd;
    border-color: #0d6efd;
    color: white;
}

.pagination .page-item .page-link:hover {
    background: #f1f5f9;
    color: #0d6efd;
    transform: translateY(-1px);
}

/* Back to Jobs Button */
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

/* Responsive */
@media (max-width: 992px) {
    .form-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .form-card-body {
        padding: 25px;
    }
}

@media (max-width: 768px) {
    .form-card-body {
        padding: 20px;
    }
    
    .form-card-footer {
        flex-direction: column;
    }
    
    .modern-table thead {
        display: none;
    }
    
    .modern-table tbody td {
        display: block;
        padding: 12px 20px;
        text-align: right;
        border-bottom: 1px solid #eef2f6;
    }
    
    .modern-table tbody td::before {
        content: attr(data-label);
        float: left;
        font-weight: 700;
        color: #0f172a;
        font-size: 0.75rem;
    }
    
    .modern-table tbody td:last-child {
        border-bottom: 2px solid #eef2f6;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .form-card-header {
        padding: 20px;
    }
    
    .header-icon {
        width: 45px;
        height: 45px;
    }
    
    .header-icon i {
        font-size: 1.3rem;
    }
    
    .header-title h3 {
        font-size: 1.1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form when filters change
    const filterSelects = document.querySelectorAll('select[name="job_id"], select[name="status"]');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });
});
</script>
@endsection