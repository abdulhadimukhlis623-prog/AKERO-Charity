@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Projects Management</h1>
                <p class="page-subtitle">Manage and monitor all your organization's projects</p>
            </div>
            <div class="header-actions">
                <button type="button" class="btn-outline-header" onclick="exportToCSV()" title="Export to CSV">
                    <i class="fas fa-download"></i>
                    <span>Export</span>
                </button>
                <a href="{{ route('projects.create') }}" class="btn-add">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Project</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-folder-open"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $projects->total() }}</h3>
                    <p>Total Projects</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $projects->where('status', 'ongoing')->count() }}</h3>
                    <p>Ongoing Projects</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $projects->where('status', 'completed')->count() }}</h3>
                    <p>Completed Projects</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $projects->where('status', 'planned')->count() }}</h3>
                    <p>Planned Projects</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-card">
        <div class="row align-items-center g-3">
            <div class="col-md-4">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           id="searchProject" 
                           class="search-input" 
                           placeholder="Search by title, sector, donor..."
                           autocomplete="off">
                </div>
            </div>
            <div class="col-md-2">
                <select id="filterSelectionType" class="filter-select">
                    <option value="">All Selection Types</option>
                    <option value="list">From Beneficiary List</option>
                    <option value="number">Number Only</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="filterStatus" class="filter-select">
                    <option value="">All Status</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed">Completed</option>
                    <option value="planned">Planned</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="filterBeneficiaryProgress" class="filter-select">
                    <option value="">Beneficiary Progress</option>
                    <option value="pending">Pending (0-30%)</option>
                    <option value="partial">Partial (31-79%)</option>
                    <option value="almost">Almost Full (80-99%)</option>
                    <option value="full">Full (100%)</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="search-stats" id="resultCount">
                    <i class="fas fa-files"></i> Loading...
                </div>
            </div>
        </div>
    </div>

    <!-- Projects Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Projects</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="projectsTable">
                    <thead>
                        <tr>
                            <th width="22%">
                                <a href="#" class="sort-link" data-sort="title">
                                    Project Title <i class="fas fa-arrow-down-up"></i>
                                </a>
                            </th>
                            <th width="10%">Sector</th>
                            <th width="12%">Donor</th>
                            <th width="10%">Selection Type</th>
                            <th width="10%">Beneficiaries</th>
                            <th width="8%">Staff</th>
                            <th width="10%">Status</th>
                            <th width="10%">Created</th>
                            <th width="8%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="projectsTableBody">
                        @forelse($projects as $project)
                        @php
                            $staffCount = $project->beneficiaryAssignments->unique('assigned_staff_id')->count();
                            $assignedCount = $project->unique_beneficiaries ?? 0;
                            $limit = $project->beneficiaries_limit ?? 100;
                            $percentage = $limit > 0 ? ($assignedCount / $limit) * 100 : 0;
                        @endphp
                        <tr class="project-row" 
                            data-title="{{ strtolower($project->title) }}"
                            data-sector="{{ strtolower($project->category->name ?? '') }}"
                            data-donor="{{ strtolower($project->donor->name ?? '') }}"
                            data-selection-type="{{ $project->beneficiary_selection_type }}"
                            data-status="{{ $project->status }}"
                            data-progress="{{ $percentage }}">
                            
                            <td class="project-title">
                                <a href="{{ route('projects.show', $project->id) }}" class="project-link">
                                    {{ Str::limit($project->title, 50) }}
                                </a>
                                @if($project->short_description)
                                    <div class="project-subtitle">{{ Str::limit($project->short_description, 55) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="sector-badge">{{ $project->category->name ?? '-' }}</span>
                            </td>
                            <td class="donor-name">{{ $project->donor->name ?? '-' }}</td>
                            <td>
                                @if($project->beneficiary_selection_type == 'number')
                                    <span class="selection-badge number">
                                        <i class="fas fa-input-cursor"></i> Number Only
                                    </span>
                                @else
                                    <span class="selection-badge list">
                                        <i class="fas fa-list-ul"></i> From List
                                    </span>
                                @endif
                            </td>
                            <td class="beneficiary-cell">
                                <div class="beneficiary-stats">
                                    <div class="beneficiary-count">
                                        @if($project->beneficiary_selection_type == 'number')
                                            <span class="count-number">{{ number_format($project->expected_beneficiary_count ?? 0) }}</span>
                                            <span class="count-label">Expected</span>
                                        @else
                                            <span class="count-number">{{ number_format($assignedCount) }}</span>
                                            <span class="count-label">Assigned</span>
                                        @endif
                                    </div>
                                    @if($limit > 0 && $project->beneficiary_selection_type != 'number')
                                        <div class="progress-wrapper">
                                            <div class="progress-bar-custom">
                                                <div class="progress-fill" style="width: {{ min($percentage, 100) }}%"></div>
                                            </div>
                                            <div class="progress-text">{{ number_format($assignedCount) }} / {{ number_format($limit) }}</div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="staff-cell">
                                <div class="staff-stats">
                                    <span class="staff-count">{{ number_format($staffCount) }}</span>
                                    <span class="staff-label">Staff Members</span>
                                    @if($staffCount > 0)
                                        <i class="fas fa-user-check staff-icon active"></i>
                                    @else
                                        <i class="fas fa-user-times staff-icon inactive"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="status-cell">
                                @php
                                    $status = $project->status;
                                    $statusClass = $status == 'ongoing' ? 'ongoing' : ($status == 'completed' ? 'completed' : 'planned');
                                    $statusIcon = $status == 'ongoing' ? 'fas fa-play-circle' : ($status == 'completed' ? 'fas fa-check-circle' : 'fas fa-clock');
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    <i class="{{ $statusIcon }}"></i>
                                    {{ ucfirst($status) }}
                                </span>
                                @if($project->start_date)
                                    <div class="date-range">
                                        {{ \Carbon\Carbon::parse($project->start_date)->format('M d') }}
                                        @if($project->end_date)
                                            - {{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="created-cell">
                                <div class="created-date">{{ $project->created_at->format('M d, Y') }}</div>
                                <div class="created-relative">{{ $project->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="actions-cell">
                                <div class="action-buttons">
                                    <a href="{{ route('projects.show', $project->id) }}" class="action-btn view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('projects.edit', $project->id) }}" class="action-btn edit" title="Edit Project">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="action-btn delete delete-project" 
                                            data-id="{{ $project->id }}"
                                            data-url="{{ route('projects.destroy', $project->id) }}"
                                            data-title="{{ $project->title }}"
                                            title="Delete Project">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr class="empty-row">
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fas fa-folder-open"></i>
                                    <h5>No projects found</h5>
                                    <p>Click "Add Project" to create your first project</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($projects->hasPages())
    <div class="pagination-wrapper">
        {{ $projects->appends(request()->query())->onEachSide(1)->links() }}
    </div>
    @endif

</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

/* Backend Styling */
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

.header-actions {
    display: flex;
    gap: 12px;
}

.btn-outline-header {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #475569;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-outline-header:hover {
    background: #e2e8f0;
    transform: translateY(-2px);
    color: #0f172a;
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

/* Stat Cards */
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

/* Search Filter Card */
.search-filter-card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
}

.search-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    z-index: 1;
}

.search-input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.filter-select {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-select:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.search-stats {
    background: #f8fafc;
    padding: 10px 15px;
    border-radius: 50px;
    font-size: 0.8rem;
    color: #64748b;
    text-align: center;
}

/* Data Card */
.data-card {
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.data-card-header {
    display: flex;
    align-items: center;
    padding: 18px 25px;
    border-bottom: 1px solid #eef2f6;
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

/* Modern Table */
.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table thead th {
    padding: 15px 15px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #eef2f6;
}

.modern-table tbody td {
    padding: 18px 15px;
    font-size: 0.85rem;
    color: #334155;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.modern-table tbody tr:hover {
    background: #f8fafc;
}

/* Project Title */
.project-title .project-link {
    font-weight: 600;
    color: #0f172a;
    text-decoration: none;
    transition: color 0.3s ease;
}

.project-title .project-link:hover {
    color: #0d6efd;
}

.project-subtitle {
    font-size: 0.7rem;
    color: #64748b;
    margin-top: 4px;
}

/* Sector Badge */
.sector-badge {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
}

.donor-name {
    font-weight: 500;
}

/* Selection Badge */
.selection-badge {
    padding: 5px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.selection-badge.number {
    background: rgba(255, 193, 7, 0.1);
    color: #e0a800;
}

.selection-badge.list {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

/* Beneficiary Stats */
.beneficiary-stats {
    text-align: center;
}

.beneficiary-count {
    margin-bottom: 5px;
}

.count-number {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    display: block;
}

.count-label {
    font-size: 0.6rem;
    color: #64748b;
}

.progress-wrapper {
    margin-top: 5px;
}

.progress-bar-custom {
    background: #e2e8f0;
    border-radius: 4px;
    height: 4px;
    overflow: hidden;
    width: 80px;
    margin: 0 auto 3px;
}

.progress-fill {
    background: #0d6efd;
    height: 100%;
    border-radius: 4px;
    transition: width 0.3s ease;
}

.progress-text {
    font-size: 0.6rem;
    color: #64748b;
}

/* Staff Stats */
.staff-stats {
    text-align: center;
}

.staff-count {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    display: block;
}

.staff-label {
    font-size: 0.6rem;
    color: #64748b;
}

.staff-icon {
    font-size: 0.8rem;
    margin-top: 3px;
}

.staff-icon.active {
    color: #198754;
}

.staff-icon.inactive {
    color: #dc3545;
}

/* Status Badge */
.status-badge {
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.status-badge.ongoing {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.status-badge.completed {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-badge.planned {
    background: rgba(255, 193, 7, 0.1);
    color: #e0a800;
}

.date-range {
    font-size: 0.6rem;
    color: #64748b;
    margin-top: 4px;
}

/* Created Cell */
.created-date {
    font-weight: 500;
}

.created-relative {
    font-size: 0.6rem;
    color: #64748b;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 6px;
    justify-content: center;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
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
}

.action-btn.delete:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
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
}

/* Pagination Wrapper */
.pagination-wrapper {
    margin-top: 25px;
    display: flex;
    justify-content: center;
}

.pagination-wrapper .pagination {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.pagination-wrapper .page-link {
    color: #0d6efd;
    border-radius: 50px;
    padding: 8px 16px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.pagination-wrapper .page-item.active .page-link {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-color: #0d6efd;
    color: white;
}

.pagination-wrapper .page-link:hover {
    background: #eef2ff;
    transform: translateY(-1px);
}

/* Sort Link */
.sort-link {
    color: #64748b;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: color 0.3s ease;
}

.sort-link:hover {
    color: #0d6efd;
}

.sort-link i {
    font-size: 0.75rem;
}

/* Responsive */
@media (max-width: 1200px) {
    .modern-table thead th,
    .modern-table tbody td {
        padding: 12px 10px;
    }
}

@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .backend-header .d-flex {
        flex-direction: column;
        align-items: stretch;
    }
    
    .header-actions {
        justify-content: flex-start;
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
    
    .search-filter-card {
        padding: 15px;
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
        min-width: 110px;
    }
    
    .action-buttons {
        justify-content: flex-end;
    }
    
    .header-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-outline-header, .btn-add {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .stat-card {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon {
        margin: 0 auto;
    }
    
    .beneficiary-stats {
        text-align: right;
    }
    
    .staff-stats {
        text-align: right;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Add data-label attributes for responsive table
document.addEventListener('DOMContentLoaded', function() {
    const tableHeaders = document.querySelectorAll('#projectsTable thead th');
    const tableRows = document.querySelectorAll('#projectsTable tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText.trim();
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    filterProjects();
});

// Filter Projects
function filterProjects() {
    const searchTerm = document.getElementById('searchProject')?.value.toLowerCase() || '';
    const selectionType = document.getElementById('filterSelectionType')?.value || '';
    const status = document.getElementById('filterStatus')?.value || '';
    const progress = document.getElementById('filterBeneficiaryProgress')?.value || '';
    
    let visibleCount = 0;
    const rows = document.querySelectorAll('#projectsTableBody .project-row');
    
    rows.forEach(row => {
        let show = true;
        
        const title = row.dataset.title || '';
        const sector = row.dataset.sector || '';
        const donor = row.dataset.donor || '';
        const rowSelectionType = row.dataset.selectionType || '';
        const rowStatus = row.dataset.status || '';
        const rowProgress = parseFloat(row.dataset.progress || 0);
        
        if (searchTerm && !title.includes(searchTerm) && !sector.includes(searchTerm) && !donor.includes(searchTerm)) {
            show = false;
        }
        
        if (show && selectionType && rowSelectionType !== selectionType) show = false;
        if (show && status && rowStatus !== status) show = false;
        
        if (show && progress) {
            if (progress === 'pending' && rowProgress > 30) show = false;
            if (progress === 'partial' && (rowProgress <= 30 || rowProgress >= 80)) show = false;
            if (progress === 'almost' && (rowProgress < 80 || rowProgress >= 100)) show = false;
            if (progress === 'full' && rowProgress < 100) show = false;
        }
        
        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });
    
    const total = rows.length;
    const resultCount = document.getElementById('resultCount');
    if (resultCount) {
        resultCount.innerHTML = `<i class="fas fa-files"></i> Showing ${visibleCount} of ${total} projects`;
    }
    
    // Handle empty state
    const emptyRow = document.querySelector('#projectsTableBody .empty-row');
    if (visibleCount === 0 && rows.length > 0) {
        // Add empty state if not present
        if (!emptyRow) {
            const tbody = document.getElementById('projectsTableBody');
            tbody.innerHTML = '<tr class="empty-row"><td colspan="9"><div class="empty-state"><i class="fas fa-folder-open"></i><h5>No matching projects found</h5><p>Try adjusting your search or filter criteria</p></div></td></tr>';
        }
    } else if (visibleCount > 0 && emptyRow) {
        emptyRow.remove();
    }
}

// Add event listeners
document.getElementById('searchProject')?.addEventListener('keyup', filterProjects);
document.getElementById('filterSelectionType')?.addEventListener('change', filterProjects);
document.getElementById('filterStatus')?.addEventListener('change', filterProjects);
document.getElementById('filterBeneficiaryProgress')?.addEventListener('change', filterProjects);

// Sort Functionality
let currentSort = 'title';
let sortDirection = 'asc';

document.querySelectorAll('.sort-link').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const sortBy = this.dataset.sort;
        
        if (currentSort === sortBy) {
            sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort = sortBy;
            sortDirection = 'asc';
        }
        
        sortTable(currentSort, sortDirection);
        
        document.querySelectorAll('.sort-link i').forEach(icon => {
            icon.className = 'fas fa-arrow-down-up';
        });
        const icon = this.querySelector('i');
        icon.className = sortDirection === 'asc' ? 'fas fa-arrow-up' : 'fas fa-arrow-down';
    });
});

function sortTable(sortBy, direction) {
    const tbody = document.getElementById('projectsTableBody');
    const rows = Array.from(tbody.querySelectorAll('.project-row:not(.empty-row)'));
    
    rows.sort((a, b) => {
        let aVal = '', bVal = '';
        
        if (sortBy === 'title') {
            aVal = a.querySelector('.project-link')?.textContent.toLowerCase() || '';
            bVal = b.querySelector('.project-link')?.textContent.toLowerCase() || '';
        }
        
        if (direction === 'asc') {
            return aVal < bVal ? -1 : aVal > bVal ? 1 : 0;
        } else {
            return aVal > bVal ? -1 : aVal < bVal ? 1 : 0;
        }
    });
    
    rows.forEach(row => tbody.appendChild(row));
    filterProjects();
}

// Delete Functionality
document.querySelectorAll('.delete-project').forEach(button => {
    button.addEventListener('click', function() {
        const projectId = this.dataset.id;
        const projectTitle = this.dataset.title;
        const deleteUrl = this.dataset.url;
        
        Swal.fire({
            title: 'Are you sure?',
            html: `Delete "<strong>${escapeHtml(projectTitle)}</strong>"?<br><small>This action cannot be undone!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                
                fetch(deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        button.closest('tr').remove();
                        filterProjects();
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        Swal.fire('Error!', data.message || 'Delete failed', 'error');
                    }
                })
                .catch(() => Swal.fire('Error!', 'Network error. Please try again.', 'error'));
            }
        });
    });
});

// Export to CSV
function exportToCSV() {
    const rows = document.querySelectorAll('#projectsTableBody .project-row:not(.empty-row):visible');
    
    if (rows.length === 0) {
        Swal.fire('No Data', 'No projects to export', 'warning');
        return;
    }
    
    let csv = '"Project Title","Sector","Donor","Selection Type","Beneficiaries","Staff Count","Status","Created Date"\n';
    
    rows.forEach(row => {
        const title = row.querySelector('.project-link')?.textContent.trim() || '';
        const sector = row.querySelector('.sector-badge')?.textContent.trim() || '';
        const donor = row.querySelector('.donor-name')?.textContent.trim() || '';
        const selectionType = row.querySelector('.selection-badge')?.textContent.trim() || '';
        const beneficiaries = row.querySelector('.beneficiary-count .count-number')?.textContent.trim() || '';
        const staffCount = row.querySelector('.staff-count')?.textContent.trim() || '';
        const status = row.querySelector('.status-badge')?.textContent.trim() || '';
        const created = row.querySelector('.created-date')?.textContent.trim() || '';
        
        csv += `"${escapeCsv(title)}","${escapeCsv(sector)}","${escapeCsv(donor)}","${escapeCsv(selectionType)}","${escapeCsv(beneficiaries)}","${escapeCsv(staffCount)}","${escapeCsv(status)}","${escapeCsv(created)}"\n`;
    });
    
    const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.href = url;
    link.setAttribute('download', 'projects_' + new Date().toISOString().slice(0,19) + '.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
    
    Swal.fire('Exported!', `${rows.length} projects exported successfully`, 'success');
}

function escapeCsv(str) {
    if (!str) return '';
    return str.replace(/"/g, '""');
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

@endsection