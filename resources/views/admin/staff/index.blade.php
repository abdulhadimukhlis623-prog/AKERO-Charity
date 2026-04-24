@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">
    <style>
        .staff-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .staff-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
        }
        
        .staff-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        /* Toggle Switch Styles */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 34px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: #28a745;
        }
        
        input:focus + .slider {
            box-shadow: 0 0 1px #28a745;
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        /* Status Badge (for table) */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .modal-content {
            border-radius: 20px;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px 20px 0 0;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.1);
        }
        
        .btn-custom {
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-custom-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        
        .btn-custom-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
            color: white;
        }
        
        .photo-preview {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            object-fit: cover;
            margin-top: 10px;
        }
        
        .detail-item {
            padding: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        .detail-label {
            font-weight: 600;
            color: #667eea;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .detail-value {
            font-size: 16px;
            margin-top: 5px;
            color: #333;
        }
        
        .table-custom {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table-custom thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .action-btn {
            padding: 5px 10px;
            margin: 0 3px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .action-btn:hover {
            transform: scale(1.05);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        .is-invalid {
            border-color: #dc3545 !important;
        }
        
        .invalid-feedback {
            display: none;
            font-size: 12px;
            color: #dc3545;
            margin-top: 5px;
        }
        
        /* Search bar styles */
        .search-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .search-container {
            position: relative;
            width: 100%;
        }
        
        .search-container .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            z-index: 1;
        }
        
        .search-container input {
            padding-left: 45px;
            border-radius: 50px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
            height: 45px;
        }
        
        .search-container input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.1);
        }
        
        .filter-select {
            border-radius: 50px;
            border: 2px solid #e0e0e0;
            padding: 8px 20px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            height: 45px;
        }
        
        .filter-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.1);
        }
        
        .search-stats {
            font-size: 14px;
            color: #666;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
        }
        
        .no-results {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        
        .no-results i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .highlight {
            background-color: #fff3cd;
            padding: 0 2px;
            border-radius: 3px;
            font-weight: 600;
        }
        
        .add-btn-wrapper {
            text-align: right;
        }
        
        @media (max-width: 768px) {
            .add-btn-wrapper {
                text-align: left;
                margin-top: 15px;
            }
        }
    </style>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0" style="color: #667eea;">
                <i class="fas fa-users me-2"></i>Staff Management
            </h2>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-section">
        <div class="row align-items-center">
            <div class="col-md-5 mb-3 mb-md-0">
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           id="searchInput" 
                           class="form-control" 
                           placeholder="Search by name, position, email, phone..."
                           autocomplete="off">
                </div>
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
                <select id="statusFilter" class="filter-select form-select">
                    <option value="all">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="col-md-4 add-btn-wrapper">
                <button type="button" class="btn btn-custom btn-custom-primary w-100 w-md-auto" onclick="openCreateModal()">
                    <i class="fas fa-user-plus me-2"></i>Add New Staff
                </button>
            </div>
        </div>
        <div class="search-stats" id="searchStats">
            <i class="fas fa-users me-1"></i> Total: {{ $staff->count() }} staff members
        </div>
    </div>

    <!-- Staff Table -->
    <div class="card shadow-sm staff-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0" id="staffTable">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 10%">Photo</th>
                            <th style="width: 20%">Name</th>
                            <th style="width: 15%">Position</th>
                            <th style="width: 20%">Location</th>
                            <th style="width: 10%">Salary</th>
                            <th style="width: 10%">Status</th>
                            <th style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="staffTableBody">
                        @foreach($staff as $index => $item)
                        <tr id="staff-row-{{ $item->id }}" class="fade-in" data-status="{{ $item->status }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($item->photo)
                                    <img src="{{ asset('storage/'.$item->photo) }}" 
                                         class="staff-avatar">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded-circle" style="width: 50px; height: 50px;">
                                        <i class="fas fa-user text-secondary fa-2x"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="staff-name">
                                <strong>{{ $item->first_name }} {{ $item->last_name }}</strong>
                                <br>
                                <small class="text-muted">{{ $item->email ?? 'No email' }}</small>
                              </td>
                            <td class="staff-position">{{ $item->position }}</td>
                            <td>
                                {{ $item->province->name ?? 'N/A' }}<br>
                                <small>{{ $item->district->name ?? 'N/A' }}</small>
                            </td>
                            <td class="staff-salary">${{ number_format($item->salary ?? 0, 2) }}</td>
                            <td>
                                <span class="status-badge {{ $item->status ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm action-btn" onclick="viewStaff({{ $item->id }})" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning btn-sm action-btn" onclick="editStaff({{ $item->id }})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm action-btn" onclick="deleteStaff({{ $item->id }})" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-user-slash"></i>
                    <h4>No staff members found</h4>
                    <p>Try adjusting your search or filter criteria</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="staffModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus me-2"></i>Add New Staff
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="staffForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="staff_id" id="staff_id">
                    <input type="hidden" name="_method" id="method" value="POST">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Province <span class="text-danger">*</span></label>
                            <select name="province_id" id="province_id" class="form-select" required>
                                <option value="">Select Province</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="province_id_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">District <span class="text-danger">*</span></label>
                            <select name="district_id" id="district_id" class="form-select" required>
                                <option value="">Select District</option>
                            </select>
                            <div class="invalid-feedback" id="district_id_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="first_name" class="form-control" required>
                            <div class="invalid-feedback" id="first_name_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="last_name" class="form-control" required>
                            <div class="invalid-feedback" id="last_name_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Position <span class="text-danger">*</span></label>
                            <input type="text" name="position" id="position" class="form-control" required>
                            <div class="invalid-feedback" id="position_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Salary</label>
                            <input type="number" step="0.01" name="salary" id="salary" class="form-control">
                            <div class="invalid-feedback" id="salary_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control">
                            <div class="invalid-feedback" id="phone_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control">
                            <div class="invalid-feedback" id="email_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Hire Date</label>
                            <input type="date" name="hire_date" id="hire_date" class="form-control">
                            <div class="invalid-feedback" id="hire_date_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" id="photo" class="form-control" accept="image/*" onchange="previewPhoto(this)">
                            <div class="invalid-feedback" id="photo_error"></div>
                            <div id="photoPreview" class="mt-2"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-custom btn-custom-primary" onclick="saveStaff()">
                    <i class="fas fa-save me-2"></i>Save Staff
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user me-2"></i>Staff Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewDetails">
                <!-- Details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Initialize modals when document is ready
document.addEventListener('DOMContentLoaded', function() {
    window.staffModal = new bootstrap.Modal(document.getElementById('staffModal'));
    window.viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    
    // Province change event
    document.getElementById('province_id').addEventListener('change', function() {
        let provinceId = this.value;
        let districtSelect = document.getElementById('district_id');
        
        if (provinceId) {
            districtSelect.innerHTML = '<option value="">Loading...</option>';
            
            fetch(`/admin/get-districts/${provinceId}`)
                .then(response => response.json())
                .then(data => {
                    districtSelect.innerHTML = '<option value="">Select District</option>';
                    data.forEach(district => {
                        districtSelect.innerHTML += `<option value="${district.id}">${district.name}</option>`;
                    });
                })
                .catch(error => {
                    console.error('Error loading districts:', error);
                    districtSelect.innerHTML = '<option value="">Error loading districts</option>';
                });
        } else {
            districtSelect.innerHTML = '<option value="">Select District</option>';
        }
    });
    
    // Initialize search and filter
    initializeSearchAndFilter();
});

// Search and Filter Functions
function initializeSearchAndFilter() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            filterTable();
        });
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            filterTable();
        });
    }
}

function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const tableRows = document.querySelectorAll('#staffTableBody tr');
    let visibleCount = 0;
    let searchTerms = searchTerm.split(' ').filter(term => term.length > 0);
    
    tableRows.forEach(row => {
        let showRow = true;
        
        // Get text content from relevant columns
        const nameCell = row.querySelector('.staff-name');
        const positionCell = row.querySelector('.staff-position');
        const salaryCell = row.querySelector('.staff-salary');
        const locationCell = row.cells[4];
        
        let rowText = '';
        if (nameCell) rowText += nameCell.textContent.toLowerCase() + ' ';
        if (positionCell) rowText += positionCell.textContent.toLowerCase() + ' ';
        if (salaryCell) rowText += salaryCell.textContent.toLowerCase() + ' ';
        if (locationCell) rowText += locationCell.textContent.toLowerCase() + ' ';
        
        // Check if all search terms exist in the row text
        if (searchTerm.length > 0) {
            let allTermsFound = true;
            for (let term of searchTerms) {
                if (!rowText.includes(term)) {
                    allTermsFound = false;
                    break;
                }
            }
            showRow = allTermsFound;
        }
        
        // Check status filter
        if (showRow && statusFilter !== 'all') {
            const rowStatus = row.getAttribute('data-status');
            if (rowStatus !== statusFilter) {
                showRow = false;
            }
        }
        
        // Apply highlight
        if (showRow && searchTerm.length > 0) {
            highlightText(row, searchTerms);
        } else {
            removeHighlight(row);
        }
        
        // Show/hide row
        if (showRow) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update search stats
    const totalRows = tableRows.length;
    const statsDiv = document.getElementById('searchStats');
    const noResultsDiv = document.getElementById('noResults');
    const table = document.getElementById('staffTable');
    
    if (visibleCount === 0) {
        if (noResultsDiv) noResultsDiv.style.display = 'block';
        if (table) table.style.display = 'none';
    } else {
        if (noResultsDiv) noResultsDiv.style.display = 'none';
        if (table) table.style.display = '';
    }
    
    if (statsDiv) {
        if (searchTerm.length > 0 || statusFilter !== 'all') {
            statsDiv.innerHTML = `<i class="fas fa-filter me-1"></i> Showing ${visibleCount} of ${totalRows} staff members`;
        } else {
            statsDiv.innerHTML = `<i class="fas fa-users me-1"></i> Total: ${totalRows} staff members`;
        }
    }
}

function highlightText(row, searchTerms) {
    const textElements = row.querySelectorAll('.staff-name, .staff-position, td:nth-child(5)');
    
    textElements.forEach(element => {
        if (!element) return;
        
        let originalText = element.getAttribute('data-original-text');
        if (!originalText) {
            originalText = element.innerHTML;
            element.setAttribute('data-original-text', originalText);
        }
        
        let highlightedText = originalText;
        for (let term of searchTerms) {
            const regex = new RegExp(`(${term})`, 'gi');
            highlightedText = highlightedText.replace(regex, '<span class="highlight">$1</span>');
        }
        
        element.innerHTML = highlightedText;
    });
}

function removeHighlight(row) {
    const textElements = row.querySelectorAll('.staff-name, .staff-position, td:nth-child(5)');
    
    textElements.forEach(element => {
        const originalText = element.getAttribute('data-original-text');
        if (originalText) {
            element.innerHTML = originalText;
            element.removeAttribute('data-original-text');
        }
    });
}

// Photo preview
function previewPhoto(input) {
    let preview = document.getElementById('photoPreview');
    preview.innerHTML = '';
    
    if (input.files && input.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="photo-preview" alt="Preview">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Open create modal
function openCreateModal() {
    document.getElementById('staffForm').reset();
    document.getElementById('staff_id').value = '';
    document.getElementById('method').value = 'POST';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Add New Staff';
    document.getElementById('photoPreview').innerHTML = '';
    clearErrors();
    window.staffModal.show();
}

// Edit staff
function editStaff(id) {
    clearErrors();
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Staff';
    document.getElementById('staff_id').value = id;
    document.getElementById('method').value = 'PUT';
    
    fetch(`/admin/staff/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let staff = data.staff;
                document.getElementById('province_id').value = staff.province_id;
                // Trigger change event to load districts
                const event = new Event('change');
                document.getElementById('province_id').dispatchEvent(event);
                
                // Wait for districts to load then set the value
                setTimeout(() => {
                    document.getElementById('district_id').value = staff.district_id;
                }, 500);
                
                document.getElementById('first_name').value = staff.first_name;
                document.getElementById('last_name').value = staff.last_name;
                document.getElementById('position').value = staff.position;
                document.getElementById('salary').value = staff.salary;
                document.getElementById('phone').value = staff.phone;
                document.getElementById('email').value = staff.email;
                document.getElementById('hire_date').value = staff.hire_date;
                document.getElementById('status').value = staff.status;
                
                if (staff.photo) {
                    document.getElementById('photoPreview').innerHTML = `
                        <img src="/storage/${staff.photo}" class="photo-preview" alt="Current Photo">
                        <small class="text-muted d-block">Current photo</small>
                    `;
                } else {
                    document.getElementById('photoPreview').innerHTML = '';
                }
                
                window.staffModal.show();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load staff data',
                    timer: 3000
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load staff data',
                timer: 3000
            });
        });
}

// View staff
function viewStaff(id) {
    fetch(`/admin/staff/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let staff = data.staff;
                document.getElementById('viewDetails').innerHTML = `
                    <div class="text-center mb-4">
                        ${staff.photo ? 
                            `<img src="/storage/${staff.photo}" class="rounded-circle shadow" width="120" height="120" style="object-fit: cover;">` :
                            `<div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-4x text-secondary"></i>
                            </div>`
                        }
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Full Name</div>
                        <div class="detail-value"><strong>${escapeHtml(staff.first_name)} ${escapeHtml(staff.last_name)}</strong></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Position</div>
                        <div class="detail-value">${escapeHtml(staff.position)}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Location</div>
                        <div class="detail-value">${escapeHtml(staff.province?.name || 'N/A')}, ${escapeHtml(staff.district?.name || 'N/A')}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Contact</div>
                        <div class="detail-value">
                            ${staff.phone ? `<div><i class="fas fa-phone me-2"></i>${escapeHtml(staff.phone)}</div>` : ''}
                            ${staff.email ? `<div><i class="fas fa-envelope me-2"></i>${escapeHtml(staff.email)}</div>` : ''}
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Salary</div>
                        <div class="detail-value">$${parseFloat(staff.salary || 0).toFixed(2)}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Hire Date</div>
                        <div class="detail-value">${staff.hire_date || 'Not specified'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">
                            <span class="status-badge ${staff.status ? 'bg-success' : 'bg-secondary'}">
                                ${staff.status ? 'Active' : 'Inactive'}
                            </span>
                        </div>
                    </div>
                `;
                window.viewModal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load staff details',
                timer: 3000
            });
        });
}

// Save staff
function saveStaff() {
    let form = document.getElementById('staffForm');
    let formData = new FormData(form);
    let staffId = document.getElementById('staff_id').value;
    let method = document.getElementById('method').value;
    
    if (method === 'PUT') {
        formData.append('_method', 'PUT');
    }
    
    let url = staffId ? `/admin/staff/${staffId}` : '/admin/staff';
    
    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
            window.staffModal.hide();
            setTimeout(() => location.reload(), 1500);
        } else if (data.errors) {
            displayErrors(data.errors);
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please check the form for errors',
                timer: 3000
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Something went wrong!',
            timer: 3000
        });
    });
}

// Delete staff
function deleteStaff(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/staff/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire(
                        'Deleted!',
                        data.message,
                        'success'
                    );
                    setTimeout(() => location.reload(), 1500);
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete staff',
                    timer: 3000
                });
            });
        }
    });
}

// Display validation errors
function displayErrors(errors) {
    clearErrors();
    for (let field in errors) {
        let errorDiv = document.getElementById(`${field}_error`);
        let input = document.getElementById(field);
        if (errorDiv) {
            errorDiv.textContent = errors[field][0];
            errorDiv.style.display = 'block';
        }
        if (input) {
            input.classList.add('is-invalid');
        }
    }
}

// Clear validation errors
function clearErrors() {
    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
        el.style.display = 'none';
    });
    document.querySelectorAll('.form-control, .form-select').forEach(el => {
        el.classList.remove('is-invalid');
    });
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
@endsection