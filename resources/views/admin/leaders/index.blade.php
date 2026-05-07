{{-- resources/views/admin/leaders/index.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Leadership Management</h1>
                <p class="page-subtitle">Manage your organization leaders efficiently</p>
            </div>
            <button type="button" class="btn-add" data-bs-toggle="modal" data-bs-target="#leaderModal" onclick="resetForm()">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Leader</span>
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
                    <h3 id="totalCount">0</h3>
                    <p>Total Leaders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-info">
                    <h3 id="activeCount">0</h3>
                    <p>Active Leaders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="stat-info">
                    <h3 id="inactiveCount">0</h3>
                    <p>Inactive Leaders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $groups->count() }}</h3>
                    <p>Departments</p>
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
                    <input type="text" id="searchInput" class="search-input" placeholder="Search by name, position, email or group...">
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap justify-content-md-end gap-2">
                    <button id="clearSearchBtn" class="btn-clear-search d-none">
                        <i class="fas fa-times"></i> Clear Search
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaders Grid -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Leaders</h5>
            </div>
            <div class="header-right">
                <div class="result-info" id="resultInfo">
                    <i class="fas fa-database"></i> Loading...
                </div>
            </div>
        </div>
        <div class="data-card-body">
            <div class="row g-4" id="leadersContainer">
                <!-- Leaders will be loaded dynamically -->
            </div>
            <div id="noResultsMsg" class="empty-state d-none">
                <i class="fas fa-user-slash"></i>
                <h5>No leaders found</h5>
                <p>Try adjusting your search or add a new leader</p>
            </div>
        </div>
    </div>

</div>

<!-- ============================================ -->
<!-- MODAL: Create / Edit Leader -->
<!-- ============================================ -->
<div class="modal fade" id="leaderModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus"></i> Add New Leader
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="leaderForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="leader_id" id="leaderId">
                <input type="hidden" name="_method" id="formMethod" value="POST">
                
                <div class="modal-body">
                    <div class="row g-4">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <div class="input-icon">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter full name">
                                </div>
                                <div class="invalid-feedback" id="name_error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Position <span class="text-danger">*</span></label>
                                <div class="input-icon">
                                    <i class="fas fa-briefcase"></i>
                                    <input type="text" name="position" id="position" class="form-control" placeholder="e.g., Executive Director">
                                </div>
                                <div class="invalid-feedback" id="position_error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Leadership Group <span class="text-danger">*</span></label>
                                <select name="leadership_group_id" id="leadership_group_id" class="form-control">
                                    <option value="">Select Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="leadership_group_id_error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Profile Image</label>
                                <div class="file-upload-area">
                                    <input type="file" name="image" id="image" class="file-input" accept="image/jpeg,image/png,image/jpg">
                                    <label for="image" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                    <small class="form-hint">Max 2MB. JPG, JPEG, PNG only</small>
                                </div>
                                <div id="imagePreview" class="image-preview-container mt-2"></div>
                                <div class="invalid-feedback" id="image_error"></div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <div class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="leader@example.com">
                                </div>
                                <div class="invalid-feedback" id="email_error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <div class="input-icon">
                                    <i class="fas fa-phone"></i>
                                    <input type="text" name="phone" id="phone" class="form-control" placeholder="+93 700 123 456">
                                </div>
                                <div class="invalid-feedback" id="phone_error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">LinkedIn Profile</label>
                                <div class="input-icon">
                                    <i class="fab fa-linkedin"></i>
                                    <input type="url" name="linkedin" id="linkedin" class="form-control" placeholder="https://linkedin.com/in/username">
                                </div>
                                <div class="invalid-feedback" id="linkedin_error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <div class="status-switch">
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="status" id="status" value="1" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <span id="statusLabel">Active</span>
                                </div>
                            </div>
                        </div>

                        <!-- Biography - Full Width -->
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Biography <span class="text-danger">*</span></label>
                                <textarea name="biography" id="biography" rows="5" class="form-control" placeholder="Write a short biography..."></textarea>
                                <div class="invalid-feedback" id="biography_error"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-save" id="submitBtn">
                        <i class="fas fa-save"></i> Save Leader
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
        <div class="modal-content custom-modal">
            <div class="modal-header bg-info">
                <h5 class="modal-title">
                    <i class="fas fa-id-card"></i> Leader Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewContent"></div>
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

.btn-clear-search {
    background: #f1f5f9;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    color: #475569;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.btn-clear-search:hover {
    background: #e2e8f0;
    transform: translateX(-2px);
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
    justify-content: space-between;
    align-items: center;
    padding: 18px 25px;
    border-bottom: 1px solid #eef2f6;
    flex-wrap: wrap;
    gap: 15px;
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

.result-info {
    font-size: 0.75rem;
    color: #64748b;
    background: #f8fafc;
    padding: 6px 12px;
    border-radius: 50px;
}

.data-card-body {
    padding: 25px;
}

/* Leader Card */
.leader-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    height: 100%;
    border: 1px solid #eef2f6;
}

.leader-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 35px rgba(13, 110, 253, 0.12);
}

.leader-img-wrapper {
    padding: 20px;
    text-align: center;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
}

.leader-img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.leader-card-body {
    padding: 20px;
    text-align: center;
}

.leader-name {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}

.leader-position {
    font-size: 0.75rem;
    color: #0d6efd;
    font-weight: 600;
    margin-bottom: 8px;
}

.leader-group {
    font-size: 0.7rem;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.leader-group i {
    color: #0d6efd;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.65rem;
    font-weight: 600;
}

.status-badge.active {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-badge.inactive {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.contact-info {
    display: flex;
    justify-content: center;
    gap: 15px;
    font-size: 0.65rem;
    color: #94a3b8;
    margin: 10px 0;
}

.contact-info i {
    color: #0d6efd;
}

.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
    margin-top: 12px;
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

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-state h5 {
    color: #475569;
    margin-bottom: 8px;
}

.empty-state p {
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

.input-icon {
    position: relative;
}

.input-icon i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.9rem;
}

.input-icon input {
    padding-left: 40px;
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

/* Status Switch */
.status-switch {
    display: flex;
    align-items: center;
    gap: 12px;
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

/* Highlight */
.search-highlight {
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
    
    .stat-card {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon {
        margin: 0 auto;
    }
    
    .leader-img {
        width: 100px;
        height: 100px;
    }
    
    .modal-body {
        padding: 20px;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .leader-img {
        width: 80px;
        height: 80px;
    }
    
    .action-btn {
        width: 28px;
        height: 28px;
    }
    
    .contact-info {
        flex-direction: column;
        align-items: center;
        gap: 5px;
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
    const resultInfo = document.getElementById('resultInfo');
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
        resultInfo.innerHTML = `<i class="fas fa-search"></i> No results found`;
        return;
    }
    
    noResults.classList.add('d-none');
    resultInfo.innerHTML = `<i class="fas fa-database"></i> Showing ${filteredLeaders.length} of ${allLeaders.length} leaders`;
    
    function highlightText(text, term) {
        if (!term || !text) return text || '';
        const regex = new RegExp(`(${term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
        return String(text).replace(regex, '<mark class="search-highlight">$1</mark>');
    }
    
    let html = '';
    filteredLeaders.forEach(leader => {
        const imageUrl = leader.image ? `{{ asset('uploads/leaders/') }}/${leader.image}` : `https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&size=120&name=${encodeURIComponent(leader.name)}`;
        const statusClass = leader.status ? 'active' : 'inactive';
        const statusText = leader.status ? 'Active' : 'Inactive';
        
        html += `
            <div class="col-md-6 col-lg-4">
                <div class="leader-card">
                    <div class="leader-img-wrapper">
                        <img src="${imageUrl}" class="leader-img" alt="${leader.name}" onerror="this.src='https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&size=120&name=${encodeURIComponent(leader.name)}'">
                    </div>
                    <div class="leader-card-body">
                        <h5 class="leader-name">${highlightText(leader.name, searchTerm)}</h5>
                        <p class="leader-position">${highlightText(leader.position, searchTerm)}</p>
                        <p class="leader-group"><i class="fas fa-layer-group"></i> ${leader.group ? highlightText(leader.group.name, searchTerm) : '-'}</p>
                        <span class="status-badge ${statusClass}">${statusText}</span>
                        <div class="contact-info">
                            <span><i class="fas fa-envelope"></i> ${leader.email || 'N/A'}</span>
                            <span><i class="fas fa-phone"></i> ${leader.phone || 'N/A'}</span>
                        </div>
                        <div class="action-buttons">
                            <button class="action-btn view" onclick="viewLeader(${leader.id})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn edit" onclick="editLeader(${leader.id})" title="Edit Leader">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn delete" onclick="deleteLeader(${leader.id})" title="Delete Leader">
                                <i class="fas fa-trash-alt"></i>
                            </button>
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
    const inactiveCount = allLeaders.filter(l => l.status === 0).length;
    document.getElementById('activeCount').textContent = activeCount;
    document.getElementById('inactiveCount').textContent = inactiveCount;
}

// Reset form for create
function resetForm() {
    document.getElementById('leaderForm').reset();
    document.getElementById('leaderId').value = '';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Add New Leader';
    document.getElementById('status').checked = true;
    document.getElementById('statusLabel').innerText = 'Active';
    document.getElementById('imagePreview').innerHTML = '';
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
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit"></i> Edit Leader';
    
    document.getElementById('name').value = leader.name;
    document.getElementById('position').value = leader.position;
    document.getElementById('leadership_group_id').value = leader.leadership_group_id;
    document.getElementById('email').value = leader.email || '';
    document.getElementById('phone').value = leader.phone || '';
    document.getElementById('linkedin').value = leader.linkedin || '';
    document.getElementById('biography').value = leader.biography;
    document.getElementById('status').checked = leader.status === 1;
    document.getElementById('statusLabel').innerText = leader.status === 1 ? 'Active' : 'Inactive';
    
    if (leader.image) {
        document.getElementById('imagePreview').innerHTML = `<img src="{{ asset('uploads/leaders/') }}/${leader.image}" alt="Preview" style="width:80px;height:80px;border-radius:12px;object-fit:cover;border:2px solid #e2e8f0;">`;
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
        
        const imageUrl = leader.image ? `{{ asset('uploads/leaders/') }}/${leader.image}` : `https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&size=200&name=${encodeURIComponent(leader.name)}`;
        const statusBadge = leader.status ? '<span class="status-badge active">Active</span>' : '<span class="status-badge inactive">Inactive</span>';
        
        const content = `
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <img src="${imageUrl}" class="rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover; border: 3px solid white;">
                </div>
                <div class="col-md-8">
                    <h3 class="fw-bold mb-1">${escapeHtml(leader.name)}</h3>
                    <p class="text-primary mb-2">${escapeHtml(leader.position)}</p>
                    <p class="mb-3"><i class="fas fa-layer-group me-2 text-muted"></i> ${leader.group ? escapeHtml(leader.group.name) : '-'} ${statusBadge}</p>
                    <hr>
                    <div class="row g-3">
                        <div class="col-6">
                            <p class="mb-1"><i class="fas fa-envelope me-2 text-muted"></i> ${leader.email || 'Not provided'}</p>
                            <p><i class="fas fa-phone me-2 text-muted"></i> ${leader.phone || 'Not provided'}</p>
                        </div>
                        <div class="col-6">
                            ${leader.linkedin ? `<p><i class="fab fa-linkedin me-2 text-muted"></i> <a href="${escapeHtml(leader.linkedin)}" target="_blank">LinkedIn Profile</a></p>` : ''}
                        </div>
                    </div>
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
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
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
                    fetchLeaders();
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

// Handle form submission
document.getElementById('leaderForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const leaderId = document.getElementById('leaderId').value;
    const url = leaderId ? `/leaders/${leaderId}` : '{{ route("leaders.store") }}';
    
    const formData = new FormData(this);
    if (leaderId) formData.append('_method', 'PUT');
    
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');
    
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
    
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
            if (data.errors) {
                for (const [field, messages] of Object.entries(data.errors)) {
                    const input = document.getElementById(field);
                    const errorDiv = document.getElementById(`${field}_error`);
                    if (input && errorDiv) {
                        input.classList.add('is-invalid');
                        errorDiv.innerText = messages[0];
                    }
                }
                Swal.fire('Validation Error', 'Please check the form for errors', 'error');
            } else {
                Swal.fire('Error', data.message || 'Something went wrong', 'error');
            }
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return;
        }
        
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
        });
        
        bootstrap.Modal.getInstance(document.getElementById('leaderModal')).hide();
        fetchLeaders();
        resetForm();
        
    } catch (error) {
        console.error(error);
        Swal.fire('Error', 'Network error occurred', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});

// Search functionality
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

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initial load
document.addEventListener('DOMContentLoaded', () => {
    fetchLeaders();
});
</script>
@endsection