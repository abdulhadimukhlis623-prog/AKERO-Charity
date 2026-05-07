{{-- resources/views/admin/projects/show.blade.php --}}

@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Project Details</h1>
                <p class="page-subtitle">View complete project information</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('projects.index') }}" class="btn-outline-header">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Projects</span>
                </a>
                <a href="{{ route('projects.edit', $project->id) }}" class="btn-edit-header">
                    <i class="fas fa-edit"></i>
                    <span>Edit Project</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="details-card">
        <div class="details-card-header">
            <div class="header-icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <div class="header-title">
                <h3>{{ $project->title }}</h3>
                <p>Project Information</p>
            </div>
            <div class="header-status">
                @php
                    $statusClass = $project->status == 'ongoing' ? 'ongoing' : ($project->status == 'completed' ? 'completed' : 'planned');
                    $statusIcon = $project->status == 'ongoing' ? 'fas fa-play-circle' : ($project->status == 'completed' ? 'fas fa-check-circle' : 'fas fa-clock');
                @endphp
                <span class="status-badge {{ $statusClass }}">
                    <i class="{{ $statusIcon }}"></i> {{ ucfirst($project->status) }}
                </span>
            </div>
        </div>

        <div class="details-card-body">
            <!-- Basic Info Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="info-card-mini">
                        <div class="info-card-mini-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div class="info-card-mini-content">
                            <span class="info-label">Sector</span>
                            <span class="info-value">{{ $project->category->name ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card-mini">
                        <div class="info-card-mini-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <div class="info-card-mini-content">
                            <span class="info-label">Donor</span>
                            <span class="info-value">{{ $project->donor->name ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card-mini">
                        <div class="info-card-mini-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="info-card-mini-content">
                            <span class="info-label">Duration</span>
                            <span class="info-value">
                                {{ \Carbon\Carbon::parse($project->start_date)->format('M d, Y') }}
                                @if($project->end_date) - {{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }} @else - Ongoing @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Image -->
            @if($project->image)
            <div class="project-image-section mb-4">
                <div class="image-preview-card">
                    <div class="image-preview-header">
                        <i class="fas fa-image"></i>
                        <span>Project Image</span>
                    </div>
                    <div class="image-preview-body">
                        <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" class="preview-image">
                    </div>
                </div>
            </div>
            @endif

            <!-- Beneficiary Information Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="beneficiary-card {{ $project->beneficiary_selection_type == 'number' ? 'number-mode' : 'list-mode' }}">
                        <div class="beneficiary-card-header">
                            <i class="fas fa-users"></i>
                            <h5>Beneficiary Information</h5>
                        </div>
                        <div class="beneficiary-card-body">
                            @if($project->beneficiary_selection_type == 'number')
                                <div class="selection-badge number">
                                    <i class="fas fa-hashtag"></i> Number Only Mode
                                </div>
                                <div class="beneficiary-stats">
                                    <div class="stat-large">
                                        <span class="stat-number">{{ number_format($project->expected_beneficiary_count ?? 0) }}</span>
                                        <span class="stat-label">Expected Beneficiaries</span>
                                    </div>
                                </div>
                            @else
                                <div class="selection-badge list">
                                    <i class="fas fa-list-ul"></i> Select from List Mode
                                </div>
                                @php 
                                    $assignedCount = $project->beneficiaries->count();
                                    $limit = $project->beneficiaries_limit ?? 0;
                                    $percentage = $limit > 0 ? round(($assignedCount / $limit) * 100) : 0;
                                @endphp
                                <div class="beneficiary-stats">
                                    <div class="stat-large">
                                        <span class="stat-number">{{ number_format($assignedCount) }}</span>
                                        <span class="stat-label">Assigned Beneficiaries</span>
                                    </div>
                                    <div class="stat-progress">
                                        <div class="progress-label">
                                            <span>Capacity: {{ number_format($assignedCount) }} / {{ number_format($limit) }}</span>
                                            <span class="percentage-badge {{ $percentage >= 100 ? 'danger' : ($percentage >= 80 ? 'warning' : 'success') }}">{{ $percentage }}%</span>
                                        </div>
                                        <div class="progress-bar-custom">
                                            <div class="progress-fill" style="width: {{ min($percentage, 100) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="staff-card">
                        <div class="staff-card-header">
                            <i class="fas fa-user-tie"></i>
                            <h5>Staff Information</h5>
                        </div>
                        <div class="staff-card-body">
                            @php
                                $uniqueStaffCount = $project->beneficiaryAssignments->unique('assigned_staff_id')->count();
                            @endphp
                            <div class="staff-stats">
                                <div class="stat-large">
                                    <span class="stat-number">{{ $uniqueStaffCount }}</span>
                                    <span class="stat-label">Staff Members Assigned</span>
                                </div>
                                @if($uniqueStaffCount > 0)
                                    <div class="staff-icon">
                                        <i class="fas fa-user-check"></i>
                                        <span>Active Assignments</span>
                                    </div>
                                @else
                                    <div class="staff-icon warning">
                                        <i class="fas fa-user-clock"></i>
                                        <span>No Staff Assigned Yet</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Sections -->
            <div class="content-section">
                <div class="content-section-header">
                    <i class="fas fa-file-alt"></i>
                    <h5>Full Description</h5>
                </div>
                <div class="content-section-body">
                    <p>{{ $project->full_description }}</p>
                </div>
            </div>

            @if($project->details_text)
            <div class="content-section">
                <div class="content-section-header">
                    <i class="fas fa-info-circle"></i>
                    <h5>Project Details</h5>
                </div>
                <div class="content-section-body">
                    <p>{{ $project->details_text }}</p>
                </div>
            </div>
            @endif

            <!-- Implementation Areas -->
            <div class="content-section">
                <div class="content-section-header">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5>Implementation Areas</h5>
                </div>
                <div class="content-section-body">
                    <div class="provinces-list">
                        @foreach($project->provinces as $province)
                            <span class="province-badge"><i class="fas fa-location-dot"></i> {{ $province->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Beneficiaries List Section -->
            @if($project->beneficiary_selection_type == 'list')
            <div class="data-table-card">
                <div class="data-table-header">
                    <div class="header-left">
                        <i class="fas fa-users"></i>
                        <h5>Beneficiaries List</h5>
                    </div>
                    <div class="header-right">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="beneficiarySearch" placeholder="Search beneficiaries...">
                        </div>
                        <select id="beneficiaryFilter" class="filter-select">
                            <option value="all">All</option>
                            <option value="with-staff">With Staff</option>
                            <option value="without-staff">Without Staff</option>
                        </select>
                    </div>
                </div>
                <div class="data-table-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Beneficiary Details</th>
                                    <th>Assigned Staff</th>
                                    <th>Assistance Type</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody id="beneficiariesList">
                                @php
                                    $groupedAssignments = [];
                                    foreach($project->beneficiaryAssignments as $assignment) {
                                        if ($assignment->beneficiary_id) {
                                            $beneficiaryId = $assignment->beneficiary_id;
                                            if (!isset($groupedAssignments[$beneficiaryId])) {
                                                $groupedAssignments[$beneficiaryId] = [
                                                    'beneficiary' => $assignment->beneficiary,
                                                    'staff' => [],
                                                    'assistance_type' => $assignment->assistance_type,
                                                    'notes' => $assignment->notes
                                                ];
                                            }
                                            if ($assignment->assignedStaff) {
                                                $groupedAssignments[$beneficiaryId]['staff'][] = $assignment->assignedStaff;
                                            }
                                        }
                                    }
                                    $counter = 1;
                                @endphp
                                @forelse($groupedAssignments as $item)
                                @php $beneficiary = $item['beneficiary']; @endphp
                                <tr data-has-staff="{{ count($item['staff']) > 0 ? 'yes' : 'no' }}">
                                    <td>{{ $counter++ }}</td>
                                    <td>
                                        <div class="beneficiary-name"><strong>{{ $beneficiary->full_name ?? '-' }}</strong></div>
                                        <div class="beneficiary-meta">
                                            <span><i class="fas fa-user"></i> Father: {{ $beneficiary->father_name ?? '-' }}</span>
                                            <span><i class="fas fa-id-card"></i> Tazkira: {{ $beneficiary->tazkira_number ?? '-' }}</span>
                                        </div>
                                        <div class="beneficiary-location">
                                            <i class="fas fa-location-dot"></i> {{ $beneficiary->province->name ?? '' }}{{ $beneficiary->district->name ? ', ' . $beneficiary->district->name : '' }}
                                        </div>
                                    </td>
                                    <td>
                                        @forelse($item['staff'] as $staff)
                                            <div class="staff-badge">
                                                <strong>{{ $staff->first_name }} {{ $staff->last_name }}</strong>
                                                <small>{{ $staff->position ?? '' }}</small>
                                            </div>
                                        @empty
                                            <span class="text-muted">Not assigned</span>
                                        @endforelse
                                    </td>
                                    <td>{{ $item['assistance_type'] ?? '-' }}</td>
                                    <td>{{ $item['notes'] ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr class="empty-row">
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <p>No beneficiaries assigned to this project yet</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer" id="beneficiaryCountInfo"></div>
                </div>
            </div>
            @else
            <!-- Number Selection Mode Info -->
            <div class="number-mode-info">
                <div class="info-icon">
                    <i class="fas fa-hashtag"></i>
                </div>
                <div class="info-content">
                    <h5>Number-Only Selection Mode</h5>
                    <p>This project uses number-only selection. <strong>{{ number_format($project->expected_beneficiary_count ?? 0) }}</strong> total beneficiaries are expected for this project.</p>
                    <small>Individual beneficiary details are not listed because the project was created with number-only selection.</small>
                </div>
            </div>
            @endif

            <!-- Staff Table -->
            <div class="data-table-card">
                <div class="data-table-header">
                    <div class="header-left">
                        <i class="fas fa-user-tie"></i>
                        <h5>Staff Members</h5>
                    </div>
                    <div class="header-right">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="staffSearch" placeholder="Search by name, position...">
                        </div>
                    </div>
                </div>
                <div class="data-table-body">
                    <div class="table-responsive">
                        <table class="data-table" id="staffTable">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th width="60">Photo</th>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Contact</th>
                                    <th>Assigned Beneficiaries</th>
                                </tr>
                            </thead>
                            <tbody id="staffList">
                                @php
                                    $staffMap = [];
                                    foreach($project->beneficiaryAssignments as $assignment) {
                                        if ($assignment->assignedStaff) {
                                            $staffId = $assignment->assignedStaff->id;
                                            if (!isset($staffMap[$staffId])) {
                                                $staffMap[$staffId] = [
                                                    'staff' => $assignment->assignedStaff, 
                                                    'beneficiaries' => []
                                                ];
                                            }
                                            if ($project->beneficiary_selection_type == 'list' && $assignment->beneficiary) {
                                                $beneficiaryName = $assignment->beneficiary->full_name ?? 'Unknown';
                                                if (!in_array($beneficiaryName, $staffMap[$staffId]['beneficiaries'])) {
                                                    $staffMap[$staffId]['beneficiaries'][] = $beneficiaryName;
                                                }
                                            }
                                        }
                                    }
                                    if ($project->beneficiary_selection_type == 'number') {
                                        foreach($project->beneficiaryAssignments as $assignment) {
                                            if ($assignment->assignedStaff) {
                                                $staffId = $assignment->assignedStaff->id;
                                                if (!isset($staffMap[$staffId])) {
                                                    $staffMap[$staffId] = [
                                                        'staff' => $assignment->assignedStaff, 
                                                        'beneficiaries' => []
                                                    ];
                                                }
                                                if (empty($staffMap[$staffId]['beneficiaries'])) {
                                                    $staffMap[$staffId]['beneficiaries'][] = 'All ' . number_format($project->expected_beneficiary_count ?? 0) . ' Expected Beneficiaries';
                                                }
                                            }
                                        }
                                    }
                                    $staffCounter = 1;
                                @endphp
                                @forelse($staffMap as $staffData)
                                @php $staff = $staffData['staff']; @endphp
                                <tr>
                                    <td>{{ $staffCounter++ }}</td>
                                    <td>
                                        @if($staff->photo)
                                            <div class="staff-avatar">
                                                <img src="{{ asset('storage/'.$staff->photo) }}" alt="{{ $staff->first_name }}">
                                            </div>
                                        @else
                                            <div class="staff-avatar-placeholder">
                                                {{ strtoupper(substr($staff->first_name, 0, 1)) }}{{ strtoupper(substr($staff->last_name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="staff-name"><strong>{{ $staff->first_name }} {{ $staff->last_name }}</strong></div>
                                        @if($staff->staff_id)<div class="staff-id"><i class="fas fa-id-badge"></i> ID: {{ $staff->staff_id }}</div>@endif
                                    </td>
                                    <td>{{ $staff->position ?? '-' }}</td>
                                    <td>
                                        @if($staff->phone)<div class="contact-item"><i class="fas fa-phone"></i> {{ $staff->phone }}</div>@endif
                                        @if($staff->email)<div class="contact-item"><i class="fas fa-envelope"></i> {{ $staff->email }}</div>@endif
                                        @if(!$staff->phone && !$staff->email)<span class="text-muted">No contact info</span>@endif
                                    </td>
                                    <td>
                                        @if($project->beneficiary_selection_type == 'number')
                                            <span class="assigned-badge all">
                                                <i class="fas fa-people-arrows"></i> {{ $staffData['beneficiaries'][0] ?? 'Assigned to all beneficiaries' }}
                                            </span>
                                        @else
                                            @php $benCount = count($staffData['beneficiaries']); @endphp
                                            <div class="beneficiary-assignments">
                                                <span class="assigned-badge count">{{ $benCount }} beneficiary(ies)</span>
                                                @if($benCount > 0 && $benCount <= 3)
                                                    <div class="beneficiary-names">
                                                        @foreach($staffData['beneficiaries'] as $beneficiary)
                                                            <small>• {{ Str::limit($beneficiary, 35) }}</small>
                                                        @endforeach
                                                    </div>
                                                @elseif($benCount > 3)
                                                    <button type="button" class="view-all-btn" data-staff="{{ $staff->first_name }} {{ $staff->last_name }}" data-beneficiaries='@json($staffData["beneficiaries"])'>
                                                        <i class="fas fa-eye"></i> View all {{ $benCount }} beneficiaries
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr class="empty-row">
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="fas fa-user-slash"></i>
                                            <p>No staff members assigned to this project yet</p>
                                            @if($project->beneficiary_selection_type == 'number')
                                                <a href="{{ route('projects.edit', $project->id) }}" class="btn-primary-small">Assign Staff Now</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer" id="staffCountInfo"></div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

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
    transform: translateX(-3px);
    color: #0f172a;
}

.btn-edit-header {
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

.btn-edit-header:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    color: white;
}

/* Details Card */
.details-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.details-card-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.8rem;
    color: #ffc107;
}

.header-title h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 5px;
    font-size: 1.5rem;
}

.header-title p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.8rem;
}

.header-status {
    margin-left: auto;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 20px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.8rem;
}

.status-badge.ongoing {
    background: rgba(13, 110, 253, 0.15);
    color: #0d6efd;
}

.status-badge.completed {
    background: rgba(25, 135, 84, 0.15);
    color: #198754;
}

.status-badge.planned {
    background: rgba(255, 193, 7, 0.15);
    color: #e0a800;
}

.details-card-body {
    padding: 35px;
}

/* Info Cards Mini */
.info-card-mini {
    background: #f8fafc;
    border-radius: 20px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: all 0.3s ease;
    height: 100%;
}

.info-card-mini:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
}

.info-card-mini-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-card-mini-icon i {
    font-size: 1.3rem;
    color: #0d6efd;
}

.info-card-mini-content {
    flex: 1;
}

.info-label {
    font-size: 0.7rem;
    color: #64748b;
    display: block;
}

.info-value {
    font-size: 0.85rem;
    font-weight: 600;
    color: #0f172a;
}

/* Image Preview */
.image-preview-card {
    background: #f8fafc;
    border-radius: 20px;
    overflow: hidden;
}

.image-preview-header {
    background: #f1f5f9;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.image-preview-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.image-preview-header span {
    font-weight: 600;
    color: #0f172a;
}

.image-preview-body {
    padding: 20px;
    text-align: center;
}

.preview-image {
    max-width: 100%;
    max-height: 250px;
    object-fit: contain;
    border-radius: 12px;
}

/* Beneficiary Card */
.beneficiary-card {
    border-radius: 20px;
    overflow: hidden;
    height: 100%;
    transition: all 0.3s ease;
}

.beneficiary-card.list-mode {
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.05), rgba(13, 110, 253, 0.02));
    border: 1px solid rgba(13, 110, 253, 0.1);
}

.beneficiary-card.number-mode {
    background: linear-gradient(135deg, rgba(255, 193, 7, 0.05), rgba(255, 193, 7, 0.02));
    border: 1px solid rgba(255, 193, 7, 0.1);
}

.beneficiary-card-header {
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.beneficiary-card-header i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.beneficiary-card-header h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
    font-size: 1rem;
}

.beneficiary-card-body {
    padding: 20px;
}

.selection-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.selection-badge.list {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.selection-badge.number {
    background: rgba(255, 193, 7, 0.1);
    color: #e0a800;
}

.beneficiary-stats {
    text-align: center;
}

.stat-large {
    margin-bottom: 15px;
}

.stat-number {
    font-size: 2rem;
    font-weight: 800;
    color: #0f172a;
    display: block;
}

.stat-label {
    font-size: 0.7rem;
    color: #64748b;
}

.stat-progress {
    margin-top: 15px;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    margin-bottom: 5px;
}

.percentage-badge {
    padding: 2px 8px;
    border-radius: 50px;
    font-weight: 600;
}

.percentage-badge.success {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.percentage-badge.warning {
    background: rgba(255, 193, 7, 0.1);
    color: #e0a800;
}

.percentage-badge.danger {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.progress-bar-custom {
    height: 6px;
    background: #e2e8f0;
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #0d6efd, #0099ff);
    border-radius: 3px;
    transition: width 0.3s ease;
}

/* Staff Card */
.staff-card {
    background: linear-gradient(135deg, rgba(25, 135, 84, 0.05), rgba(25, 135, 84, 0.02));
    border: 1px solid rgba(25, 135, 84, 0.1);
    border-radius: 20px;
    overflow: hidden;
    height: 100%;
}

.staff-card-header {
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.staff-card-header i {
    font-size: 1.1rem;
    color: #198754;
}

.staff-card-header h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
    font-size: 1rem;
}

.staff-card-body {
    padding: 20px;
    text-align: center;
}

.staff-stats .stat-number {
    color: #198754;
}

.staff-icon {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(25, 135, 84, 0.1);
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    color: #198754;
    margin-top: 10px;
}

.staff-icon.warning {
    background: rgba(255, 193, 7, 0.1);
    color: #e0a800;
}

/* Content Sections */
.content-section {
    margin-bottom: 25px;
}

.content-section-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 10px;
    border-bottom: 2px solid #eef2f6;
    margin-bottom: 15px;
}

.content-section-header i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.content-section-header h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.content-section-body p {
    color: #475569;
    line-height: 1.7;
}

/* Provinces List */
.provinces-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.province-badge {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.8rem;
    color: #475569;
}

.province-badge i {
    margin-right: 5px;
    color: #0d6efd;
}

/* Data Table Card */
.data-table-card {
    margin-top: 30px;
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.data-table-header {
    background: #f8fafc;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    border-bottom: 1px solid #eef2f6;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.header-left i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.header-left h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.header-right {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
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
    font-size: 0.8rem;
}

.search-box input {
    padding: 8px 12px 8px 35px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.8rem;
    width: 220px;
    background: white;
}

.search-box input:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.filter-select {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.8rem;
    background: white;
    cursor: pointer;
}

.data-table-body {
    padding: 0;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    padding: 12px 15px;
    font-size: 0.7rem;
    font-weight: 600;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #eef2f6;
    text-align: left;
}

.data-table td {
    padding: 15px;
    font-size: 0.8rem;
    color: #334155;
    border-bottom: 1px solid #eef2f6;
    vertical-align: top;
}

.data-table tr:hover {
    background: #f8fafc;
}

.table-footer {
    padding: 12px 15px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
    font-size: 0.7rem;
    color: #64748b;
}

/* Beneficiary Details */
.beneficiary-name {
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 5px;
}

.beneficiary-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 0.7rem;
    color: #64748b;
    margin-bottom: 5px;
}

.beneficiary-location {
    font-size: 0.7rem;
    color: #94a3b8;
}

.beneficiary-location i {
    margin-right: 3px;
}

/* Staff Badge */
.staff-badge {
    background: #eef2ff;
    padding: 6px 12px;
    border-radius: 12px;
    margin-bottom: 6px;
}

.staff-badge strong {
    font-size: 0.75rem;
    color: #0f172a;
    display: block;
}

.staff-badge small {
    font-size: 0.65rem;
    color: #64748b;
}

/* Staff Avatar */
.staff-avatar {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    overflow: hidden;
}

.staff-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.staff-avatar-placeholder {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1rem;
}

.staff-name {
    margin-bottom: 3px;
}

.staff-id {
    font-size: 0.65rem;
    color: #94a3b8;
}

.contact-item {
    font-size: 0.7rem;
    color: #64748b;
    margin-bottom: 3px;
}

.contact-item i {
    width: 20px;
}

/* Assigned Badges */
.assigned-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-bottom: 8px;
}

.assigned-badge.count {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.assigned-badge.all {
    background: rgba(255, 193, 7, 0.1);
    color: #e0a800;
}

.beneficiary-names {
    margin-top: 8px;
}

.beneficiary-names small {
    display: block;
    font-size: 0.65rem;
    color: #64748b;
    margin-bottom: 3px;
}

.view-all-btn {
    background: transparent;
    border: none;
    color: #0d6efd;
    font-size: 0.7rem;
    font-weight: 500;
    cursor: pointer;
    padding: 0;
}

.view-all-btn:hover {
    text-decoration: underline;
}

/* Number Mode Info */
.number-mode-info {
    background: #fff3cd;
    border-radius: 20px;
    padding: 25px;
    display: flex;
    gap: 20px;
    align-items: center;
    margin-top: 25px;
}

.number-mode-info .info-icon i {
    font-size: 2.5rem;
    color: #f59e0b;
}

.number-mode-info h5 {
    font-weight: 700;
    margin: 0 0 5px;
    color: #78350f;
}

.number-mode-info p {
    margin: 0 0 5px;
    color: #78350f;
}

.number-mode-info small {
    color: #78350f;
    opacity: 0.8;
}

/* Empty State */
.empty-row td {
    padding: 40px !important;
}

.empty-state {
    text-align: center;
    padding: 30px;
}

.empty-state i {
    font-size: 3rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-state p {
    color: #94a3b8;
    margin-bottom: 15px;
}

.btn-primary-small {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-primary-small:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    color: white;
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .details-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .header-status {
        margin-left: 0;
    }
    
    .header-actions {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .details-card-body {
        padding: 20px;
    }
    
    .header-actions {
        flex-direction: column;
    }
    
    .btn-outline-header, .btn-edit-header {
        justify-content: center;
    }
    
    .data-table-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .header-right {
        flex-direction: column;
    }
    
    .search-box input {
        width: 100%;
    }
    
    .filter-select {
        width: 100%;
    }
    
    .data-table thead {
        display: none;
    }
    
    .data-table tbody tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        padding: 15px;
    }
    
    .data-table td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border: none;
    }
    
    .data-table td:before {
        content: attr(data-label);
        font-weight: 600;
        color: #0f172a;
        font-size: 0.7rem;
        margin-right: 15px;
        min-width: 100px;
    }
    
    .number-mode-info {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Add data-label attributes for responsive table
document.addEventListener('DOMContentLoaded', function() {
    const tableHeaders = document.querySelectorAll('.data-table thead th');
    const tableRows = document.querySelectorAll('.data-table tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText.trim();
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    filterBeneficiaries();
    filterStaff();
});

// Filter Beneficiaries
function filterBeneficiaries() {
    const searchInput = document.getElementById('beneficiarySearch');
    const filterSelect = document.getElementById('beneficiaryFilter');
    const rows = document.querySelectorAll('#beneficiariesList tr');
    let visibleCount = 0;
    
    if (!rows.length) return;
    
    const searchText = searchInput ? searchInput.value.toLowerCase() : '';
    const filterValue = filterSelect ? filterSelect.value : 'all';
    
    rows.forEach(row => {
        let show = true;
        
        if (row.cells && row.cells[1]) {
            const text = row.cells[1].textContent.toLowerCase();
            const hasStaff = row.dataset.hasStaff === 'yes';
            
            if (searchText && !text.includes(searchText)) show = false;
            if (show && filterValue !== 'all') {
                if (filterValue === 'with-staff' && !hasStaff) show = false;
                if (filterValue === 'without-staff' && hasStaff) show = false;
            }
            
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        }
    });
    
    const countInfo = document.getElementById('beneficiaryCountInfo');
    if (countInfo) {
        const total = rows.length;
        countInfo.innerHTML = `Showing ${visibleCount} of ${total} beneficiaries`;
    }
}

// Filter Staff
function filterStaff() {
    const searchInput = document.getElementById('staffSearch');
    const rows = document.querySelectorAll('#staffList tr');
    let visibleCount = 0;
    
    if (!rows.length) return;
    
    const searchText = searchInput ? searchInput.value.toLowerCase() : '';
    
    rows.forEach(row => {
        if (row.cells && row.cells[2]) {
            const text = row.cells[2].textContent.toLowerCase() + ' ' + (row.cells[3] ? row.cells[3].textContent.toLowerCase() : '');
            const matches = !searchText || text.includes(searchText);
            
            row.style.display = matches ? '' : 'none';
            if (matches) visibleCount++;
        }
    });
    
    const countInfo = document.getElementById('staffCountInfo');
    if (countInfo) {
        const total = rows.length;
        countInfo.innerHTML = `Showing ${visibleCount} of ${total} staff members`;
    }
}

// Event Listeners
const beneficiarySearch = document.getElementById('beneficiarySearch');
if (beneficiarySearch) beneficiarySearch.addEventListener('keyup', filterBeneficiaries);

const beneficiaryFilter = document.getElementById('beneficiaryFilter');
if (beneficiaryFilter) beneficiaryFilter.addEventListener('change', filterBeneficiaries);

const staffSearch = document.getElementById('staffSearch');
if (staffSearch) staffSearch.addEventListener('keyup', filterStaff);

// View beneficiaries for staff member
document.querySelectorAll('.view-all-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const staffName = this.dataset.staff;
        const beneficiaries = JSON.parse(this.dataset.beneficiaries);
        
        let html = '<div style="max-height: 400px; overflow-y: auto;"><ul class="list-unstyled">';
        beneficiaries.forEach((ben, index) => {
            html += `<li class="py-2 border-bottom"><i class="fas fa-user"></i> ${escapeHtml(ben)}</li>`;
        });
        html += '</ul></div>';
        
        Swal.fire({
            title: `Beneficiaries assigned to ${staffName}`,
            html: html,
            icon: 'info',
            confirmButtonText: 'Close',
            confirmButtonColor: '#0d6efd'
        });
    });
});

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

@endsection