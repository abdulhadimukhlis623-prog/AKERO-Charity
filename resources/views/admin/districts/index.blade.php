@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Districts Management</h1>
                <p class="page-subtitle">Manage your organization's districts and administrative areas</p>
            </div>
            <button type="button" class="btn-add" id="addBtn">
                <i class="fas fa-plus-circle"></i>
                <span>Add District</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $districts->count() }}</h3>
                    <p>Total Districts</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $districts->where('status', 1)->count() }}</h3>
                    <p>Active Districts</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-secondary">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $districts->where('status', 0)->count() }}</h3>
                    <p>Inactive Districts</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $provinces->count() }}</h3>
                    <p>Provinces</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="search-filter-card">
        <div class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search by district name...">
                </div>
            </div>
            <div class="col-md-4">
                <select id="provinceFilter" class="filter-select">
                    <option value="all">All Provinces</option>
                    @foreach($provinces as $province)
                        <option value="{{ $province->id }}">{{ $province->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <div class="search-stats" id="searchStats">
                    <i class="fas fa-database"></i> Total: {{ $districts->count() }} districts
                </div>
            </div>
        </div>
    </div>

    <!-- Districts Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Districts</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="districtsTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="10%">Image</th>
                            <th width="20%">Province</th>
                            <th width="30%">District Name</th>
                            <th width="10%">Status</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="districtTable">
                        @foreach($districts as $district)
                        <tr id="row-{{ $district->id }}" data-name="{{ strtolower($district->name) }}" data-province="{{ $district->province_id }}">
                            <td data-label="#">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                            <td data-label="Image">
                                @if($district->image)
                                    <div class="district-image-thumb">
                                        <img src="{{ asset('storage/'.$district->image) }}" alt="{{ $district->name }}">
                                    </div>
                                @else
                                    <div class="district-image-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td data-label="Province" class="district-province">{{ $district->province->name ?? '-' }}</td>
                            <td data-label="District Name" class="district-name">{{ $district->name }}</td>
                            <td data-label="Status">
                                <div class="status-toggle">
                                    <label class="toggle-switch">
                                        <input type="checkbox" class="toggle-status" data-id="{{ $district->id }}" onchange="changeStatus({{ $district->id }})" {{ $district->status ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <span class="status-text {{ $district->status ? 'active' : 'inactive' }}">
                                        {{ $district->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <button class="action-btn edit" onclick="editDistrict({{ $district->id }})" title="Edit District">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteDistrict({{ $district->id }})" title="Delete District">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-map-marked-alt"></i>
                    <h5>No districts found</h5>
                    <p>Try adjusting your search or click "Add District" to create one</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- District Modal (Create/Edit) -->
<div class="modal fade" id="districtModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-plus-circle"></i> Add New District
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="districtForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="district_id" name="district_id">
                    
                    <div class="form-group">
                        <label class="form-label">Province <span class="text-danger">*</span></label>
                        <select id="province_id" class="form-control">
                            <option value="">Select Province</option>
                            @foreach($provinces as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="province_id_error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">District Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" class="form-control" placeholder="Enter district name">
                        <div class="invalid-feedback" id="name_error"></div>
                        <small class="form-hint">Minimum 3 characters required</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">District Image</label>
                        <div class="file-upload-area">
                            <input type="file" name="image" id="image" class="file-input" accept="image/*">
                            <label for="image" class="file-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Choose image</span>
                            </label>
                            <small class="form-hint">JPG, PNG up to 2MB</small>
                        </div>
                        <div id="imagePreview" class="image-preview-container mt-2" style="display: none;">
                            <img id="previewImg" src="" alt="Preview">
                            <small class="text-muted d-block mt-1">Selected image</small>
                        </div>
                        <div class="invalid-feedback" id="image_error"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-save" id="saveBtn">
                    <i class="fas fa-save"></i> Save District
                </button>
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
.stat-icon.bg-secondary { background: linear-gradient(135deg, #6c757d, #5a6268); }
.stat-icon.bg-info { background: linear-gradient(135deg, #0dcaf0, #0aa2c0); }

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

/* District Image */
.district-image-thumb {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    overflow: hidden;
    background: #f8fafc;
}

.district-image-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.district-image-placeholder {
    width: 50px;
    height: 50px;
    background: #f1f5f9;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
}

.district-name {
    font-weight: 600;
    color: #0f172a;
}

.district-province {
    color: #475569;
}

/* Status Toggle */
.status-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
}

.toggle-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 24px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: 0.3s;
    border-radius: 34px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

.toggle-switch input:checked + .toggle-slider {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
}

.toggle-switch input:checked + .toggle-slider:before {
    transform: translateX(26px);
}

.status-text {
    font-size: 0.7rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 50px;
}

.status-text.active {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-text.inactive {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* Action Buttons */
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
    border: none;
    cursor: pointer;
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

/* No Results */
.no-results {
    text-align: center;
    padding: 50px 20px;
    display: none;
}

.no-results i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.no-results h5 {
    color: #475569;
    margin-bottom: 8px;
}

.no-results p {
    color: #94a3b8;
}

/* Modal */
.custom-modal {
    border: none;
    border-radius: 28px;
    overflow: hidden;
}

.modal-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
    border: none;
    padding: 20px 25px;
}

.modal-header .modal-title {
    font-weight: 700;
    font-size: 1.2rem;
    color: white;
}

.modal-header .modal-title i {
    margin-right: 8px;
    color: #ffc107;
}

.modal-header .btn-close {
    filter: invert(1);
    opacity: 0.8;
}

.modal-body {
    padding: 25px;
}

.modal-footer {
    padding: 15px 25px 25px;
    border: none;
    gap: 12px;
}

/* Form Elements */
.form-group {
    margin-bottom: 20px;
}

.form-label {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 8px;
    color: #0f172a;
    display: block;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.form-control.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    font-size: 0.7rem;
    color: #dc3545;
    margin-top: 5px;
    display: block;
}

.form-hint {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 5px;
    display: block;
}

/* File Upload */
.file-upload-area {
    position: relative;
}

.file-input {
    position: absolute;
    opacity: 0;
    width: 0.1px;
    height: 0.1px;
}

.file-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 10px 20px;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.85rem;
    color: #475569;
    width: 100%;
    justify-content: center;
}

.file-label:hover {
    background: #eef2ff;
    border-color: #0d6efd;
}

.file-label i {
    color: #0d6efd;
}

.image-preview-container {
    margin-top: 10px;
}

.image-preview-container img {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    object-fit: cover;
    border: 2px solid #e2e8f0;
}

/* Buttons */
.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #e2e8f0;
}

.btn-save {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

/* Responsive */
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
        padding: 8px 18px;
        font-size: 0.85rem;
        width: 100%;
        justify-content: center;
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
    
    .status-toggle {
        justify-content: flex-end;
    }
    
    .district-image-thumb, .district-image-placeholder {
        width: 40px;
        height: 40px;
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
    
    .modal-body {
        padding: 20px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Global variables
let districtModal;

// EDIT DISTRICT FUNCTION - Moved outside DOMContentLoaded to be globally accessible
function editDistrict(id) {
    clearErrors();
    
    Swal.fire({
        title: 'Loading...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`/districts/${id}/edit`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        Swal.close();
        
        document.getElementById('district_id').value = data.id;
        document.getElementById('province_id').value = data.province_id;
        document.getElementById('name').value = data.name;
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit District';
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('image').value = '';
        
        districtModal.show();
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        Swal.fire('Error!', 'Failed to load district data', 'error');
    });
}

// DELETE DISTRICT FUNCTION
function deleteDistrict(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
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
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch(`/districts/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    document.getElementById('row-' + id).remove();
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    // Update stats
                    const totalRows = document.querySelectorAll('#districtTable tr').length;
                    const searchStats = document.getElementById('searchStats');
                    if (searchStats) {
                        searchStats.innerHTML = `<i class="fas fa-database"></i> Total: ${totalRows} districts`;
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to delete district'
                    });
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Network error. Please try again.'
                });
            });
        }
    });
}

// STATUS CHANGE FUNCTION
function changeStatus(id) {
    Swal.fire({
        title: 'Updating status...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`/districts/status/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        Swal.close();
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Status Updated',
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
            
            // Update status text in the row
            const row = document.getElementById(`row-${id}`);
            const statusText = row.querySelector('.status-text');
            const checkbox = row.querySelector('.toggle-status');
            
            if (checkbox.checked) {
                statusText.classList.remove('inactive');
                statusText.classList.add('active');
                statusText.textContent = 'Active';
            } else {
                statusText.classList.remove('active');
                statusText.classList.add('inactive');
                statusText.textContent = 'Inactive';
            }
        } else {
            const checkbox = document.querySelector(`.toggle-status[data-id="${id}"]`);
            if (checkbox) checkbox.checked = !checkbox.checked;
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'Failed to update status'
            });
        }
    })
    .catch(error => {
        Swal.close();
        const checkbox = document.querySelector(`.toggle-status[data-id="${id}"]`);
        if (checkbox) checkbox.checked = !checkbox.checked;
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Network error. Please try again.'
        });
    });
}

function showFieldError(field, message) {
    const input = document.getElementById(field);
    const errorDiv = document.getElementById(`${field}_error`);
    if (input) input.classList.add('is-invalid');
    if (errorDiv) {
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
    }
}

function displayErrors(errors) {
    for (let field in errors) {
        const errorDiv = document.getElementById(`${field}_error`);
        const input = document.getElementById(field);
        if (errorDiv) {
            errorDiv.textContent = errors[field][0];
            errorDiv.style.display = 'block';
        }
        if (input) input.classList.add('is-invalid');
    }
}

function clearErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
        el.style.display = 'none';
    });
}

document.addEventListener("DOMContentLoaded", function () {
    // Initialize modal
    districtModal = new bootstrap.Modal(document.getElementById('districtModal'));
    
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#districtsTable thead th');
    const tableRows = document.querySelectorAll('#districtsTable tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText.trim();
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    // Search and filter functionality
    const searchInput = document.getElementById('searchInput');
    const provinceFilter = document.getElementById('provinceFilter');
    const districtTable = document.getElementById('districtTable');
    const noResults = document.getElementById('noResults');
    const searchStats = document.getElementById('searchStats');
    let totalRows = {{ $districts->count() }};
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const provinceId = provinceFilter.value;
        const rows = document.querySelectorAll('#districtTable tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const name = row.querySelector('.district-name')?.innerText.toLowerCase() || '';
            const rowProvince = row.getAttribute('data-province') || '';
            let show = true;
            
            if (searchTerm && !name.includes(searchTerm)) show = false;
            if (show && provinceId !== 'all' && rowProvince !== provinceId) show = false;
            
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            districtTable.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            districtTable.style.display = '';
        }
        
        if (searchStats) {
            if (searchTerm || provinceId !== 'all') {
                searchStats.innerHTML = `<i class="fas fa-filter"></i> Showing ${visibleCount} of ${totalRows} districts`;
            } else {
                searchStats.innerHTML = `<i class="fas fa-database"></i> Total: ${totalRows} districts`;
            }
        }
    }
    
    if (searchInput) searchInput.addEventListener('keyup', filterTable);
    if (provinceFilter) provinceFilter.addEventListener('change', filterTable);
    
    // Image preview
    document.getElementById('image')?.addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                previewImg.src = ev.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(e.target.files[0]);
        } else {
            preview.style.display = 'none';
        }
    });
    
    // OPEN ADD MODAL
    document.getElementById('addBtn').addEventListener('click', function () {
        document.getElementById('districtForm').reset();
        document.getElementById('district_id').value = '';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Add New District';
        document.getElementById('imagePreview').style.display = 'none';
        clearErrors();
        districtModal.show();
    });
    
    // SAVE BUTTON
    document.getElementById('saveBtn').addEventListener('click', function () {
        let id = document.getElementById('district_id').value;
        let province_id = document.getElementById('province_id').value;
        let name = document.getElementById('name').value.trim();
        let image = document.getElementById('image').files[0];
        
        clearErrors();
        
        // Validation
        if (!province_id) {
            showFieldError('province_id', 'Please select a province');
            return;
        }
        if (name === '') {
            showFieldError('name', 'District name is required');
            return;
        }
        if (name.length < 3) {
            showFieldError('name', 'District name must be at least 3 characters');
            return;
        }
        
        // Duplicate check within the same province
        let duplicate = false;
        document.querySelectorAll('#districtTable tr').forEach(row => {
            const existingName = row.querySelector('.district-name')?.innerText.toLowerCase() || '';
            const existingProvince = row.getAttribute('data-province') || '';
            const rowId = row.getAttribute('id').replace('row-', '');
            if (existingName === name.toLowerCase() && existingProvince === province_id && rowId !== id) {
                duplicate = true;
            }
        });
        
        if (duplicate) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'This district already exists in the selected province!'
            });
            return;
        }
        
        let formData = new FormData();
        formData.append('province_id', province_id);
        formData.append('name', name);
        if (image) formData.append('image', image);
        if (id) formData.append('_method', 'PUT');
        formData.append('_token', '{{ csrf_token() }}');
        
        let url = id ? `/districts/${id}` : '/districts';
        
        const saveBtn = this;
        const originalText = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
        
        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            
            if (data.success) {
                districtModal.hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else if (data.errors) {
                displayErrors(data.errors);
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please check the form fields'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Something went wrong'
                });
            }
        })
        .catch(error => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Network error. Please try again.'
            });
        });
    });
});
</script>

@endsection