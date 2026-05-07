@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Donors Management</h1>
                <p class="page-subtitle">Manage your organization's donors and partners</p>
            </div>
            <button type="button" class="btn-add" id="addBtn">
                <i class="fas fa-user-plus"></i>
                <span>Add New Donor</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalDonors">{{ $donors->count() }}</h3>
                    <p>Total Donors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-info">
                    <h3 id="activeDonors">{{ $donors->where('status', 1)->count() }}</h3>
                    <p>Active Donors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="stat-info">
                    <h3 id="inactiveDonors">{{ $donors->where('status', 0)->count() }}</h3>
                    <p>Inactive Donors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $categories->count() }}</h3>
                    <p>Categories</p>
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
                           placeholder="Search by name, email, phone..."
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
                    <i class="fas fa-hand-holding-heart me-1"></i> Total: {{ $donors->count() }} donors
                </div>
            </div>
        </div>
    </div>

    <!-- Donors Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Donors</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="donorTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="10%">Photo</th>
                            <th width="25%">Name</th>
                            <th width="20%">Category</th>
                            <th width="15%">Phone</th>
                            <th width="10%">Status</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="donorTableBody">
                        @foreach($donors as $index => $d)
                        <tr id="row-{{ $d->id }}" data-status="{{ $d->status }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($d->photo)
                                    <div class="avatar-image">
                                        <img src="{{ asset('storage/'.$d->photo) }}" alt="{{ $d->name }}">
                                    </div>
                                @else
                                    <div class="avatar-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                             </td>
                            <td class="donor-name">
                                <strong>{{ $d->name }}</strong>
                                @if($d->email)
                                <br><small class="text-muted">{{ $d->email }}</small>
                                @endif
                             </td>
                            <td>{{ $d->category->name ?? '-' }}</td>
                            <td>{{ $d->phone ?? '-' }}</td>
                            <td>
                                <span class="status-badge {{ $d->status ? 'active' : 'inactive' }}">
                                    {{ $d->status ? 'Active' : 'Inactive' }}
                                </span>
                             </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn view" onclick="showDonorDetails({{ $d->id }})" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn edit" onclick="editDonor({{ $d->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteDonor({{ $d->id }})" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                             </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-hand-holding-heart"></i>
                    <h5>No donors found</h5>
                    <p>Try adjusting your search or filter criteria</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Donor Modal -->
<div class="modal fade" id="donorModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus me-2"></i>Add New Donor
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="donorForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="donor_id" name="donor_id">
                    <input type="hidden" name="_method" id="method" value="POST">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Donor Name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Enter donor name">
                                <div class="invalid-feedback" id="name_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select id="category_id" name="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="category_id_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="Email address">
                                <div class="invalid-feedback" id="email_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone number">
                                <div class="invalid-feedback" id="phone_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Photo</label>
                                <div class="file-upload-area">
                                    <input type="file" id="photo" name="photo" class="file-input" accept="image/*" onchange="previewPhoto(this)">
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
                <button type="button" class="btn-save" id="saveBtn">
                    <i class="fas fa-save me-2"></i>Save Donor
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Donor Modal -->
<div class="modal fade" id="viewDonorModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-hand-holding-heart me-2"></i>Donor Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="view-donor-content" id="viewDonorContent">
                    <!-- Dynamic content will be loaded here -->
                </div>
            </div>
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
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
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
    text-decoration: none;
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
    background: linear-gradient(135deg, #0f172a, #1e293b);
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
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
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
    border-color: #0d6efd;
}

.file-label i {
    color: #0d6efd;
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
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

/* View Donor Details Styling */
.view-donor-content {
    padding: 10px;
}

.view-donor-header {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #eef2f6;
}

.view-donor-avatar {
    width: 120px;
    height: 120px;
    border-radius: 60px;
    overflow: hidden;
    margin: 0 auto 15px;
    background: #f8fafc;
    border: 3px solid #0d6efd;
}

.view-donor-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.view-donor-name {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}

.view-donor-status {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
}

.info-section {
    margin-bottom: 25px;
}

.info-section-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #0d6efd;
    display: inline-block;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 15px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px;
    background: #f8fafc;
    border-radius: 12px;
}

.info-icon {
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    font-size: 1.1rem;
}

.info-details {
    flex: 1;
}

.info-label {
    font-size: 0.7rem;
    color: #64748b;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 0.9rem;
    font-weight: 600;
    color: #0f172a;
    word-break: break-word;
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
    
    .info-grid {
        grid-template-columns: 1fr;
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let donorModal;
let viewDonorModal;

$(document).ready(function() {
    donorModal = new bootstrap.Modal(document.getElementById('donorModal'));
    viewDonorModal = new bootstrap.Modal(document.getElementById('viewDonorModal'));
    
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#donorTable thead th');
    const tableRows = document.querySelectorAll('#donorTable tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText;
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    initializeSearchAndFilter();

    $('#addBtn').click(function() {
        openCreateModal();
    });

    $('#saveBtn').click(function() {
        saveDonor();
    });
});

// Show Donor Details (No page reload)
function showDonorDetails(id) {
    $.ajax({
        url: `/donors/${id}`,
        type: 'GET',
        success: function(donor) {
            let statusHtml = donor.status ? 
                '<span class="status-badge active"><i class="fas fa-check-circle"></i> Active</span>' : 
                '<span class="status-badge inactive"><i class="fas fa-ban"></i> Inactive</span>';
            
            let photoHtml = donor.photo ? 
                `<img src="/storage/${donor.photo}" alt="${donor.name}">` : 
                '<i class="fas fa-user fa-3x" style="color: #cbd5e1;"></i>';
            
            let content = `
                <div class="view-donor-header">
                    <div class="view-donor-avatar">
                        ${photoHtml}
                    </div>
                    <h2 class="view-donor-name">${donor.name}</h2>
                    <div class="view-donor-status">
                        ${statusHtml}
                    </div>
                </div>
                
                <div class="info-section">
                    <h6 class="info-section-title">
                        <i class="fas fa-info-circle me-2"></i>Basic Information
                    </h6>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Category</div>
                                <div class="info-value">${donor.category ? donor.category.name : '-'}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Email Address</div>
                                <div class="info-value">${donor.email || '-'}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Phone Number</div>
                                <div class="info-value">${donor.phone || '-'}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Created Date</div>
                                <div class="info-value">${donor.created_at ? new Date(donor.created_at).toLocaleDateString() : 'N/A'}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Last Updated</div>
                                <div class="info-value">${donor.updated_at ? new Date(donor.updated_at).toLocaleDateString() : 'N/A'}</div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            $('#viewDonorContent').html(content);
            viewDonorModal.show();
        },
        error: function(xhr) {
            showError('Failed to load donor details');
        }
    });
}

function openCreateModal() {
    $('#donorForm')[0].reset();
    $('#donor_id').val('');
    $('#method').val('POST');
    $('#modalTitle').html('<i class="fas fa-user-plus me-2"></i>Add New Donor');
    $('#photoPreview').html('');
    clearErrors();
    donorModal.show();
}

function editDonor(id) {
    clearErrors();
    $('#modalTitle').html('<i class="fas fa-edit me-2"></i>Edit Donor');
    $('#donor_id').val(id);
    $('#method').val('PUT');
    
    Swal.fire({
        title: 'Loading...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: `/donors/${id}/edit`,
        type: 'GET',
        success: function(data) {
            Swal.close();
            $('#name').val(data.name || '');
            $('#email').val(data.email || '');
            $('#phone').val(data.phone || '');
            $('#category_id').val(data.category_id || '');
            
            if (data.photo) {
                $('#photoPreview').html(`<img src="/storage/${data.photo}" class="photo-preview" alt="Current Photo"><small class="text-muted d-block mt-1">Current photo</small>`);
            } else {
                $('#photoPreview').html('');
            }
            
            donorModal.show();
        },
        error: function(xhr) {
            Swal.close();
            showError("Failed to load donor data. Please try again.");
        }
    });
}

function saveDonor() {
    let id = $('#donor_id').val();
    let name = $('#name').val().trim();
    let email = $('#email').val().trim();
    
    if (name === '') {
        showError("Donor name is required");
        $('#name').addClass('is-invalid');
        $('#name_error').text("Donor name is required");
        return;
    }
    
    if (email !== '' && !isValidEmail(email)) {
        showError("Please enter a valid email address");
        $('#email').addClass('is-invalid');
        $('#email_error').text("Please enter a valid email address");
        return;
    }
    
    let formData = new FormData();
    formData.append('category_id', $('#category_id').val());
    formData.append('name', name);
    formData.append('email', email);
    formData.append('phone', $('#phone').val());
    
    let photo = $('#photo')[0].files[0];
    if (photo) formData.append('photo', photo);
    
    if (id) formData.append('_method', 'PUT');
    formData.append('_token', '{{ csrf_token() }}');
    
    let url = id ? `/donors/${id}` : '/donors';
    
    Swal.fire({
        title: 'Saving...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            Swal.close();
            if (response.success) {
                donorModal.hide();
                showSuccess(response.message);
                setTimeout(() => location.reload(), 800);
            } else {
                showError(response.message || "Something went wrong");
            }
        },
        error: function(xhr) {
            Swal.close();
            if (xhr.status === 422 && xhr.responseJSON.errors) {
                displayErrors(xhr.responseJSON.errors);
                showError("Please check the form for errors");
            } else {
                showError("Server Error. Please try again.");
            }
        }
    });
}

function initializeSearchAndFilter() {
    $('#searchInput').on('keyup', filterTable);
    $('#statusFilter').on('change', filterTable);
}

function filterTable() {
    const searchTerm = $('#searchInput').val().toLowerCase();
    const statusFilter = $('#statusFilter').val();
    const tableRows = $('#donorTable tbody tr');
    let visibleCount = 0;
    
    tableRows.each(function() {
        let showRow = true;
        const rowText = $(this).text().toLowerCase();
        const rowStatus = $(this).data('status');
        
        if (searchTerm && !rowText.includes(searchTerm)) showRow = false;
        if (showRow && statusFilter !== 'all' && rowStatus != statusFilter) showRow = false;
        
        if (showRow) {
            $(this).show();
            visibleCount++;
        } else {
            $(this).hide();
        }
    });
    
    const totalRows = tableRows.length;
    const statsDiv = $('#searchStats');
    const noResultsDiv = $('#noResults');
    const table = $('#donorTable');
    
    if (visibleCount === 0) {
        noResultsDiv.show();
        table.hide();
    } else {
        noResultsDiv.hide();
        table.show();
    }
    
    if (searchTerm || statusFilter !== 'all') {
        statsDiv.html(`<i class="fas fa-filter me-1"></i> Showing ${visibleCount} of ${totalRows} donors`);
    } else {
        statsDiv.html(`<i class="fas fa-hand-holding-heart me-1"></i> Total: ${totalRows} donors`);
    }
    
    updateStats(visibleCount);
}

function updateStats(visibleCount) {
    const totalDonors = $('#donorTable tbody tr').length;
    const activeDonors = $('#donorTable tbody tr[data-status="1"]:visible').length;
    const inactiveDonors = $('#donorTable tbody tr[data-status="0"]:visible').length;
    
    $('#totalDonors').text(totalDonors);
    $('#activeDonors').text(activeDonors);
    $('#inactiveDonors').text(inactiveDonors);
}

function previewPhoto(input) {
    let preview = $('#photoPreview');
    preview.html('');
    
    if (input.files && input.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            preview.html(`<img src="${e.target.result}" class="photo-preview" alt="Preview">`);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function deleteDonor(id) {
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
            
            $.ajax({
                url: `/donors/${id}`,
                type: 'DELETE',
                data: {
                    '_token': '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        showSuccess(response.message);
                        $('#row-' + id).remove();
                        filterTable(); // Re-filter to update counts
                    } else {
                        showError(response.message || "Failed to delete donor");
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    showError("Server Error. Please try again.");
                }
            });
        }
    });
}

function changeStatus(id) {
    Swal.fire({
        title: 'Updating status...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: `/donors/status/${id}`,
        type: 'POST',
        data: {
            '_token': '{{ csrf_token() }}'
        },
        success: function(response) {
            Swal.close();
            if (response.success) {
                showSuccess(response.message);
                setTimeout(() => location.reload(), 800);
            } else {
                showError(response.message || "Something went wrong");
            }
        },
        error: function(xhr) {
            Swal.close();
            showError("Server Error. Please try again.");
        }
    });
}

function displayErrors(errors) {
    clearErrors();
    for (let field in errors) {
        let errorDiv = $(`#${field}_error`);
        let input = $(`#${field}`);
        if (errorDiv.length) {
            errorDiv.text(errors[field][0]);
            errorDiv.show();
        }
        if (input.length) input.addClass('is-invalid');
    }
}

function clearErrors() {
    $('.invalid-feedback').each(function() {
        $(this).text('');
        $(this).hide();
    });
    $('.form-control').removeClass('is-invalid');
}

function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: message,
        timer: 1500,
        showConfirmButton: false
    });
}

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: message,
        confirmButtonColor: '#0d6efd'
    });
}
</script>

@endsection