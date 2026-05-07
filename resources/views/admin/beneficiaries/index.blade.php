@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Beneficiary Management</h1>
                <p class="page-subtitle">Manage your organization's beneficiaries</p>
            </div>
            <button type="button" class="btn-add" onclick="openCreateModal()">
                <i class="fas fa-user-plus"></i>
                <span>Add New Beneficiary</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $beneficiaries->count() }}</h3>
                    <p>Total Beneficiaries</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $beneficiaries->where('status', 1)->count() }}</h3>
                    <p>Active Beneficiaries</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $beneficiaries->where('status', 0)->count() }}</h3>
                    <p>Inactive Beneficiaries</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-venus-mars"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $beneficiaries->where('gender', 'male')->count() }} M / {{ $beneficiaries->where('gender', 'female')->count() }} F</h3>
                    <p>Male / Female</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-card">
        <div class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           id="searchInput" 
                           class="search-input" 
                           placeholder="Search by name, father name, tazkira, phone..."
                           autocomplete="off">
                </div>
            </div>
            <div class="col-md-3">
                <select id="statusFilter" class="filter-select">
                    <option value="all">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="search-stats" id="searchStats">
                    <i class="fas fa-users me-1"></i> Total: {{ $beneficiaries->count() }} beneficiaries
                </div>
            </div>
        </div>
    </div>

    <!-- Beneficiary Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Beneficiaries</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="beneficiaryTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="8%">Photo</th>
                            <th width="15%">Full Name</th>
                            <th width="12%">Father Name</th>
                            <th width="10%">Tazkira #</th>
                            <th width="12%">Location</th>
                            <th width="10%">Phone</th>
                            <th width="10%">Registered By</th>
                            <th width="8%">Status</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="beneficiaryTableBody">
                        @foreach($beneficiaries as $index => $item)
                        <tr id="beneficiary-row-{{ $item->id }}" data-status="{{ $item->status }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($item->photo)
                                    <div class="avatar-image">
                                        <img src="{{ asset('storage/'.$item->photo) }}" alt="{{ $item->full_name }}">
                                    </div>
                                @else
                                    <div class="avatar-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="beneficiary-name">
                                <strong>{{ $item->full_name }}</strong>
                                <br>
                                <small class="text-muted">{{ $item->date_of_birth ? \Carbon\Carbon::parse($item->date_of_birth)->age . ' yrs' : 'N/A' }}</small>
                            </td>
                            <td class="beneficiary-father">{{ $item->father_name }}</td>
                            <td class="beneficiary-tazkira">{{ $item->tazkira_number }}</td>
                            <td>
                                {{ $item->province->name ?? 'N/A' }}
                                @if($item->district)
                                <br><small>{{ $item->district->name }}</small>
                                @endif
                            </td>
                            <td class="beneficiary-phone">{{ $item->phone_number ?? '-' }}</td>
                            <td>{{ $item->registeredBy->first_name ?? '-' }} {{ $item->registeredBy->last_name ?? '' }}</td>
                            <td>
                                <span class="status-badge {{ $item->status ? 'active' : 'inactive' }}">
                                    {{ $item->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn view" onclick="viewBeneficiary({{ $item->id }})" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn edit" onclick="editBeneficiary({{ $item->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteBeneficiary({{ $item->id }})" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-user-slash"></i>
                    <h5>No beneficiaries found</h5>
                    <p>Try adjusting your search or filter criteria</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="beneficiaryModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus me-2"></i>Add New Beneficiary
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="beneficiaryForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="beneficiary_id" id="beneficiary_id">
                    <input type="hidden" name="_method" id="method" value="POST">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" id="full_name" class="form-control" required>
                                <div class="invalid-feedback" id="full_name_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Father Name <span class="text-danger">*</span></label>
                                <input type="text" name="father_name" id="father_name" class="form-control" required>
                                <div class="invalid-feedback" id="father_name_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" required>
                                <div class="invalid-feedback" id="date_of_birth_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <select name="gender" id="gender" class="form-control" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                                <div class="invalid-feedback" id="gender_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tazkira Number <span class="text-danger">*</span></label>
                                <input type="text" name="tazkira_number" id="tazkira_number" class="form-control" required>
                                <div class="invalid-feedback" id="tazkira_number_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone_number" id="phone_number" class="form-control">
                                <div class="invalid-feedback" id="phone_number_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Province <span class="text-danger">*</span></label>
                                <select name="province_id" id="province_id" class="form-control" required>
                                    <option value="">Select Province</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province->id }}">{{ $province->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="province_id_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">District <span class="text-danger">*</span></label>
                                <select name="district_id" id="district_id" class="form-control" required>
                                    <option value="">Select District</option>
                                </select>
                                <div class="invalid-feedback" id="district_id_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Village</label>
                                <select name="village_id" id="village_id" class="form-control">
                                    <option value="">Select Village</option>
                                </select>
                                <div class="invalid-feedback" id="village_id_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Registered By <span class="text-danger">*</span></label>
                                <select name="registered_by" id="registered_by" class="form-control" required>
                                    <option value="">Select Staff</option>
                                    @foreach($staff as $staffMember)
                                        <option value="{{ $staffMember->id }}">
                                            {{ $staffMember->first_name }} {{ $staffMember->last_name }} - {{ $staffMember->position }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="registered_by_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Photo</label>
                                <div class="file-upload-area">
                                    <input type="file" name="photo" id="photo" class="file-input" accept="image/*" onchange="previewPhoto(this)">
                                    <label for="photo" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose photo</span>
                                    </label>
                                    <small class="form-hint">JPG, PNG, GIF up to 2MB</small>
                                </div>
                                <div id="photoPreview" class="photo-preview-container mt-2"></div>
                                <div class="invalid-feedback" id="photo_error"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-save" onclick="saveBeneficiary()">
                    <i class="fas fa-save me-2"></i>Save Beneficiary
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user me-2"></i>Beneficiary Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewDetails"></div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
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

.btn-add {
    background: linear-gradient(135deg, #28a745, #1e7e34);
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
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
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
.stat-icon.bg-success { background: linear-gradient(135deg, #28a745, #1e7e34); }
.stat-icon.bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800); }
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
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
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
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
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
    color: #28a745;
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
    font-size: 0.8rem;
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

/* Avatar */
.avatar-image {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    overflow: hidden;
    background: #f8fafc;
}

.avatar-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 1.2rem;
}

/* Status Badge */
.status-badge {
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-block;
}

.status-badge.active {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-badge.inactive {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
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

.action-btn.view {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.action-btn.view:hover {
    background: #0d6efd;
    color: white;
}

.action-btn.edit {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.action-btn.edit:hover {
    background: #ffc107;
    color: white;
}

.action-btn.delete {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.action-btn.delete:hover {
    background: #dc3545;
    color: white;
}

/* No Results */
.no-results {
    text-align: center;
    padding: 50px;
    color: #94a3b8;
}

.no-results i {
    font-size: 4rem;
    margin-bottom: 15px;
    opacity: 0.5;
}

.no-results h5 {
    color: #64748b;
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
    background: linear-gradient(135deg, #1e7e34, #28a745);
    color: white;
    border: none;
    padding: 20px 25px;
}

.modal-header .modal-title {
    font-weight: 700;
    font-size: 1.3rem;
    color: white;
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

/* Form Groups */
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
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
}

.form-control.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    display: block;
    font-size: 0.7rem;
    color: #dc3545;
    margin-top: 5px;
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
}

.file-label:hover {
    background: #eef2ff;
    border-color: #28a745;
}

.file-label i {
    color: #28a745;
}

.form-hint {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 5px;
    display: block;
}

.photo-preview-container {
    margin-top: 10px;
}

.photo-preview {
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
    font-weight: 500;
    color: #64748b;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #e2e8f0;
}

.btn-save {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
}

/* Highlight for search */
.highlight {
    background-color: #fff3cd;
    padding: 0 2px;
    border-radius: 3px;
    font-weight: 600;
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
        font-size: 0.75rem;
        margin-right: 15px;
        min-width: 100px;
    }
    
    .action-buttons {
        justify-content: flex-end;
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
// Initialize modals
let beneficiaryModal, viewModal;

document.addEventListener('DOMContentLoaded', function() {
    beneficiaryModal = new bootstrap.Modal(document.getElementById('beneficiaryModal'));
    viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#beneficiaryTable thead th');
    const tableRows = document.querySelectorAll('#beneficiaryTable tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText;
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    // Province change event
    document.getElementById('province_id').addEventListener('change', function() {
        let provinceId = this.value;
        let districtSelect = document.getElementById('district_id');
        let villageSelect = document.getElementById('village_id');
        
        if (provinceId) {
            districtSelect.innerHTML = '<option value="">Loading...</option>';
            
            fetch(`/admin/beneficiaries/get-districts/${provinceId}`)
                .then(response => response.json())
                .then(data => {
                    districtSelect.innerHTML = '<option value="">Select District</option>';
                    data.forEach(district => {
                        districtSelect.innerHTML += `<option value="${district.id}">${district.name}</option>`;
                    });
                    districtSelect.disabled = false;
                    villageSelect.innerHTML = '<option value="">Select Village</option>';
                    villageSelect.disabled = true;
                })
                .catch(error => {
                    console.error('Error:', error);
                    districtSelect.innerHTML = '<option value="">Error loading districts</option>';
                });
        } else {
            districtSelect.innerHTML = '<option value="">Select District</option>';
            districtSelect.disabled = true;
            villageSelect.innerHTML = '<option value="">Select Village</option>';
            villageSelect.disabled = true;
        }
    });
    
    // District change event
    document.getElementById('district_id').addEventListener('change', function() {
        let districtId = this.value;
        let villageSelect = document.getElementById('village_id');
        
        if (districtId) {
            villageSelect.innerHTML = '<option value="">Loading...</option>';
            
            fetch(`/admin/beneficiaries/get-villages/${districtId}`)
                .then(response => response.json())
                .then(data => {
                    villageSelect.innerHTML = '<option value="">Select Village</option>';
                    data.forEach(village => {
                        villageSelect.innerHTML += `<option value="${village.id}">${village.name}</option>`;
                    });
                    villageSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    villageSelect.innerHTML = '<option value="">Error loading villages</option>';
                });
        } else {
            villageSelect.innerHTML = '<option value="">Select Village</option>';
            villageSelect.disabled = true;
        }
    });
    
    // Initialize search and filter
    initializeSearchAndFilter();
});

function initializeSearchAndFilter() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    
    if (searchInput) searchInput.addEventListener('keyup', () => filterTable());
    if (statusFilter) statusFilter.addEventListener('change', () => filterTable());
}

function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const tableRows = document.querySelectorAll('#beneficiaryTableBody tr');
    let visibleCount = 0;
    
    tableRows.forEach(row => {
        let showRow = true;
        const rowText = row.innerText.toLowerCase();
        const rowStatus = row.getAttribute('data-status');
        
        if (searchTerm && !rowText.includes(searchTerm)) showRow = false;
        if (showRow && statusFilter !== 'all' && rowStatus !== statusFilter) showRow = false;
        
        if (showRow) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    const totalRows = tableRows.length;
    const statsDiv = document.getElementById('searchStats');
    const noResultsDiv = document.getElementById('noResults');
    const table = document.getElementById('beneficiaryTable');
    
    if (visibleCount === 0) {
        if (noResultsDiv) noResultsDiv.style.display = 'block';
        if (table) table.style.display = 'none';
    } else {
        if (noResultsDiv) noResultsDiv.style.display = 'none';
        if (table) table.style.display = '';
    }
    
    if (statsDiv) {
        if (searchTerm || statusFilter !== 'all') {
            statsDiv.innerHTML = `<i class="fas fa-filter me-1"></i> Showing ${visibleCount} of ${totalRows} beneficiaries`;
        } else {
            statsDiv.innerHTML = `<i class="fas fa-users me-1"></i> Total: ${totalRows} beneficiaries`;
        }
    }
}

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

function openCreateModal() {
    document.getElementById('beneficiaryForm').reset();
    document.getElementById('beneficiary_id').value = '';
    document.getElementById('method').value = 'POST';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Add New Beneficiary';
    document.getElementById('photoPreview').innerHTML = '';
    document.getElementById('district_id').innerHTML = '<option value="">Select District</option>';
    document.getElementById('village_id').innerHTML = '<option value="">Select Village</option>';
    clearErrors();
    beneficiaryModal.show();
}

function editBeneficiary(id) {
    clearErrors();
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Beneficiary';
    document.getElementById('beneficiary_id').value = id;
    document.getElementById('method').value = 'PUT';
    
    fetch(`/admin/beneficiaries/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let beneficiary = data.beneficiary;
                document.getElementById('full_name').value = beneficiary.full_name;
                document.getElementById('father_name').value = beneficiary.father_name;
                document.getElementById('date_of_birth').value = beneficiary.date_of_birth;
                document.getElementById('gender').value = beneficiary.gender;
                document.getElementById('tazkira_number').value = beneficiary.tazkira_number;
                document.getElementById('phone_number').value = beneficiary.phone_number;
                document.getElementById('province_id').value = beneficiary.province_id;
                document.getElementById('registered_by').value = beneficiary.registered_by;
                document.getElementById('status').value = beneficiary.status;
                
                const event = new Event('change');
                document.getElementById('province_id').dispatchEvent(event);
                
                setTimeout(() => {
                    document.getElementById('district_id').value = beneficiary.district_id;
                    document.getElementById('district_id').dispatchEvent(event);
                    
                    setTimeout(() => {
                        if (beneficiary.village_id) {
                            document.getElementById('village_id').value = beneficiary.village_id;
                        }
                    }, 300);
                }, 300);
                
                if (beneficiary.photo) {
                    document.getElementById('photoPreview').innerHTML = `<img src="/storage/${beneficiary.photo}" class="photo-preview" alt="Current Photo"><small class="text-muted d-block mt-1">Current photo</small>`;
                }
                beneficiaryModal.show();
            }
        })
        .catch(error => console.error('Error:', error));
}

function viewBeneficiary(id) {
    fetch(`/admin/beneficiaries/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let beneficiary = data.beneficiary;
                document.getElementById('viewDetails').innerHTML = `
                    <div class="text-center mb-4">
                        ${beneficiary.photo ? 
                            `<img src="/storage/${beneficiary.photo}" class="rounded-circle shadow" width="100" height="100" style="object-fit: cover;">` :
                            `<div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px;"><i class="fas fa-user fa-3x text-secondary"></i></div>`
                        }
                    </div>
                    <div class="row">
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Full Name</div><div class="detail-value"><strong>${escapeHtml(beneficiary.full_name)}</strong></div></div></div>
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Father Name</div><div class="detail-value">${escapeHtml(beneficiary.father_name)}</div></div></div>
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Date of Birth</div><div class="detail-value">${beneficiary.date_of_birth} (Age: ${calculateAge(beneficiary.date_of_birth)} years)</div></div></div>
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Gender</div><div class="detail-value">${escapeHtml(beneficiary.gender)}</div></div></div>
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Tazkira Number</div><div class="detail-value">${escapeHtml(beneficiary.tazkira_number)}</div></div></div>
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Phone Number</div><div class="detail-value">${escapeHtml(beneficiary.phone_number || '-')}</div></div></div>
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Location</div><div class="detail-value">${escapeHtml(beneficiary.province?.name || 'N/A')}<br>${escapeHtml(beneficiary.district?.name || 'N/A')}${beneficiary.village ? `<br>${escapeHtml(beneficiary.village.name)}` : ''}</div></div></div>
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Registered By</div><div class="detail-value">${escapeHtml(beneficiary.registered_by?.first_name || '-')} ${escapeHtml(beneficiary.registered_by?.last_name || '')}</div></div></div>
                        <div class="col-md-6"><div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><span class="status-badge ${beneficiary.status ? 'active' : 'inactive'}">${beneficiary.status ? 'Active' : 'Inactive'}</span></div></div></div>
                    </div>
                `;
                viewModal.show();
            }
        })
        .catch(error => console.error('Error:', error));
}

function calculateAge(dateOfBirth) {
    const today = new Date();
    const birthDate = new Date(dateOfBirth);
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
    return age;
}

function saveBeneficiary() {
    let formData = new FormData(document.getElementById('beneficiaryForm'));
    let beneficiaryId = document.getElementById('beneficiary_id').value;
    let method = document.getElementById('method').value;
    
    if (method === 'PUT') formData.append('_method', 'PUT');
    
    let url = beneficiaryId ? `/admin/beneficiaries/${beneficiaryId}` : '/admin/beneficiaries';
    
    fetch(url, {
        method: 'POST',
        body: formData,
        headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({ icon: 'success', title: 'Success!', text: data.message, timer: 2000, showConfirmButton: false });
            beneficiaryModal.hide();
            setTimeout(() => location.reload(), 1500);
        } else if (data.errors) {
            displayErrors(data.errors);
            Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Please check the form for errors', timer: 3000 });
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteBeneficiary(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/beneficiaries/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value, 'Content-Type': 'application/json' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Deleted!', data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                }
            })
            .catch(error => console.error('Error:', error));
        }
    });
}

function displayErrors(errors) {
    clearErrors();
    for (let field in errors) {
        let errorDiv = document.getElementById(`${field}_error`);
        let input = document.getElementById(field);
        if (errorDiv) { errorDiv.textContent = errors[field][0]; errorDiv.style.display = 'block'; }
        if (input) input.classList.add('is-invalid');
    }
}

function clearErrors() {
    document.querySelectorAll('.invalid-feedback').forEach(el => { el.textContent = ''; el.style.display = 'none'; });
    document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
@endsection