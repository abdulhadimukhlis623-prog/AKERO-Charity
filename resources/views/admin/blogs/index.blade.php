@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Blog Management</h1>
                <p class="page-subtitle">Manage your organization's blog posts</p>
            </div>
            <button type="button" class="btn-add" id="addBtn">
                <i class="fas fa-plus-circle"></i>
                <span>Add Blog</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-blog"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $blogs->count() }}</h3>
                    <p>Total Blogs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $blogs->where('published_at', '>=', now()->subMonth())->count() }}</h3>
                    <p>Last 30 Days</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $blogs->sum('views') }}</h3>
                    <p>Total Views</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $blogs->pluck('user_id')->unique()->count() }}</h3>
                    <p>Authors</p>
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
                    <i class="fas fa-database"></i> Total: {{ $blogs->count() }} blogs
                </div>
            </div>
        </div>
    </div>

    <!-- Blogs Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Blog Posts</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="blogsTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="10%">Image</th>
                            <th width="35%">Title</th>
                            <th width="15%">Published Date</th>
                            <th width="10%">Views</th>
                            <th width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="blogTable">
                        @foreach($blogs as $index => $blog)
                        <tr id="row-{{ $blog->id }}" data-title="{{ strtolower($blog->title) }}">
                            <td data-label="#">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td data-label="Image">
                                @if($blog->image)
                                    <div class="blog-image-thumb">
                                        <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}">
                                    </div>
                                @else
                                    <div class="blog-image-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td data-label="Title" class="blog-title">{{ Str::limit($blog->title, 50) }}</td>
                            <td data-label="Published Date">
                                <div class="date-info">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') }}
                                </div>
                            </td>
                            <td data-label="Views">
                                <div class="views-info">
                                    <i class="fas fa-eye"></i>
                                    {{ number_format($blog->views ?? 0) }}
                                </div>
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <button class="action-btn view" onclick="viewBlog({{ $blog->id }})" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn edit" onclick="editBlog({{ $blog->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteBlog({{ $blog->id }})" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-blog"></i>
                    <h5>No blogs found</h5>
                    <p>Try adjusting your search or click "Add Blog" to create one</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Blog Modal (Create/Edit) -->
<div class="modal fade" id="blogModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-blog"></i> Add New Blog
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="blogForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="blog_id" name="blog_id">
                    <input type="hidden" name="_method" id="method" value="POST">
                    
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="Enter blog title">
                                <div class="invalid-feedback" id="title_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Published Date <span class="text-danger">*</span></label>
                                <input type="date" name="published_at" id="published_at" class="form-control">
                                <div class="invalid-feedback" id="published_at_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Featured Image</label>
                                <div class="file-upload-area">
                                    <input type="file" name="image" id="image" class="file-input" accept="image/jpeg,image/jpg,image/png">
                                    <label for="image" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                    <small class="form-hint">JPG, PNG up to 2MB</small>
                                </div>
                                <div id="imagePreview" class="image-preview-container mt-2"></div>
                                <div class="invalid-feedback" id="image_error"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Content <span class="text-danger">*</span></label>
                                <textarea name="content" id="content" class="form-control" rows="8" placeholder="Write blog content..."></textarea>
                                <div class="invalid-feedback" id="content_error"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-save" id="saveBtn">
                    <i class="fas fa-save"></i> Save Blog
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
                    <i class="fas fa-blog"></i> Blog Details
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

/* Blog Image Thumb */
.blog-image-thumb {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    overflow: hidden;
    background: #f8fafc;
}

.blog-image-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.blog-image-placeholder {
    width: 50px;
    height: 50px;
    background: #f1f5f9;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
}

.blog-title {
    font-weight: 600;
    color: #0f172a;
}

.date-info, .views-info {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    color: #64748b;
}

.date-info i, .views-info i {
    color: #0d6efd;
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

.view-content-text {
    background: #f8fafc;
    border-radius: 16px;
    padding: 20px;
    font-size: 0.9rem;
    line-height: 1.8;
    color: #334155;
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
    
    .blog-image-thumb, .blog-image-placeholder {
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// Global variables
let blogModal, viewModal;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize modals
    blogModal = new bootstrap.Modal(document.getElementById('blogModal'));
    viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#blogsTable thead th');
    const tableRows = document.querySelectorAll('#blogsTable tbody tr');
    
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
    const blogTable = document.getElementById('blogTable');
    const noResults = document.getElementById('noResults');
    const searchStats = document.getElementById('searchStats');
    let totalRows = {{ $blogs->count() }};
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('#blogTable tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const title = row.querySelector('.blog-title')?.innerText.toLowerCase() || '';
            if (searchTerm === '' || title.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            blogTable.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            blogTable.style.display = '';
        }
        
        if (searchStats) {
            if (searchTerm) {
                searchStats.innerHTML = `<i class="fas fa-filter"></i> Showing ${visibleCount} of ${totalRows} blogs`;
            } else {
                searchStats.innerHTML = `<i class="fas fa-database"></i> Total: ${totalRows} blogs`;
            }
        }
    }
    
    if (searchInput) searchInput.addEventListener('keyup', filterTable);
    
    // Image preview
    document.getElementById('image')?.addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                preview.innerHTML = `<img src="${ev.target.result}" alt="Preview">`;
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });
    
    // ADD Button
    document.getElementById('addBtn').onclick = function() {
        document.getElementById('blogForm').reset();
        document.getElementById('blog_id').value = '';
        document.getElementById('method').value = 'POST';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-blog"></i> Add New Blog';
        document.getElementById('imagePreview').innerHTML = '';
        clearErrors();
        blogModal.show();
    };
    
    // SAVE Button
    document.getElementById('saveBtn').onclick = function() {
        let id = document.getElementById('blog_id').value;
        let title = document.getElementById('title').value.trim();
        let content = document.getElementById('content').value.trim();
        let date = document.getElementById('published_at').value;
        let image = document.getElementById('image').files[0];
        
        clearErrors();
        
        if (title === '') {
            showFieldError('title', 'Title is required');
            return;
        }
        if (content === '' || content.length < 10) {
            showFieldError('content', 'Content must be at least 10 characters');
            return;
        }
        if (date === '') {
            showFieldError('published_at', 'Published date is required');
            return;
        }
        
        let formData = new FormData();
        formData.append('title', title);
        formData.append('content', content);
        formData.append('published_at', date);
        if (image) formData.append('image', image);
        if (id) formData.append('_method', 'PUT');
        formData.append('_token', '{{ csrf_token() }}');
        
        let url = id ? `/admin/blogs/${id}` : '/admin/blogs';
        
        const saveBtn = this;
        const originalText = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
        
        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            
            if (data.success) {
                blogModal.hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                if (data.errors) {
                    displayErrors(data.errors);
                    Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Please check the form for errors', timer: 2500 });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Something went wrong' });
                }
            }
        })
        .catch(error => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            console.error('Error:', error);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Network error. Please try again.' });
        });
    };
});

// EDIT FUNCTION
function editBlog(id) {
    console.log('Edit function called for ID:', id);
    
    clearErrors();
    
    Swal.fire({
        title: 'Loading...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`/admin/blogs/${id}/edit`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        Swal.close();
        
        if (data && data.id) {
            // Set the form values
            document.getElementById('blog_id').value = data.id;
            document.getElementById('title').value = data.title || '';
            document.getElementById('content').value = data.content || '';
            
            if (data.published_at) {
                let date = data.published_at.split('T')[0];
                document.getElementById('published_at').value = date;
            }
            
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Blog';
            
            // Show current image if exists
            if (data.image) {
                document.getElementById('imagePreview').innerHTML = `<img src="/storage/${data.image}" alt="Current Image" style="width:80px;height:80px;border-radius:12px;object-fit:cover;">`;
            } else {
                document.getElementById('imagePreview').innerHTML = '';
            }
            
            // Show the modal
            blogModal.show();
        } else {
            Swal.fire('Error!', 'Failed to load blog data', 'error');
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        Swal.fire('Error!', 'Failed to load blog data. Please try again.', 'error');
    });
}

// View Blog Function
function viewBlog(id) {
    const viewContent = document.getElementById('viewContent');
    viewContent.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    viewModal.show();
    
    fetch(`/admin/blogs/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const imageHtml = data.image 
                ? `<img src="/storage/${data.image}" class="view-image" alt="${escapeHtml(data.title)}" style="width:100%; border-radius:16px;">`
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
                            <div class="view-value"><strong>${escapeHtml(data.title)}</strong></div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Published Date</span>
                            <div class="view-value">${escapeHtml(data.published_at)}</div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Author</span>
                            <div class="view-value">${escapeHtml(data.author) || 'Admin'}</div>
                        </div>
                        <div class="view-section">
                            <span class="view-label">Views</span>
                            <div class="view-value">${data.views || 0} views</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="view-section">
                            <span class="view-label">Content</span>
                            <div class="view-content-text" style="white-space: pre-line;">${escapeHtml(data.content)}</div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            viewContent.innerHTML = '<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Failed to load blog details</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        viewContent.innerHTML = '<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Failed to load blog details</div>';
    });
}

// Delete Blog
function deleteBlog(id) {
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
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch(`/admin/blogs/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    Swal.fire({ icon: 'success', title: 'Deleted!', text: data.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Delete failed' });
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