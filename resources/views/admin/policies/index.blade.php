@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Our Policies</h1>
                <p class="page-subtitle">Manage your organization's policies and guidelines</p>
            </div>
            <button type="button" class="btn-add" id="addBtn">
                <i class="fas fa-plus-circle"></i>
                <span>Add Policy</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $policies->total() }}</h3>
                    <p>Total Policies</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-globe"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $policies->where('status', 'Public')->count() }}</h3>
                    <p>Public Policies</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $policies->where('status', 'Protected')->count() }}</h3>
                    <p>Protected Policies</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $policies->pluck('type')->unique()->count() }}</h3>
                    <p>Categories</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="search-filter-card">
        <div class="row align-items-center g-3">
            <div class="col-md-4">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search by title, type...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="statusFilter" class="filter-select">
                    <option value="all">All Status</option>
                    <option value="Public">Public</option>
                    <option value="Protected">Protected</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" id="typeFilter" class="filter-input" placeholder="Filter by type...">
            </div>
            <div class="col-md-2">
                <div class="search-stats" id="searchStats">
                    <i class="fas fa-database"></i> Total: {{ $policies->total() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Policies Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Policies</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="policiesTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Title</th>
                            <th width="20%">Type</th>
                            <th width="15%">Status</th>
                            <th width="15%">Document</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="policiesTableBody">
                        @foreach($policies as $policy)
                        <tr data-title="{{ strtolower($policy->title) }}" data-type="{{ strtolower($policy->type) }}" data-status="{{ $policy->status }}">
                            <td data-label="#">01</td>
                            <td data-label="Title" class="policy-title">{{ $policy->title }}</td>
                            <td data-label="Type">
                                <span class="type-badge">{{ $policy->type }}</span>
                            </td>
                            <td data-label="Status">
                                <span class="status-badge {{ $policy->status == 'Public' ? 'status-public' : 'status-protected' }}">
                                    <i class="fas {{ $policy->status == 'Public' ? 'fa-globe' : 'fa-lock' }}"></i>
                                    {{ $policy->status }}
                                </span>
                            </td>
                            <td data-label="Document">
                                @if($policy->document)
                                    <a href="{{ asset($policy->document) }}" target="_blank" class="doc-link">
                                        <i class="fas fa-file-pdf"></i> Download
                                    </a>
                                @else
                                    <span class="text-muted">No document</span>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <button class="action-btn view" onclick="viewPolicy({{ $policy->id }})" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn edit" data-id="{{ $policy->id }}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" data-id="{{ $policy->id }}" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-file-alt"></i>
                    <h5>No policies found</h5>
                    <p>Try adjusting your search or click "Add Policy" to create one</p>
                </div>
            </div>
        </div>
        @if($policies->hasPages())
        <div class="data-card-footer">
            {{ $policies->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Policy Modal (Create/Edit) -->
<div class="modal fade" id="policyModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-file-alt"></i> Add New Policy
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="policyForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="policy_id">
                    <input type="hidden" name="_method" id="method" value="POST">
                    
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="Enter policy title">
                                <div class="invalid-feedback" id="title_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Type <span class="text-danger">*</span></label>
                                <input type="text" name="type" id="type" class="form-control" placeholder="e.g., Privacy Policy, Terms of Service">
                                <div class="invalid-feedback" id="type_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control">
                                    <option value="Public">Public</option>
                                    <option value="Protected">Protected</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Document (PDF) <span class="text-danger">*</span></label>
                                <div class="file-upload-area">
                                    <input type="file" name="document" id="document" class="file-input" accept=".pdf,.doc,.docx">
                                    <label for="document" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose file</span>
                                    </label>
                                    <small class="form-hint">PDF, DOC, DOCX up to 5MB</small>
                                </div>
                                <div class="invalid-feedback" id="document_error"></div>
                                <div id="currentDocument" class="current-document mt-2" style="display: none;">
                                    <i class="fas fa-file-pdf"></i>
                                    <span class="current-doc-name"></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="description" class="form-control" rows="5" placeholder="Enter policy description..."></textarea>
                                <div class="invalid-feedback" id="description_error"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-save" id="saveBtn">
                    <i class="fas fa-save"></i> Save Policy
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Show/View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal">
            <div class="modal-header bg-info">
                <h5 class="modal-title">
                    <i class="fas fa-file-alt"></i> Policy Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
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

.filter-select, .filter-input {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    background: white;
    transition: all 0.3s ease;
}

.filter-select:focus, .filter-input:focus {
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

.data-card-footer {
    padding: 15px 20px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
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

.policy-title {
    font-weight: 600;
    color: #0f172a;
}

.type-badge {
    display: inline-block;
    padding: 4px 12px;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-public {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-protected {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.doc-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f1f5f9;
    color: #0d6efd;
    padding: 5px 12px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.7rem;
    transition: all 0.3s ease;
}

.doc-link:hover {
    background: #0d6efd;
    color: white;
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

.modal-header.bg-info {
    background: linear-gradient(135deg, #0dcaf0, #0aa2c0);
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

.current-document {
    background: #f8fafc;
    padding: 8px 12px;
    border-radius: 10px;
    font-size: 0.8rem;
}

.current-document i {
    color: #dc3545;
    margin-right: 8px;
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

/* View Content Styles */
.view-section {
    margin-bottom: 20px;
}

.view-label {
    font-size: 0.7rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
    display: block;
}

.view-value {
    font-size: 0.9rem;
    font-weight: 500;
    color: #0f172a;
}

.view-description {
    background: #f8fafc;
    border-radius: 16px;
    padding: 20px;
    font-size: 0.9rem;
    line-height: 1.7;
    color: #334155;
}

/* Pagination */
.data-card-footer .pagination {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
    justify-content: center;
}

.data-card-footer .page-link {
    color: #0d6efd;
    border-radius: 50px;
    padding: 8px 16px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.data-card-footer .page-item.active .page-link {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-color: #0d6efd;
    color: white;
}

.data-card-footer .page-link:hover {
    background: #eef2ff;
    transform: translateY(-1px);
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
// Add data-label attributes for responsive table
document.addEventListener('DOMContentLoaded', function() {
    const tableHeaders = document.querySelectorAll('#policiesTable thead th');
    const tableRows = document.querySelectorAll('#policiesTable tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText.trim();
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const typeFilter = document.getElementById('typeFilter');
    const table = document.getElementById('policiesTableBody');
    const noResults = document.getElementById('noResults');
    const searchStats = document.getElementById('searchStats');
    let totalRows = {{ $policies->total() }};
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        const typeValue = typeFilter.value.toLowerCase();
        const rows = document.querySelectorAll('#policiesTableBody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const title = row.querySelector('.policy-title')?.innerText.toLowerCase() || '';
            const rowType = row.getAttribute('data-type') || '';
            const rowStatus = row.getAttribute('data-status') || '';
            
            let show = true;
            if (searchTerm && !title.includes(searchTerm)) show = false;
            if (show && statusValue !== 'all' && rowStatus !== statusValue) show = false;
            if (show && typeValue && !rowType.includes(typeValue)) show = false;
            
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            table.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            table.style.display = '';
        }
        
        if (searchStats) {
            if (searchTerm || statusValue !== 'all' || typeValue) {
                searchStats.innerHTML = `<i class="fas fa-filter"></i> Showing ${visibleCount} of ${totalRows} policies`;
            } else {
                searchStats.innerHTML = `<i class="fas fa-database"></i> Total: ${totalRows} policies`;
            }
        }
    }
    
    if (searchInput) searchInput.addEventListener('keyup', filterTable);
    if (statusFilter) statusFilter.addEventListener('change', filterTable);
    if (typeFilter) typeFilter.addEventListener('keyup', filterTable);
});

// Modal initialization
let policyModal, viewModal;
let isEdit = false;

document.addEventListener('DOMContentLoaded', function() {
    policyModal = new bootstrap.Modal(document.getElementById('policyModal'));
    viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
});

// View Policy Function (without page reload)
// View Policy Function (without page reload)
function viewPolicy(id) {
    const viewContent = document.getElementById('viewContent');
    viewContent.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    viewModal.show();
    
    fetch(`/admin/policies/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const statusClass = data.status === 'Public' ? 'status-public' : 'status-protected';
            const statusIcon = data.status === 'Public' ? 'fa-globe' : 'fa-lock';
            
            viewContent.innerHTML = `
                <div class="view-section">
                    <span class="view-label">Title</span>
                    <div class="view-value"><strong>${escapeHtml(data.title)}</strong></div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <span class="view-label">Type</span>
                        <div class="view-value"><span class="type-badge">${escapeHtml(data.type)}</span></div>
                    </div>
                    <div class="col-md-6">
                        <span class="view-label">Status</span>
                        <div class="view-value">
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i> ${escapeHtml(data.status)}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="view-section">
                    <span class="view-label">Document</span>
                    <div class="view-value">
                        ${data.document ? `<a href="/${data.document}" target="_blank" class="doc-link"><i class="fas fa-file-pdf"></i> Download Document</a>` : '<span class="text-muted">No document available</span>'}
                    </div>
                </div>
                <div class="view-section">
                    <span class="view-label">Description</span>
                    <div class="view-description">${escapeHtml(data.description) || 'No description provided.'}</div>
                </div>
            `;
        } else {
            viewContent.innerHTML = '<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Failed to load policy details</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        viewContent.innerHTML = '<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Failed to load policy details</div>';
    });
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ADD Button
document.getElementById('addBtn').onclick = function() {
    isEdit = false;
    document.getElementById('policyForm').reset();
    document.getElementById('policy_id').value = '';
    document.getElementById('method').value = 'POST';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-file-alt"></i> Add New Policy';
    document.getElementById('currentDocument').style.display = 'none';
    clearErrors();
    policyModal.show();
};

// EDIT Button
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        let id = this.getAttribute('data-id');
        isEdit = true;
        clearErrors();
        
        fetch(`/admin/policies/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('policy_id').value = data.id;
                document.getElementById('method').value = 'PUT';
                document.getElementById('title').value = data.title;
                document.getElementById('type').value = data.type;
                document.getElementById('status').value = data.status;
                document.getElementById('description').value = data.description;
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Policy';
                
                if (data.document) {
                    document.getElementById('currentDocument').style.display = 'flex';
                    document.getElementById('currentDocument').innerHTML = `<i class="fas fa-file-pdf"></i> <span>Current document: ${data.document.split('/').pop()}</span>`;
                } else {
                    document.getElementById('currentDocument').style.display = 'none';
                }
                
                policyModal.show();
            })
            .catch(error => {
                Swal.fire('Error!', 'Failed to load policy data', 'error');
            });
    });
});

// SAVE Button
document.getElementById('saveBtn').onclick = function() {
    let id = document.getElementById('policy_id').value;
    let url = isEdit ? `/admin/policies/${id}` : '/admin/policies';
    let formData = new FormData(document.getElementById('policyForm'));
    
    if (isEdit) {
        formData.append('_method', 'PUT');
    }
    
    clearErrors();
    const saveBtn = this;
    const originalText = saveBtn.innerHTML;
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
    
    fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalText;
        
        if (data.success) {
            policyModal.hide();
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 1500,
                showConfirmButton: false
            }).then(() => location.reload());
        } else if (data.errors) {
            displayErrors(data.errors);
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please check the form for errors',
                timer: 2500,
                showConfirmButton: false
            });
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Something went wrong' });
        }
    })
    .catch(error => {
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalText;
        Swal.fire({ icon: 'error', title: 'Error', text: 'Network error. Please try again.' });
    });
};

// DELETE Button
document.querySelectorAll('.deleteBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        let id = this.getAttribute('data-id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/policies/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: 'Deleted!', text: data.message, timer: 1500, showConfirmButton: false })
                            .then(() => location.reload());
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Delete failed' });
                    }
                })
                .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Network error' }));
            }
        });
    });
});

function displayErrors(errors) {
    for (let field in errors) {
        let errorDiv = document.getElementById(`${field}_error`);
        let input = document.getElementById(field);
        if (errorDiv) {
            errorDiv.textContent = errors[field][0];
            errorDiv.style.display = 'block';
        }
        if (input) input.classList.add('is-invalid');
    }
}

function clearErrors() {
    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
        el.style.display = 'none';
    });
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