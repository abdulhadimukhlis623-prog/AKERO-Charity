{{-- resources/views/admin/leaders/index.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Leadership Management</h4>
            <p class="text-muted small mb-0">Manage your organization leaders efficiently</p>
        </div>
        <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#leaderModal" onclick="resetForm()">
            <i class="fas fa-plus-circle me-2"></i>Add New Leader
        </button>
    </div>

    <!-- Search & Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-5 col-lg-4">
            <div class="input-group rounded-pill shadow-sm">
                <span class="input-group-text bg-white border-end-0 rounded-start-pill">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" id="searchInput" class="form-control border-start-0 rounded-end-pill" 
                       placeholder="Search by name, position, email or group...">
            </div>
        </div>
        <div class="col-md-7 col-lg-8">
            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                <div class="bg-light rounded-pill px-3 py-2">
                    <i class="fas fa-users text-primary me-1"></i>
                    <span class="fw-semibold" id="totalCount">0</span>
                    <span class="text-muted">Total Leaders</span>
                </div>
                <div class="bg-light rounded-pill px-3 py-2">
                    <i class="fas fa-check-circle text-success me-1"></i>
                    <span class="fw-semibold" id="activeCount">0</span>
                    <span class="text-muted">Active</span>
                </div>
                <button id="clearSearchBtn" class="btn btn-outline-secondary rounded-pill d-none">
                    <i class="fas fa-times me-1"></i>Clear Search
                </button>
            </div>
        </div>
    </div>

    <!-- Leaders Grid/Card View (Responsive) -->
    <div class="row g-4" id="leadersContainer">
        <!-- Leaders will be loaded dynamically here -->
    </div>

    <!-- No Results Message -->
    <div id="noResultsMsg" class="text-center py-5 d-none">
        <i class="fas fa-user-slash fa-4x text-muted mb-3"></i>
        <h5 class="text-muted">No leaders found</h5>
        <p class="text-muted small">Try adjusting your search or add a new leader.</p>
    </div>
</div>

<!-- ============================================ -->
<!-- MODAL: Create / Edit Leader (Unified Form) -->
<!-- ============================================ -->
<div class="modal fade" id="leaderModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-semibold" id="modalTitle">
                    <i class="fas fa-user-plus me-2"></i>Add New Leader
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="leaderForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="leader_id" id="leaderId">
                <input type="hidden" name="_method" id="formMethod" value="POST">
                
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="e.g., John Doe">
                                </div>
                                <div class="invalid-feedback" id="name_error"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Position <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-briefcase"></i></span>
                                    <input type="text" name="position" id="position" class="form-control" placeholder="e.g., CEO">
                                </div>
                                <div class="invalid-feedback" id="position_error"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Leadership Group <span class="text-danger">*</span></label>
                                <select name="leadership_group_id" id="leadership_group_id" class="form-select">
                                    <option value="">Select Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="leadership_group_id_error"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Profile Image</label>
                                <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/jpg">
                                <div class="form-text">Max 2MB. JPG, JPEG, PNG only.</div>
                                <div id="imagePreview" class="mt-2"></div>
                                <div class="invalid-feedback" id="image_error"></div>
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="leader@example.com">
                                </div>
                                <div class="invalid-feedback" id="email_error"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                                    <input type="text" name="phone" id="phone" class="form-control" placeholder="+1 234 567 8900">
                                </div>
                                <div class="invalid-feedback" id="phone_error"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <div class="form-check form-switch ps-0">
                                    <input type="checkbox" name="status" id="status" class="form-check-input" value="1" checked style="width: 2.5rem; height: 1.3rem;">
                                    <label class="form-check-label ms-2" id="statusLabel">Active</label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Biography - Full Width -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Biography <span class="text-danger">*</span></label>
                            <textarea name="biography" id="biography" rows="4" class="form-control" placeholder="Write a short biography..."></textarea>
                            <div class="invalid-feedback" id="biography_error"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" id="submitBtn">
                        <i class="fas fa-save me-1"></i>Save Leader
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- MODAL: View Leader Details -->
<!-- ============================================ -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-semibold">
                    <i class="fas fa-id-card me-2"></i>Leader Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="viewContent">
                <!-- Dynamic content -->
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
    .leader-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: none;
        border-radius: 1rem;
        overflow: hidden;
    }
    .leader-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,0.1) !important;
    }
    .leader-img-wrapper {
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        padding: 1rem;
        text-align: center;
    }
    .leader-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0.25rem 1rem rgba(0,0,0,0.1);
    }
    .status-badge {
        font-size: 0.7rem;
        padding: 0.3rem 0.6rem;
        border-radius: 2rem;
        font-weight: 600;
    }
    .action-btn {
        padding: 0.25rem 0.6rem;
        border-radius: 2rem;
        font-size: 0.8rem;
        transition: all 0.2s;
    }
    .search-highlight {
        background-color: #fff3cd;
        padding: 0 0.2rem;
        border-radius: 0.2rem;
        font-weight: 500;
    }
    @media (max-width: 768px) {
        .leader-img {
            width: 80px;
            height: 80px;
        }
        .action-btn {
            padding: 0.2rem 0.5rem;
            font-size: 0.7rem;
        }
        .card-body {
            padding: 1rem;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Global variables
let allLeaders = [];
let searchTimeout = null;
let currentSearchTerm = '';

// Helper: Fetch all leaders from server
async function fetchLeaders() {
    try {
        const response = await fetch('{{ route("leaders.index") }}?ajax=1', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success) {
            allLeaders = data.leaders;
            renderLeaders();
            updateStats();
        }
    } catch (error) {
        console.error('Error fetching leaders:', error);
        Swal.fire('Error', 'Could not load leaders', 'error');
    }
}

// Render leaders with search highlight
function renderLeaders() {
    const container = document.getElementById('leadersContainer');
    const noResults = document.getElementById('noResultsMsg');
    const searchTerm = currentSearchTerm.toLowerCase().trim();
    
    let filteredLeaders = allLeaders;
    if (searchTerm) {
        filteredLeaders = allLeaders.filter(leader => 
            leader.name.toLowerCase().includes(searchTerm) ||
            leader.position.toLowerCase().includes(searchTerm) ||
            (leader.email && leader.email.toLowerCase().includes(searchTerm)) ||
            (leader.group && leader.group.name.toLowerCase().includes(searchTerm))
        );
    }
    
    if (filteredLeaders.length === 0) {
        container.innerHTML = '';
        noResults.classList.remove('d-none');
        return;
    }
    
    noResults.classList.add('d-none');
    
    // Helper to highlight text
    function highlightText(text, term) {
        if (!term || !text) return text || '';
        const regex = new RegExp(`(${term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
        return String(text).replace(regex, '<mark class="search-highlight">$1</mark>');
    }
    
    let html = '';
    filteredLeaders.forEach(leader => {
        const imageUrl = leader.image ? `{{ asset('uploads/leaders/') }}/${leader.image}` : 'https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&size=120&name=' + encodeURIComponent(leader.name);
        const statusClass = leader.status ? 'bg-success' : 'bg-secondary';
        const statusText = leader.status ? 'Active' : 'Inactive';
        
        html += `
            <div class="col-md-6 col-lg-4">
                <div class="card leader-card shadow-sm h-100">
                    <div class="leader-img-wrapper">
                        <img src="${imageUrl}" class="leader-img" alt="${leader.name}" onerror="this.src='https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&size=120&name=${encodeURIComponent(leader.name)}'">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-1">${highlightText(leader.name, searchTerm)}</h5>
                        <p class="text-primary small mb-2">${highlightText(leader.position, searchTerm)}</p>
                        <p class="small text-muted mb-2"><i class="fas fa-layer-group me-1"></i> ${leader.group ? highlightText(leader.group.name, searchTerm) : '-'}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="status-badge ${statusClass} text-white">${statusText}</span>
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-outline-info action-btn" onclick="viewLeader(${leader.id})" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-warning action-btn" onclick="editLeader(${leader.id})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger action-btn" onclick="deleteLeader(${leader.id})" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pb-3 pt-0">
                        <div class="d-flex justify-content-between small text-muted">
                            <span><i class="fas fa-envelope me-1"></i> ${leader.email || 'N/A'}</span>
                            <span><i class="fas fa-phone me-1"></i> ${leader.phone || 'N/A'}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// Update statistics
function updateStats() {
    document.getElementById('totalCount').textContent = allLeaders.length;
    const activeCount = allLeaders.filter(l => l.status === 1).length;
    document.getElementById('activeCount').textContent = activeCount;
}

// Reset form for create
function resetForm() {
    document.getElementById('leaderForm').reset();
    document.getElementById('leaderId').value = '';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Add New Leader';
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-1"></i>Save Leader';
    document.getElementById('status').checked = true;
    document.getElementById('statusLabel').innerText = 'Active';
    document.getElementById('imagePreview').innerHTML = '';
    // Clear all validation errors
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');
}

// Edit leader
async function editLeader(id) {
    const leader = allLeaders.find(l => l.id === id);
    if (!leader) return;
    
    resetForm();
    document.getElementById('leaderId').value = leader.id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit me-2"></i>Edit Leader';
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-1"></i>Update Leader';
    
    document.getElementById('name').value = leader.name;
    document.getElementById('position').value = leader.position;
    document.getElementById('leadership_group_id').value = leader.leadership_group_id;
    document.getElementById('email').value = leader.email || '';
    document.getElementById('phone').value = leader.phone || '';
    document.getElementById('biography').value = leader.biography;
    document.getElementById('status').checked = leader.status === 1;
    document.getElementById('statusLabel').innerText = leader.status === 1 ? 'Active' : 'Inactive';
    
    if (leader.image) {
        const imgHtml = `<img src="{{ asset('uploads/leaders/') }}/${leader.image}" class="img-thumbnail" style="max-height: 80px;">`;
        document.getElementById('imagePreview').innerHTML = imgHtml;
    } else {
        document.getElementById('imagePreview').innerHTML = '';
    }
    
    const modal = new bootstrap.Modal(document.getElementById('leaderModal'));
    modal.show();
}

// View leader details
async function viewLeader(id) {
    try {
        const response = await fetch(`/leaders/${id}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const leader = await response.json();
        
        const imageUrl = leader.image ? `{{ asset('uploads/leaders/') }}/${leader.image}` : 'https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&size=200&name=' + encodeURIComponent(leader.name);
        const statusBadge = leader.status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
        
        const content = `
            <div class="row">
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    <img src="${imageUrl}" class="img-fluid rounded-circle shadow" style="max-width: 180px; border: 3px solid #fff;" alt="${leader.name}">
                </div>
                <div class="col-md-8">
                    <h3 class="fw-bold">${leader.name}</h3>
                    <h5 class="text-primary">${leader.position}</h5>
                    <p class="mb-2"><i class="fas fa-layer-group me-2 text-muted"></i> ${leader.group ? leader.group.name : '-'} ${statusBadge}</p>
                    <hr>
                    <p><i class="fas fa-envelope me-2 text-muted"></i> ${leader.email || 'Not provided'}</p>
                    <p><i class="fas fa-phone me-2 text-muted"></i> ${leader.phone || 'Not provided'}</p>
                    <div class="mt-3">
                        <strong>Biography:</strong>
                        <p class="mt-2 text-muted">${leader.biography || 'No biography provided.'}</p>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('viewContent').innerHTML = content;
        const modal = new bootstrap.Modal(document.getElementById('viewModal'));
        modal.show();
    } catch (error) {
        Swal.fire('Error', 'Could not load leader details', 'error');
    }
}

// Delete leader
function deleteLeader(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/leaders/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Deleted!', data.message, 'success');
                    fetchLeaders(); // Refresh list
                } else {
                    Swal.fire('Error', data.message || 'Delete failed', 'error');
                }
            })
            .catch(() => Swal.fire('Error', 'Network error', 'error'));
        }
    });
}

// Toggle status switch label
document.getElementById('status')?.addEventListener('change', function() {
    const label = document.getElementById('statusLabel');
    label.innerText = this.checked ? 'Active' : 'Inactive';
});

// Handle form submission (Create/Update)
document.getElementById('leaderForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const leaderId = document.getElementById('leaderId').value;
    const method = leaderId ? 'PUT' : 'POST';
    const url = leaderId ? `/leaders/${leaderId}` : '{{ route("leaders.store") }}';
    
    const formData = new FormData(this);
    if (method === 'PUT') {
        formData.append('_method', 'PUT');
    }
    
    // Clear previous errors
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (!data.success) {
            // Display validation errors
            if (data.errors) {
                for (const [field, messages] of Object.entries(data.errors)) {
                    const input = document.getElementById(field);
                    const errorDiv = document.getElementById(`${field}_error`);
                    if (input && errorDiv) {
                        input.classList.add('is-invalid');
                        errorDiv.innerText = messages[0];
                    } else {
                        // Fallback for general errors
                        Swal.fire('Validation Error', messages[0], 'error');
                    }
                }
            } else {
                Swal.fire('Error', data.message || 'Something went wrong', 'error');
            }
            return;
        }
        
        // Success
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
        });
        
        // Close modal and refresh
        bootstrap.Modal.getInstance(document.getElementById('leaderModal')).hide();
        fetchLeaders();
        resetForm();
        
    } catch (error) {
        console.error(error);
        Swal.fire('Error', 'Network error occurred', 'error');
    }
});

// Search functionality with debounce
document.getElementById('searchInput').addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        currentSearchTerm = e.target.value;
        renderLeaders();
        const clearBtn = document.getElementById('clearSearchBtn');
        if (currentSearchTerm) {
            clearBtn.classList.remove('d-none');
        } else {
            clearBtn.classList.add('d-none');
        }
    }, 300);
});

document.getElementById('clearSearchBtn').addEventListener('click', function() {
    document.getElementById('searchInput').value = '';
    currentSearchTerm = '';
    renderLeaders();
    this.classList.add('d-none');
});

// Initial load
document.addEventListener('DOMContentLoaded', () => {
    fetchLeaders();
});
</script>
@endsection