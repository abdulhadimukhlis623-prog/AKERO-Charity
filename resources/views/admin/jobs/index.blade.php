@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-briefcase me-2"></i> Job Listings
                </h1>
                <p class="page-subtitle">Manage and monitor all job postings</p>
            </div>
            <a href="{{ route('admin.jobs.create') }}" class="btn-add">
                <i class="fas fa-plus-circle"></i>
                <span>Post New Job</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalJobs }}</h3>
                    <p>Total Jobs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $activeJobs }}</h3>
                    <p>Active Jobs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalApplications }}</h3>
                    <p>Applications</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $expiringSoon }}</h3>
                    <p>Expiring Soon</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="data-card mb-4">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-filter"></i>
                <h5>Filter Jobs</h5>
            </div>
        </div>
        <div class="data-card-body">
            <form method="GET" action="{{ route('admin.jobs.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search by title, description, or location..." 
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="employment_type" class="form-select">
                            <option value="">All Employment Types</option>
                            <option value="full_time" {{ request('employment_type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time" {{ request('employment_type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ request('employment_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="internship" {{ request('employment_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                            <option value="remote" {{ request('employment_type') == 'remote' ? 'selected' : '' }}>Remote</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i> Apply
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Jobs Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Job Listings</h5>
            </div>
            <div class="header-right">
                <span class="text-muted small">Total: {{ $jobs->total() }} jobs</span>
            </div>
        </div>
        <div class="data-card-body p-0">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th width="30%">Job Details</th>
                            <th width="10%">Type</th>
                            <th width="8%">Vacancies</th>
                            <th width="12%">Deadline</th>
                            <th width="10%">Applications</th>
                            <th width="10%">Status</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                        <tr>
                            <td data-label="ID">#{{ $job->id }}</td>
                            <td data-label="Job Details">
                                <div class="job-title-cell">
                                    <strong>{{ $job->title }}</strong>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-map-marker-alt me-1"></i> 
                                        {{ $job->address ?: ($job->province ? $job->province->name : 'Remote') }}
                                    </small>
                                </div>
                            </td>
                            <td data-label="Type">
                                <span class="type-badge type-{{ $job->employment_type }}">
                                    <i class="fas {{ $job->employment_type == 'full_time' ? 'fa-clock' : ($job->employment_type == 'remote' ? 'fa-wifi' : 'fa-briefcase') }} me-1"></i>
                                    {{ $job->employment_type_label }}
                                </span>
                            </td>
                            <td data-label="Vacancies">
                                <span class="fw-semibold">{{ $job->vacancies }}</span>
                            </td>
                            <td data-label="Deadline">
                                <div class="deadline-info">
                                    <span>{{ $job->application_deadline ? $job->application_deadline->format('M d, Y') : 'N/A' }}</span>
                                    @if($job->isOpenForApplications())
                                        @if($job->days_left <= 7)
                                            <small class="text-warning d-block">
                                                <i class="fas fa-exclamation-triangle"></i> {{ $job->days_left }} days left
                                            </small>
                                        @else
                                            <small class="text-success d-block">{{ $job->days_left }} days left</small>
                                        @endif
                                    @endif
                                </div>
                            </td>
                            <td data-label="Applications">
                                <a href="{{ route('admin.applications.index', ['job_id' => $job->id]) }}" class="applications-link">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $job->applications_count }} Applications
                                </a>
                            </td>
                            <td data-label="Status">
                                <div class="status-badge-container" style="color: white;">
                                    {!! $job->status_badge !!}
                                    @if($job->is_featured)
                                        <span class="featured-badge">
                                            <i class="fas fa-star"></i> Featured
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.jobs.show', $job) }}" class="action-btn view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.jobs.edit', $job) }}" class="action-btn edit" title="Edit Job">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="action-btn delete" onclick="confirmDelete({{ $job->id }}, '{{ addslashes($job->title) }}')" title="Delete Job">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    <form id="delete-form-{{ $job->id }}" action="{{ route('admin.jobs.destroy', $job) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h5>No jobs found</h5>
                                    <p>Get started by posting your first job listing</p>
                                    <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus-circle me-2"></i> Post New Job
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($jobs->hasPages())
        <div class="data-card-footer">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="text-muted small">
                    Showing {{ $jobs->firstItem() ?? 0 }} to {{ $jobs->lastItem() ?? 0 }} of {{ $jobs->total() }} jobs
                </div>
                {{ $jobs->appends(request()->query())->links() }}
            </div>
        </div>
        @endif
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
                <p>Are you sure you want to delete the job <strong id="deleteJobTitle"></strong>?</p>
                <p class="text-muted small mb-0">This action cannot be undone. All applications for this job will also be removed.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Delete Job</button>
            </div>
        </div>
    </div>
</div>

<style>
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

.btn-add {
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

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    color: white;
}

.stat-card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

.stat-icon {
    width: 55px;
    height: 55px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon.bg-primary { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
.stat-icon.bg-success { background: linear-gradient(135deg, #198754, #157347); }
.stat-icon.bg-info { background: linear-gradient(135deg, #0dcaf0, #0aa2c0); }
.stat-icon.bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800); }

.stat-info h3 {
    font-size: 1.6rem;
    font-weight: 800;
    margin: 0;
    color: #0f172a;
}

.stat-info p {
    color: #64748b;
    margin: 0;
    font-size: 0.75rem;
}

.data-card {
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.data-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 25px;
    border-bottom: 1px solid #eef2f6;
    flex-wrap: wrap;
    gap: 15px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.header-left i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.header-left h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.data-card-body {
    padding: 0;
}

.data-card-footer {
    padding: 15px 25px;
    border-top: 1px solid #eef2f6;
    background: #f8fafc;
}

.search-box {
    position: relative;
}

.search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
}

.search-box input {
    padding: 10px 12px 10px 35px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    width: 100%;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table thead th {
    padding: 15px 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #eef2f6;
}

.modern-table tbody td {
    padding: 15px 20px;
    font-size: 0.85rem;
    color: #334155;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.modern-table tbody tr:hover {
    background: #f8fafc;
}

.job-title-cell strong {
    font-size: 0.9rem;
    color: #0f172a;
}

.type-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
}

.type-full_time { background: rgba(13, 110, 253, 0.1); color: #0d6efd; }
.type-part_time { background: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
.type-contract { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
.type-internship { background: rgba(108, 117, 125, 0.1); color: #6c757d; }
.type-remote { background: rgba(25, 135, 84, 0.1); color: #198754; }

.deadline-info span {
    font-weight: 500;
}

.applications-link {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
}

.applications-link:hover {
    text-decoration: underline;
}

.status-badge-container {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.featured-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 50px;
    font-size: 0.65rem;
    background: rgba(255, 193, 7, 0.1);
    color: #555145;
}

.featured-badge i {
    font-size: 0.6rem;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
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

.action-btn.edit {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.action-btn.edit:hover {
    background: #ffc107;
    color: white;
    transform: translateY(-2px);
}

.action-btn.delete {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    cursor: pointer;
    border: none;
}

.action-btn.delete:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

.empty-state {
    text-align: center;
    padding: 40px;
}

.empty-state i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-state h5 {
    color: #475569;
    margin-bottom: 8px;
}

.empty-state p {
    color: #94a3b8;
    margin-bottom: 20px;
}

.form-select, .form-control {
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
}

.btn-primary {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 500;
}

.pagination {
    margin-bottom: 0;
}

@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .stat-card {
        padding: 15px;
    }
    
    .stat-icon {
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
    }
    
    .stat-info h3 {
        font-size: 1.2rem;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .btn-add {
        width: 100%;
        justify-content: center;
    }
    
    .data-card-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .modern-table thead {
        display: none;
    }
    
    .modern-table tbody tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        padding: 15px;
    }
    
    .modern-table tbody td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border: none;
    }
    
    .modern-table tbody td:before {
        content: attr(data-label);
        font-weight: 600;
        color: #0f172a;
        font-size: 0.7rem;
        margin-right: 15px;
        min-width: 100px;
    }
    
    .action-buttons {
        justify-content: flex-end;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let deleteJobId = null;
let deleteJobTitle = '';

function confirmDelete(id, title) {
    deleteJobId = id;
    deleteJobTitle = title;
    document.getElementById('deleteJobTitle').textContent = title;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteJobId) {
        document.getElementById('delete-form-' + deleteJobId).submit();
    }
});

// Auto-submit form when filters change
document.querySelectorAll('select[name="employment_type"], select[name="status"]').forEach(select => {
    select.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});

// Auto-hide alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.3s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 300);
    });
}, 5000);
</script>
@endsection