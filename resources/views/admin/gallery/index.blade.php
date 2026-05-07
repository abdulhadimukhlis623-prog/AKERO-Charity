@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Gallery Management</h1>
                <p class="page-subtitle">Manage your gallery images and collections</p>
            </div>
            <button type="button" class="btn-add" id="addGalleryBtn">
                <i class="fas fa-plus-circle"></i>
                <span>Add Gallery</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalGalleries">{{ $galleries->count() }}</h3>
                    <p>Total Galleries</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3 id="activeGalleries">{{ $galleries->where('status', 1)->count() }}</h3>
                    <p>Active Galleries</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalImages">{{ $galleries->sum(function($g) { return count($g->images); }) }}</h3>
                    <p>Total Images</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3 id="thisMonthGalleries">{{ $galleries->filter(function($g) { return $g->created_at->month == now()->month; })->count() }}</h3>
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
                    <i class="fas fa-database"></i> Total: {{ $galleries->count() }} galleries
                </div>
            </div>
        </div>
    </div>

    <!-- Galleries Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Galleries</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="galleriesTable">
                    <thead>
                        <tr>
                            <th width="8%">Cover</th>
                            <th width="25%">Title</th>
                            <th width="15%">Category</th>
                            <th width="15%">Project</th>
                            <th width="8%">Images</th>
                            <th width="8%">Status</th>
                            <th width="10%">Created</th>
                            <th width="11%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="galleriesTableBody">
                        @foreach($galleries as $index => $gallery)
                        <tr id="row-{{ $gallery->id }}" data-id="{{ $gallery->id }}" data-title="{{ strtolower($gallery->title) }}">
                            <td data-label="Cover">
                                @if($gallery->cover_image)
                                    <div class="gallery-image-thumb">
                                        <img src="{{ asset($gallery->cover_image) }}" alt="{{ $gallery->title }}">
                                    </div>
                                @else
                                    <div class="gallery-image-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td data-label="Title" class="gallery-title">{{ $gallery->title }}</td>
                            <td data-label="Category">{{ $gallery->category->name ?? 'N/A' }}</td>
                            <td data-label="Project">{{ $gallery->project->title ?? 'N/A' }}</td>
                            <td data-label="Images">
                                <span class="badge bg-info">{{ is_array($gallery->images) ? count($gallery->images) : 0 }}</span>
                            </td>
                            <td data-label="Status">
                                <span class="status-badge {{ $gallery->status ? 'published' : 'draft' }}">
                                    {{ $gallery->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td data-label="Created">{{ $gallery->created_at->format('M d, Y') }}</td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <button class="action-btn view" onclick="viewGallery({{ $gallery->id }})" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn edit" onclick="editGallery({{ $gallery->id }})" title="Edit Gallery">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteGallery({{ $gallery->id }})" title="Delete Gallery">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-images"></i>
                    <h5>No galleries found</h5>
                    <p>Click "Add Gallery" to create your first gallery</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Gallery Modal (Create/Edit) -->
<div class="modal fade" id="galleryModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-plus-circle"></i> Add New Gallery
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="galleryForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="gallery_id" name="gallery_id">
                    <input type="hidden" name="_method" id="method" value="POST">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="category_id_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Project <span class="text-danger">*</span></label>
                                <select name="project_id" id="project_id" class="form-control" required>
                                    <option value="">Select Project</option>
                                </select>
                                <div class="invalid-feedback" id="project_id_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="Enter gallery title">
                                <div class="invalid-feedback" id="title_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                <div class="invalid-feedback" id="status_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter gallery description..."></textarea>
                                <div class="invalid-feedback" id="description_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Upload Images <span class="text-danger">*</span></label>
                                <div class="file-upload-area">
                                    <input type="file" name="images[]" id="images" class="file-input" accept="image/*" multiple>
                                    <label for="images" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose Images</span>
                                    </label>
                                    <small class="form-hint">You can select multiple images. JPG, PNG up to 2MB each</small>
                                </div>
                                <div id="imagesPreview" class="images-preview-container mt-2"></div>
                                <div class="invalid-feedback" id="images_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-12" id="existingImagesContainer" style="display: none;">
                            <div class="form-group">
                                <label class="form-label">Existing Images</label>
                                <div id="existingImagesList" class="existing-images-grid"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-save" id="saveBtn">
                    <i class="fas fa-save"></i> Save Gallery
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Gallery Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal">
            <div class="modal-header bg-info">
                <h5 class="modal-title">
                    <i class="fas fa-images"></i> Gallery Details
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
/* Same styling as your report management */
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

.gallery-image-thumb {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    overflow: hidden;
    background: #f8fafc;
}

.gallery-image-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-image-placeholder {
    width: 60px;
    height: 60px;
    background: #f1f5f9;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
}

.gallery-title {
    font-weight: 600;
    color: #0f172a;
}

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

.status-badge.draft {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.badge.bg-info {
    background: linear-gradient(135deg, #0dcaf0, #0aa2c0);
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
}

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

.images-preview-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

.preview-image-item {
    position: relative;
    width: 80px;
    height: 80px;
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
}

.preview-image-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.existing-images-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 10px;
}

.existing-image-item {
    position: relative;
    width: 100px;
    height: 100px;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
    cursor: pointer;
}

.existing-image-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.existing-image-item .remove-image-btn {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(220, 53, 69, 0.9);
    color: white;
    border: none;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 10px;
}

.existing-image-item .remove-image-btn:hover {
    background: #dc3545;
    transform: scale(1.1);
}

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

.view-image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.view-image-item {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.view-image-item img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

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
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let galleryModal, viewModal;

document.addEventListener("DOMContentLoaded", function() {
    galleryModal = new bootstrap.Modal(document.getElementById('galleryModal'));
    viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    
    // Add data-label attributes
    const tableHeaders = document.querySelectorAll('#galleriesTable thead th');
    const tableRows = document.querySelectorAll('#galleriesTableBody tr');
    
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
    const galleriesTable = document.getElementById('galleriesTableBody');
    const noResults = document.getElementById('noResults');
    const searchStats = document.getElementById('searchStats');
    let totalRows = {{ $galleries->count() }};
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('#galleriesTableBody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const title = row.querySelector('.gallery-title')?.innerText.toLowerCase() || '';
            if (searchTerm === '' || title.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            galleriesTable.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            galleriesTable.style.display = '';
        }
        
        if (searchStats) {
            if (searchTerm) {
                searchStats.innerHTML = `<i class="fas fa-filter"></i> Showing ${visibleCount} of ${totalRows} galleries`;
            } else {
                searchStats.innerHTML = `<i class="fas fa-database"></i> Total: ${totalRows} galleries`;
            }
        }
    }
    
    if (searchInput) searchInput.addEventListener('keyup', filterTable);
    
    // Category change - load projects
    document.getElementById('category_id').addEventListener('change', function() {
        const categoryId = this.value;
        const projectSelect = document.getElementById('project_id');
        
        projectSelect.innerHTML = '<option>Loading...</option>';
        
        if (!categoryId) {
            projectSelect.innerHTML = '<option value="">Select Project</option>';
            return;
        }
        
        fetch(`/admin/get-projects/${categoryId}`)
            .then(response => response.json())
            .then(data => {
                projectSelect.innerHTML = '<option value="">Select Project</option>';
                if (data.length === 0) {
                    projectSelect.innerHTML = '<option value="">No Projects Found</option>';
                }
                data.forEach(project => {
                    const option = document.createElement('option');
                    option.value = project.id;
                    option.text = project.title;
                    projectSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error loading projects:', error);
                projectSelect.innerHTML = '<option value="">Error loading projects</option>';
            });
    });
    
    // Image preview for multiple images
    document.getElementById('images').addEventListener('change', function(e) {
        const previewContainer = document.getElementById('imagesPreview');
        previewContainer.innerHTML = '';
        
        if (e.target.files) {
            Array.from(e.target.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const div = document.createElement('div');
                    div.className = 'preview-image-item';
                    div.innerHTML = `<img src="${ev.target.result}" alt="Preview ${index}">`;
                    previewContainer.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
    });
    
    // ADD Button
    document.getElementById('addGalleryBtn').addEventListener('click', function() {
        resetForm();
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Add New Gallery';
        document.getElementById('method').value = 'POST';
        document.getElementById('existingImagesContainer').style.display = 'none';
        galleryModal.show();
    });
    
    // SAVE Button
    document.getElementById('saveBtn').addEventListener('click', function() {
        let id = document.getElementById('gallery_id').value;
        let formData = new FormData(document.getElementById('galleryForm'));
        
        if (id) {
            formData.append('_method', 'PUT');
        }
        
        clearErrors();
        
        const saveBtn = this;
        const originalText = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
        
        let url = id ? `/admin/gallery-update/${id}` : '/admin/gallery-store';
        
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
                galleryModal.hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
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
function editGallery(id) {
    clearErrors();
    
    Swal.fire({
        title: 'Loading...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`/admin/gallery-data/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        Swal.close();
        
        if (data.success) {
            const gallery = data.gallery;
            document.getElementById('gallery_id').value = gallery.id;
            document.getElementById('title').value = gallery.title;
            document.getElementById('description').value = gallery.description;
            document.getElementById('status').value = gallery.status;
            document.getElementById('category_id').value = gallery.category_id;
            
            // Load projects for this category
            fetch(`/admin/get-projects/${gallery.category_id}`)
                .then(res => res.json())
                .then(projects => {
                    const projectSelect = document.getElementById('project_id');
                    projectSelect.innerHTML = '<option value="">Select Project</option>';
                    projects.forEach(project => {
                        const option = document.createElement('option');
                        option.value = project.id;
                        option.text = project.title;
                        if (project.id == gallery.project_id) {
                            option.selected = true;
                        }
                        projectSelect.appendChild(option);
                    });
                });
            
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Gallery';
            document.getElementById('method').value = 'PUT';
            
            // Show existing images
            if (gallery.images && gallery.images.length > 0) {
                const existingContainer = document.getElementById('existingImagesContainer');
                const existingList = document.getElementById('existingImagesList');
                existingList.innerHTML = '';
                
                gallery.images.forEach((img, index) => {
                    const div = document.createElement('div');
                    div.className = 'existing-image-item';
                    div.innerHTML = `
                        <img src="/${img}" alt="Gallery Image">
                        <button type="button" class="remove-image-btn" onclick="removeImage(${gallery.id}, ${index})" title="Remove image">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    existingList.appendChild(div);
                });
                existingContainer.style.display = 'block';
            } else {
                document.getElementById('existingImagesContainer').style.display = 'none';
            }
            
            galleryModal.show();
        } else {
            Swal.fire('Error!', 'Failed to load gallery data', 'error');
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        Swal.fire('Error!', 'Failed to load gallery data', 'error');
    });
}

// REMOVE IMAGE FUNCTION
function removeImage(galleryId, imageIndex) {
    Swal.fire({
        title: 'Remove Image?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, remove it!'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Removing...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch(`/admin/gallery-remove-image/${galleryId}/${imageIndex}`, {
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
                    // Refresh the edit modal content
                    editGallery(galleryId);
                    Swal.fire({
                        icon: 'success',
                        title: 'Removed!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire('Error!', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Error:', error);
                Swal.fire('Error!', 'Network error. Please try again.', 'error');
            });
        }
    });
}

// VIEW FUNCTION
function viewGallery(id) {
    const viewContent = document.getElementById('viewContent');
    viewContent.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    viewModal.show();
    
    fetch(`/admin/gallery/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.gallery) {
            const gallery = data.gallery;
            const imagesHtml = gallery.images && gallery.images.length > 0 
                ? `<div class="view-image-grid">
                    ${gallery.images.map(img => `
                        <div class="view-image-item">
                            <img src="/${img}" alt="Gallery Image">
                        </div>
                    `).join('')}
                   </div>`
                : '<p class="text-muted">No images in this gallery.</p>';
            
            viewContent.innerHTML = `
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="view-section">
                            <span class="view-label">Cover Image</span>
                            <div class="view-value">
                                <img src="/${gallery.cover_image || 'uploads/default.jpg'}" class="view-image" alt="${escapeHtml(gallery.title)}" style="width:100%; border-radius:12px;">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="view-section">
                            <span class="view-label">Title</span>
                            <div class="view-value"><strong>${escapeHtml(gallery.title)}</strong></div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Category</span>
                            <div class="view-value">${escapeHtml(gallery.category?.name || 'N/A')}</div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Project</span>
                            <div class="view-value">${escapeHtml(gallery.project?.title || 'N/A')}</div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Status</span>
                            <div class="view-value">
                                <span class="badge bg-${gallery.status ? 'success' : 'danger'}">${gallery.status ? 'Active' : 'Inactive'}</span>
                            </div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Created At</span>
                            <div class="view-value">${new Date(gallery.created_at).toLocaleDateString()}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="view-section">
                            <span class="view-label">Description</span>
                            <div class="view-description">${escapeHtml(gallery.description) || 'No description provided.'}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="view-section">
                            <span class="view-label">Gallery Images (${gallery.images?.length || 0})</span>
                            ${imagesHtml}
                        </div>
                    </div>
                </div>
            `;
        } else {
            viewContent.innerHTML = '<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Failed to load gallery details</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        viewContent.innerHTML = '<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Failed to load gallery details</div>';
    });
}

// DELETE FUNCTION
function deleteGallery(id) {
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
            
            fetch(`/admin/gallery-delete/${id}`, {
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
                    
                    // Update stats
                    updateStats();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to delete gallery' });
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

// UPDATE STATS after delete
function updateStats() {
    const remainingRows = document.querySelectorAll('#galleriesTableBody tr:not([style*="display: none"])').length;
    const totalGalleriesElem = document.getElementById('totalGalleries');
    const activeGalleriesElem = document.getElementById('activeGalleries');
    
    if (totalGalleriesElem) {
        totalGalleriesElem.textContent = remainingRows;
    }
    
    // Count active galleries
    const activeCount = Array.from(document.querySelectorAll('#galleriesTableBody tr')).filter(row => {
        const statusCell = row.querySelector('.status-badge');
        return statusCell && statusCell.classList.contains('published');
    }).length;
    
    if (activeGalleriesElem) {
        activeGalleriesElem.textContent = activeCount;
    }
    
    // Update search stats
    const searchStats = document.getElementById('searchStats');
    if (searchStats) {
        searchStats.innerHTML = `<i class="fas fa-database"></i> Total: ${remainingRows} galleries`;
    }
}

// Helper Functions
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
    document.getElementById('galleryForm').reset();
    document.getElementById('gallery_id').value = '';
    document.getElementById('imagesPreview').innerHTML = '';
    document.getElementById('existingImagesList').innerHTML = '';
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