@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-3 px-md-4">

    <div class="row justify-content-center">
        <div class="col-xl-12">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center flex-wrap">
                    <h4 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-folder2-open me-2"></i>Projects List
                    </h4>
                    <div class="d-flex gap-2 mt-2 mt-sm-0">
                        <div class="input-group" style="width: 250px;">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchProject" class="form-control" placeholder="Search projects...">
                        </div>
                        <a href="{{ route('projects.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Add Project
                        </a>
                    </div>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="projectsTable">
                            <thead class="table-light">
                                <tr>
                                    <th><a href="#" class="sort-link text-dark text-decoration-none" data-sort="title">Title <i class="bi bi-arrow-down-up"></i></a></th>
                                    <th>Sector</th>
                                    <th>Donor</th>
                                    <th class="text-center">Beneficiaries</th>
                                    <th class="text-center">Limit</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Created</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="projectsTableBody">
                                @forelse($projects as $project)
                                <tr class="project-row">
                                    <td class="fw-semibold">
                                        <a href="{{ route('projects.show', $project->id) }}" class="text-primary text-decoration-none">
                                            {{ Str::limit($project->title, 50) }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $project->category->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td>{{ $project->donor->name ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-info rounded-pill">
                                            {{ number_format($project->unique_beneficiaries) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                       @php
    $assignedCount = $project->unique_beneficiaries;
    $limit = $project->beneficiaries_limit ?? 100;
    $percentage = ($assignedCount / $limit) * 100;
@endphp
                                        <div class="d-flex flex-column">
                                            <span>{{ number_format($assignedCount) }} / {{ number_format($limit) }}</span>
                                            <div class="progress" style="height: 4px; width: 80px; margin: 0 auto;">
                                                <div class="progress-bar {{ $percentage >= 100 ? 'bg-danger' : ($percentage >= 80 ? 'bg-warning' : 'bg-success') }}" 
                                                     style="width: {{ min($percentage, 100) }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $status = $project->status;
                                            $statusClass = $status == 'ongoing' ? 'success' : ($status == 'completed' ? 'primary' : 'warning');
                                            $statusIcon = $status == 'ongoing' ? 'play-circle' : ($status == 'completed' ? 'check-circle' : 'clock');
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            <i class="bi bi-{{ $statusIcon }} me-1"></i>
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td class="text-center text-muted small">
                                        {{ $project->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('projects.show', $project->id) }}" 
                                               class="btn btn-outline-info btn-sm" 
                                               title="View Details">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('projects.edit', $project->id) }}" 
                                               class="btn btn-outline-warning btn-sm" 
                                               title="Edit Project">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                           <button type="button" 
        class="btn btn-outline-danger btn-sm delete-project" 
        data-id="{{ $project->id }}"
        data-url="{{ route('projects.destroy', $project->id) }}"
        data-title="{{ $project->title }}"
        title="Delete Project">
    <i class="bi bi-trash"></i>
</button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="bi bi-folder2-open display-4 d-block mb-2"></i>
                                        No projects found. Click "Add Project" to create one.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if(method_exists($projects, 'links'))
                <div class="card-footer bg-white border-top">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="text-muted small">
                            Showing {{ $projects->firstItem() ?? 0 }} to {{ $projects->lastItem() ?? 0 }} of {{ $projects->total() }} projects
                        </div>
                        {{ $projects->links() }}
                    </div>
                </div>
                @endif

            </div>

        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Delete Project</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteProjectTitle"></strong>?</p>
                <p class="text-muted small mb-0">This action cannot be undone. All beneficiary assignments will also be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Project</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ========== LIVE SEARCH ==========
const searchInput = document.getElementById('searchProject');
const tableRows = document.querySelectorAll('#projectsTableBody .project-row');

if (searchInput) {
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        
        tableRows.forEach(row => {
            const title = row.querySelector('td:first-child a')?.textContent.toLowerCase() || '';
            const sector = row.querySelector('td:nth-child(2) .badge')?.textContent.toLowerCase() || '';
            const donor = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
            const status = row.querySelector('td:nth-child(6) .badge')?.textContent.toLowerCase() || '';
            
            if (title.includes(searchTerm) || sector.includes(searchTerm) || donor.includes(searchTerm) || status.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}

// ========== SORTING FUNCTIONALITY ==========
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
        
        // Update arrow icons
        document.querySelectorAll('.sort-link i').forEach(icon => {
            icon.className = 'bi bi-arrow-down-up';
        });
        const icon = this.querySelector('i');
        icon.className = sortDirection === 'asc' ? 'bi bi-arrow-up' : 'bi bi-arrow-down';
    });
});

function sortTable(sortBy, direction) {
    const tbody = document.getElementById('projectsTableBody');
    const rows = Array.from(tbody.querySelectorAll('.project-row'));
    
    rows.sort((a, b) => {
        let aVal, bVal;
        
        switch(sortBy) {
            case 'title':
                aVal = a.querySelector('td:first-child a')?.textContent.toLowerCase() || '';
                bVal = b.querySelector('td:first-child a')?.textContent.toLowerCase() || '';
                break;
            default:
                aVal = a.querySelector('td:first-child a')?.textContent.toLowerCase() || '';
                bVal = b.querySelector('td:first-child a')?.textContent.toLowerCase() || '';
        }
        
        if (direction === 'asc') {
            return aVal < bVal ? -1 : aVal > bVal ? 1 : 0;
        } else {
            return aVal > bVal ? -1 : aVal < bVal ? 1 : 0;
        }
    });
    
    rows.forEach(row => tbody.appendChild(row));
}
// ========== SIMPLE DELETE FUNCTIONALITY ==========
document.querySelectorAll('.delete-project').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        
        const projectId = this.dataset.id;
        const projectTitle = this.dataset.title;
        const deleteUrl = this.dataset.url;
        
        Swal.fire({
            title: 'Are you sure?',
            text: `Delete "${projectTitle}"? This action cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Send delete request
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
                        
                        // Remove the row from table
                        const row = button.closest('tr');
                        if (row) {
                            row.remove();
                        }
                        
                        // Check if no rows left
                        const tbody = document.getElementById('projectsTableBody');
                        if (tbody && tbody.children.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-5">No projects found. Click "Add Project" to create one.</td></tr>';
                        }
                        
                        // Optional: reload page after 1.5 seconds
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        Swal.fire('Error!', data.message || 'Delete failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error!', 'Network error. Please try again.', 'error');
                });
            }
        });
    });
});
// ========== EXPORT FUNCTIONALITY (Optional) ==========
// Add this if you want export button in header
function exportToCSV() {
    const rows = document.querySelectorAll('#projectsTableBody .project-row');
    let csv = '"Title","Sector","Donor","Beneficiaries","Status","Created"\n';
    
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            const title = row.querySelector('td:first-child a')?.textContent || '';
            const sector = row.querySelector('td:nth-child(2) .badge')?.textContent || '';
            const donor = row.querySelector('td:nth-child(3)')?.textContent || '';
            const beneficiaries = row.querySelector('td:nth-child(4) .badge')?.textContent || '';
            const status = row.querySelector('td:nth-child(6) .badge')?.textContent || '';
            const created = row.querySelector('td:nth-child(7)')?.textContent || '';
            
            csv += `"${title}","${sector}","${donor}","${beneficiaries}","${status}","${created}"\n`;
        }
    });
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'projects_export.csv';
    link.click();
    URL.revokeObjectURL(link.href);
}

// ========== STATUS COLOR UPDATE (Real-time) ==========
function updateStatusColors() {
    document.querySelectorAll('.project-row').forEach(row => {
        const statusBadge = row.querySelector('td:nth-child(6) .badge');
        if (statusBadge) {
            const status = statusBadge.textContent.trim().toLowerCase();
            statusBadge.className = `badge bg-${status === 'ongoing' ? 'success' : (status === 'completed' ? 'primary' : 'warning')}`;
        }
    });
}

// Run on page load
document.addEventListener('DOMContentLoaded', function() {
    updateStatusColors();
});
</script>

<style>
.table th {
    font-weight: 600;
    white-space: nowrap;
}
.sort-link {
    cursor: pointer;
}
.sort-link:hover {
    color: #0d6efd !important;
}
.btn-group .btn {
    margin: 0 2px;
}
.progress {
    background-color: #e9ecef;
    border-radius: 2px;
}
.table-responsive {
    overflow-x: auto;
}
@media (max-width: 768px) {
    .btn-group .btn-sm {
        padding: 0.25rem 0.4rem;
    }
}
</style>
@endsection