@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Reports Management</h1>
                <p class="page-subtitle">Manage your organization's reports and publications</p>
            </div>
            <button type="button" class="btn-add" id="addReportBtn">
                <i class="fas fa-plus-circle"></i>
                <span>Add Report</span>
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
                    <h3 id="totalReports">{{ $reports->count() }}</h3>
                    <p>Total Reports</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalViews">{{ $reports->sum('views') }}</h3>
                    <p>Total Views</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-download"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalDownloads">{{ $reports->sum('downloads') }}</h3>
                    <p>Total Downloads</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-info">
                    <h3 id="thisMonthReports">{{ $reports->filter(function($report) { return $report->published_at->month == now()->month && $report->published_at->year == now()->year; })->count() }}</h3>
                    <p>This Month</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="search-filter-card">
        <div class="row align-items-center g-3">
            <div class="col-md-6">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search by title...">
                </div>
            </div>
            <div class="col-md-6">
                <div class="search-stats" id="searchStats">
                    <i class="fas fa-database"></i> Total: {{ $reports->count() }} reports
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Reports</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="reportsTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="10%">Image</th>
                            <th width="30%">Title</th>
                            <th width="12%">Date</th>
                            <th width="10%">Author</th>
                            <th width="8%">Views</th>
                            <th width="8%">Downloads</th>
                            <th width="8%">Status</th>
                            <th width="9%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="reportsTableBody">
                        @foreach($reports as $index => $report)
                        <tr id="row-{{ $report->id }}" data-id="{{ $report->id }}" data-title="{{ strtolower($report->title) }}">
                            <td data-label="#">01</td>
                            <td data-label="Image">
                                @if($report->image)
                                    <div class="report-image-thumb">
                                        <img src="{{ asset('storage/'.$report->image) }}" alt="{{ $report->title }}">
                                    </div>
                                @else
                                    <div class="report-image-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td data-label="Title" class="report-title">{{ $report->title }}</td>
                            <td data-label="Date">{{ $report->published_at->format('M d, Y') }}</td>
                            <td data-label="Author">{{ $report->user->name ?? 'Admin' }}</td>
                            <td data-label="Views">{{ number_format($report->views) }}</td>
                            <td data-label="Downloads">{{ number_format($report->downloads) }}</td>
                            <td data-label="Status">
                                <span class="status-badge published">Published</span>
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <button class="action-btn view" onclick="viewReport({{ $report->id }})" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn edit" onclick="editReport({{ $report->id }})" title="Edit Report">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteReport({{ $report->id }})" title="Delete Report">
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
                    <h5>No reports found</h5>
                    <p>Click "Add Report" to create your first report</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Report Modal (Create/Edit) -->
<div class="modal fade" id="reportModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-plus-circle"></i> Add New Report
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reportForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="report_id" name="report_id">
                    <input type="hidden" name="_method" id="method" value="POST">
                    
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">Report Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="Enter report title">
                                <div class="invalid-feedback" id="title_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Publish Date <span class="text-danger">*</span></label>
                                <input type="date" name="published_at" id="published_at" class="form-control">
                                <div class="invalid-feedback" id="published_at_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Cover Image</label>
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
                                </div>
                                <div class="invalid-feedback" id="image_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">PDF Document <span class="text-danger">*</span></label>
                                <div class="file-upload-area">
                                    <input type="file" name="document" id="document" class="file-input" accept=".pdf">
                                    <label for="document" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose PDF</span>
                                    </label>
                                    <small class="form-hint">PDF up to 10MB</small>
                                </div>
                                <div id="currentDocument" class="current-document mt-2" style="display: none;">
                                    <i class="fas fa-file-pdf"></i>
                                    <span class="current-doc-name"></span>
                                </div>
                                <div class="invalid-feedback" id="document_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="description" class="form-control" rows="5" placeholder="Enter report description..."></textarea>
                                <div class="invalid-feedback" id="description_error"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-save" id="saveBtn">
                    <i class="fas fa-save"></i> Save Report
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
                    <i class="fas fa-file-alt"></i> Report Details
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

/* Report Image Thumb */
.report-image-thumb {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    overflow: hidden;
    background: #f8fafc;
}

.report-image-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.report-image-placeholder {
    width: 50px;
    height: 50px;
    background: #f1f5f9;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
}

.report-title {
    font-weight: 600;
    color: #0f172a;
}

/* Status Badge */
.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-badge.published {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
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
    line-height: 1.8;
    color: #334155;
}

.view-image {
    width: 100%;
    border-radius: 16px;
    max-height: 250px;
    object-fit: cover;
}

.view-doc-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #dc3545;
    color: white;
    padding: 8px 20px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.8rem;
    transition: all 0.3s ease;
}

.view-doc-link:hover {
    background: #c82333;
    transform: translateY(-2px);
    color: white;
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
// Global variables
let reportModal, viewModal;

document.addEventListener("DOMContentLoaded", function() {
    reportModal = new bootstrap.Modal(document.getElementById('reportModal'));
    viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#reportsTable thead th');
    const tableRows = document.querySelectorAll('#reportsTableBody tr');
    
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
    const reportsTable = document.getElementById('reportsTableBody');
    const noResults = document.getElementById('noResults');
    const searchStats = document.getElementById('searchStats');
    let totalRows = {{ $reports->count() }};
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('#reportsTableBody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const title = row.querySelector('.report-title')?.innerText.toLowerCase() || '';
            if (searchTerm === '' || title.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            reportsTable.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            reportsTable.style.display = '';
        }
        
        if (searchStats) {
            if (searchTerm) {
                searchStats.innerHTML = `<i class="fas fa-filter"></i> Showing ${visibleCount} of ${totalRows} reports`;
            } else {
                searchStats.innerHTML = `<i class="fas fa-database"></i> Total: ${totalRows} reports`;
            }
        }
    }
    
    if (searchInput) searchInput.addEventListener('keyup', filterTable);
    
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
    
    // PDF file name display
    document.getElementById('document')?.addEventListener('change', function(e) {
        const currentDoc = document.getElementById('currentDocument');
        if (e.target.files && e.target.files[0]) {
            currentDoc.style.display = 'block';
            currentDoc.querySelector('.current-doc-name').innerText = e.target.files[0].name;
        } else {
            currentDoc.style.display = 'none';
        }
    });
    
    // ADD Button
    document.getElementById('addReportBtn').addEventListener('click', function() {
        resetForm();
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Add New Report';
        document.getElementById('method').value = 'POST';
        document.getElementById('currentDocument').style.display = 'none';
        reportModal.show();
    });
    
    // SAVE Button
    document.getElementById('saveBtn').addEventListener('click', function() {
        let id = document.getElementById('report_id').value;
        let formData = new FormData(document.getElementById('reportForm'));
        
        if (id) {
            formData.append('_method', 'PUT');
        }
        
        clearErrors();
        
        const saveBtn = this;
        const originalText = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
        
        let url = id ? `/admin/reports/${id}` : '/admin/reports';
        
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            
            if (data.success) {
                reportModal.hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else if (data.errors) {
                displayErrors(data.errors);
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Please check the form for errors', timer: 2500 });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Something went wrong' });
            }
        })
        .catch(error => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            console.error('Error:', error);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Network error. Please try again.' });
        });
    });
});
// EDIT FUNCTION
function editReport(id) {
    clearErrors();
    
    Swal.fire({
        title: 'Loading...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`/admin/reports/${id}/edit`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        Swal.close();
        
        if (data.success) {
            const report = data.report;
            document.getElementById('report_id').value = report.id;
            document.getElementById('title').value = report.title;
            document.getElementById('description').value = report.description;
            // FIXED: Use 'report' instead of 'reportData'
            const publishDateInput = document.getElementById('published_at');
            if (report && report.published_at) {
                // Format date to YYYY-MM-DD for date input
                const formattedDate = report.published_at.split('T')[0];
                publishDateInput.value = formattedDate;
            }
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Report';
            document.getElementById('method').value = 'PUT';
            
            if (report.image) {
                document.getElementById('previewImg').src = `/storage/${report.image}`;
                document.getElementById('imagePreview').style.display = 'block';
            } else {
                document.getElementById('imagePreview').style.display = 'none';
            }
            
            if (report.document) {
                const currentDoc = document.getElementById('currentDocument');
                currentDoc.style.display = 'block';
                currentDoc.querySelector('.current-doc-name').innerHTML = 'Current PDF: ' + report.document.split('/').pop();
            }
            
            reportModal.show();
        } else {
            Swal.fire('Error!', 'Failed to load report data', 'error');
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        Swal.fire('Error!', 'Failed to load report data', 'error');
    });
}

// VIEW FUNCTION
function viewReport(id) {
    const viewContent = document.getElementById('viewContent');
    viewContent.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    viewModal.show();
    
    fetch(`/admin/reports/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const report = data.report;
            const imageHtml = report.image 
                ? `<img src="/storage/${report.image}" class="view-image" alt="${escapeHtml(report.title)}">`
                : `<div class="view-image-placeholder" style="height:200px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; border-radius:16px;"><i class="fas fa-image fa-3x text-muted"></i></div>`;
            
            viewContent.innerHTML = `
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="view-image-wrapper">
                            ${imageHtml}
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="view-section">
                            <span class="view-label">Title</span>
                            <div class="view-value"><strong>${escapeHtml(report.title)}</strong></div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Published Date</span>
                            <div class="view-value">${formatDate(report.published_at)}</div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Author</span>
                            <div class="view-value">${escapeHtml(report.user?.name || 'Admin')}</div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Statistics</span>
                            <div class="view-value">
                                <span class="badge bg-primary me-2"><i class="fas fa-eye"></i> ${report.views || 0} views</span>
                                <span class="badge bg-success"><i class="fas fa-download"></i> ${report.downloads || 0} downloads</span>
                            </div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Document</span>
                            <div class="view-value">
                                <a href="/admin/reports/${report.id}/download" target="_blank" class="view-doc-link">
                                    <i class="fas fa-file-pdf"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="view-section">
                            <span class="view-label">Description</span>
                            <div class="view-description">${escapeHtml(report.description)}</div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            viewContent.innerHTML = '<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Failed to load report details</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        viewContent.innerHTML = '<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Failed to load report details</div>';
    });
}

// DELETE FUNCTION
function deleteReport(id) {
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
            
            fetch(`/admin/reports/${id}`, {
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
                    document.getElementById(`row-${id}`).remove();
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to delete report' });
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Error:', error);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Network error. Please try again.' });
            });
        }
    });
}

// Helper Functions
function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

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

function resetForm() {
    document.getElementById('reportForm').reset();
    document.getElementById('report_id').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('currentDocument').style.display = 'none';
    clearErrors();
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

@endsection