@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Hero Slider Management</h1>
                <p class="page-subtitle">Manage your homepage hero sliders</p>
            </div>
            <button type="button" class="btn-add" id="addNewSliderBtn">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Slider</span>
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
                    <h3>{{ $sliders->count() }}</h3>
                    <p>Total Sliders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $sliders->where('status', 1)->count() }}</h3>
                    <p>Active Sliders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-secondary">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $sliders->where('status', 0)->count() }}</h3>
                    <p>Inactive Sliders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $sliders->where('created_at', '>=', now()->subMonth())->count() }}</h3>
                    <p>Last 30 Days</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sliders Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Sliders</h5>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search sliders...">
                </div>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="slidersTable">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th width="15%">Image</th>
                            <th width="35%">Title</th>
                            <th width="15%">Status</th>
                            <th width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="slidersTableBody">
                        @foreach($sliders as $slider)
                        <tr id="row-{{ $slider->id }}" data-id="{{ $slider->id }}" data-title="{{ strtolower($slider->title) }}">
                            <td data-label="ID">{{ $slider->id }}</td>
                            <td data-label="Image">
                                <div class="slider-image-thumb">
                                    <img src="{{ asset('storage/'.$slider->image) }}" alt="{{ $slider->title }}">
                                </div>
                            </td>
                            <td data-label="Title" class="slider-title">{{ $slider->title }}</td>
                            <td data-label="Status">
                                <div class="status-toggle">
                                    <label class="toggle-switch">
                                        <input type="checkbox" class="toggle-status" data-id="{{ $slider->id }}" {{ $slider->status ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <span class="status-text {{ $slider->status ? 'active' : 'inactive' }}">
                                        {{ $slider->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <button class="action-btn edit" onclick="editSlider({{ $slider->id }})" title="Edit Slider">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteSlider({{ $slider->id }})" title="Delete Slider">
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
                    <h5>No sliders found</h5>
                    <p>Click "Add New Slider" to create your first slider</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Slider Modal (Create/Edit) -->
<div class="modal fade" id="sliderModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-plus-circle"></i> Create New Slider
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="sliderForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="slider_id" id="slider_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="Enter slider title">
                                <div class="invalid-feedback" id="title_error"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Subtitle</label>
                                <input type="text" name="subtitle" id="subtitle" class="form-control" placeholder="Enter subtitle">
                                <div class="invalid-feedback" id="subtitle_error"></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="description" rows="3" class="form-control" placeholder="Enter description"></textarea>
                                <div class="invalid-feedback" id="description_error"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Button Text</label>
                                <input type="text" name="button_text" id="button_text" class="form-control" placeholder="e.g., Learn More">
                                <div class="invalid-feedback" id="button_text_error"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Button Link</label>
                                <input type="text" name="button_link" id="button_link" class="form-control" placeholder="/about or https://">
                                <div class="invalid-feedback" id="button_link_error"></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Image <span class="text-danger" id="imageRequired">*</span></label>
                                <div class="file-upload-area">
                                    <input type="file" name="image" id="image" class="file-input" accept="image/*">
                                    <label for="image" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                    <small class="form-hint">JPG, PNG up to 2MB</small>
                                </div>
                                <div id="currentImagePreview" class="image-preview-container mt-2" style="display: none;">
                                    <img id="previewImg" src="" alt="Preview">
                                </div>
                                <div class="invalid-feedback" id="image_error"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-save" id="saveBtn">
                        <i class="fas fa-save"></i> Save Slider
                    </button>
                </div>
            </form>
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

.search-box {
    position: relative;
}

.search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.8rem;
}

.search-box input {
    padding: 8px 12px 8px 35px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    width: 220px;
    background: white;
}

.search-box input:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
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

/* Slider Image Thumb */
.slider-image-thumb {
    width: 60px;
    height: 50px;
    border-radius: 8px;
    overflow: hidden;
    background: #f8fafc;
}

.slider-image-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.slider-title {
    font-weight: 600;
    color: #0f172a;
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
    width: 100px;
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
    
    .data-card-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box input {
        width: 100%;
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
$(document).ready(function() {
    let modal = new bootstrap.Modal(document.getElementById('sliderModal'));
    
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#slidersTable thead th');
    const tableRows = document.querySelectorAll('#slidersTable tbody tr');
    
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
    const slidersTable = document.getElementById('slidersTableBody');
    const noResults = document.getElementById('noResults');
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('#slidersTableBody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const title = row.querySelector('.slider-title')?.innerText.toLowerCase() || '';
            if (searchTerm === '' || title.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            slidersTable.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            slidersTable.style.display = '';
        }
    }
    
    if (searchInput) searchInput.addEventListener('keyup', filterTable);
    
    // Reset form when modal is hidden
    $('#sliderModal').on('hidden.bs.modal', function () {
        resetForm();
    });
    
    // Add New Slider Button
    $('#addNewSliderBtn').click(function() {
        resetForm();
        $('#modalTitle').html('<i class="fas fa-plus-circle"></i> Create New Slider');
        $('#imageRequired').show();
        $('#currentImagePreview').hide();
        $('#slider_id').val('');
        modal.show();
    });
    
    // EDIT SLIDER FUNCTION
    window.editSlider = function(sliderId) {
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Make sure the URL is correct
        const editUrl = `/admin/hero/${sliderId}/edit`;
        console.log('Fetching from:', editUrl); // Debug log
        
        $.ajax({
            url: editUrl,
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            success: function(response) {
                Swal.close();
                console.log('Response:', response); // Debug log
                
                // Check if response has the expected data
                if (response && response.id) {
                    $('#slider_id').val(response.id);
                    $('#title').val(response.title || '');
                    $('#subtitle').val(response.subtitle || '');
                    $('#description').val(response.description || '');
                    $('#button_text').val(response.button_text || '');
                    $('#button_link').val(response.button_link || '');
                    $('#status').val(response.status || 1);
                    
                    if(response.image) {
                        let imageUrl = `/storage/${response.image}`;
                        $('#previewImg').attr('src', imageUrl);
                        $('#currentImagePreview').show();
                        $('#imageRequired').hide();
                    } else {
                        $('#currentImagePreview').hide();
                        $('#imageRequired').show();
                    }
                    
                    $('#modalTitle').html('<i class="fas fa-edit"></i> Edit Slider');
                    modal.show();
                } else {
                    Swal.fire('Error!', 'Invalid response from server', 'error');
                }
            },
            error: function(xhr, status, error) {
                Swal.close();
                console.error('Error details:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                let errorMessage = 'Failed to load slider data. ';
                if (xhr.status === 404) {
                    errorMessage += 'Slider not found.';
                } else if (xhr.status === 500) {
                    errorMessage += 'Server error. Please check your controller.';
                } else {
                    errorMessage += 'Please try again.';
                }
                
                Swal.fire('Error!', errorMessage, 'error');
            }
        });
    };
    
    // DELETE SLIDER FUNCTION
    window.deleteSlider = function(sliderId) {
        let row = $(`#row-${sliderId}`);
        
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
                    url: `/admin/hero/${sliderId}`,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        Swal.close();
                        row.remove();
                        filterTable();
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message || 'Slider deleted successfully',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        Swal.close();
                        console.error('Error:', xhr);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'Failed to delete slider.',
                        });
                    }
                });
            }
        });
    };
    
    // Toggle Status
    $(document).on('change', '.toggle-status', function() {
        let checkbox = $(this);
        let sliderId = checkbox.data('id');
        let newStatus = checkbox.prop('checked') ? 1 : 0;
        
        $.ajax({
            url: `/admin/hero/${sliderId}/toggle-status`,
            type: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            data: JSON.stringify({ status: newStatus }),
            beforeSend: function() {
                checkbox.prop('disabled', true);
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Status Updated',
                    text: response.message || 'Status updated successfully',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                // Update status text
                let statusText = checkbox.closest('td').find('.status-text');
                if (newStatus) {
                    statusText.removeClass('inactive').addClass('active').text('Active');
                } else {
                    statusText.removeClass('active').addClass('inactive').text('Inactive');
                }
            },
            error: function(xhr) {
                checkbox.prop('checked', !checkbox.prop('checked'));
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: xhr.responseJSON?.message || 'Failed to update status!',
                });
            },
            complete: function() {
                checkbox.prop('disabled', false);
            }
        });
    });
    
    // Form Submit (Create/Update)
    $('#sliderForm').submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let sliderId = $('#slider_id').val();
        let url = sliderId ? `/admin/hero/${sliderId}` : '/admin/hero';
        
        if(sliderId) {
            formData.append('_method', 'PUT');
        }
        
        // Clear previous errors
        $('.invalid-feedback').empty();
        $('.form-control').removeClass('is-invalid');
        
        const saveBtn = $('#saveBtn');
        const originalText = saveBtn.html();
        saveBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Saving...').prop('disabled', true);
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message || 'Slider saved successfully',
                    timer: 2000,
                    showConfirmButton: false
                });
                
                modal.hide();
                setTimeout(() => {
                    location.reload();
                }, 500);
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $(`#${key}`).addClass('is-invalid');
                        $(`#${key}_error`).text(value[0]);
                    });
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please check the form fields.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Something went wrong!',
                    });
                }
            },
            complete: function() {
                saveBtn.html(originalText).prop('disabled', false);
            }
        });
    });
    
    function resetForm() {
        $('#sliderForm')[0].reset();
        $('#slider_id').val('');
        $('.invalid-feedback').empty();
        $('.form-control').removeClass('is-invalid');
        $('#currentImagePreview').hide();
        $('#previewImg').attr('src', '');
        $('#imageRequired').show();
    }
});
</script>
@endsection