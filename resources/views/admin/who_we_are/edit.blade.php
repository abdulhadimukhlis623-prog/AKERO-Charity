@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Who We Are</h1>
                <p class="page-subtitle">Manage your organization's about page content</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('admin.who-we-are.update') }}" method="POST" enctype="multipart/form-data" id="whoWeAreForm">
            @csrf
            @method('PUT')

            <div class="form-card-header">
                <div class="header-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="header-title">
                    <h3>Organization Information</h3>
                    <p>Update your organization's "About Us" content</p>
                </div>
            </div>

            <div class="form-card-body">
                <div class="row g-5">
                    <!-- LEFT COLUMN -->
                    <div class="col-lg-8">
                        <!-- Title Input -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-heading"></i> Title <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="title"
                                   id="title"
                                   value="{{ old('title', $data->title) }}"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="Enter main title (e.g., Who We Are)">
                            <small class="form-hint">
                                <i class="fas fa-info-circle"></i> This title will be displayed at the top of the page.
                            </small>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Character Counter for Title -->
                        <div class="char-counter" id="titleCounterWrapper">
                            <span id="titleCounter">0</span>/255 characters
                        </div>

                        <!-- Description -->
                        <div class="form-group mt-4">
                            <label class="form-label">
                                <i class="fas fa-file-alt"></i> Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description"
                                      id="description"
                                      rows="12"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Enter your organization's description...">{{ old('description', $data->description) }}</textarea>
                            <small class="form-hint">
                                <i class="fas fa-info-circle"></i> Minimum 50 characters. You can use HTML formatting.
                            </small>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description Character Counter -->
                        <div class="char-counter" id="descCounterWrapper">
                            <span id="descCounter">0</span>/5000 characters
                        </div>

                        <!-- Status Switch -->
                        <div class="status-switch">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="status" 
                                       value="1" 
                                       id="statusSwitch"
                                       {{ $data->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="statusSwitch">
                                    <i class="fas fa-check-circle"></i> Active Status
                                </label>
                            </div>
                            <small class="form-hint">When active, this content will be visible on the website</small>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="col-lg-4">
                        <!-- Image Upload Card -->
                        <div class="image-card">
                            <div class="image-card-header">
                                <i class="fas fa-image"></i>
                                <span>Featured Image</span>
                            </div>
                            <div class="image-card-body">
                                <div class="image-preview-container">
                                    <img id="imagePreview"
                                         src="{{ $data->image ? asset('uploads/who_we_are/'.$data->image) : 'https://via.placeholder.com/400x300?text=No+Image+Uploaded' }}"
                                         alt="Preview">
                                </div>

                                <div class="file-upload-area">
                                    <input type="file"
                                           name="image"
                                           id="imageInput"
                                           class="file-input"
                                           accept="image/jpeg,image/jpg,image/png,image/webp,image/gif">
                                    <label for="imageInput" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                    <small class="form-hint">
                                        <i class="fas fa-info-circle"></i> JPG, PNG, WEBP, GIF up to 2MB<br>
                                        Recommended: 800x600px
                                    </small>
                                </div>

                                @if($data->image)
                                <button type="button" class="btn-remove-image" id="removeImageBtn">
                                    <i class="fas fa-trash-alt"></i> Remove Image
                                </button>
                                @endif

                                @error('image')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Information Card -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <i class="fas fa-info-circle"></i>
                                <span>Information</span>
                            </div>
                            <div class="info-card-body">
                                <div class="info-row">
                                    <span class="info-label">Created:</span>
                                    <span class="info-value">{{ $data->created_at ? $data->created_at->format('F d, Y H:i') : 'N/A' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Last Updated:</span>
                                    <span class="info-value">{{ $data->updated_at ? $data->updated_at->format('F d, Y H:i') : 'N/A' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Status:</span>
                                    <span class="info-value">
                                        <span class="status-badge {{ $data->status ? 'active' : 'inactive' }}">
                                            {{ $data->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-card-footer">
                <button type="button" class="btn-cancel" id="resetBtn">
                    <i class="fas fa-undo-alt"></i> Reset
                </button>
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-save"></i> Update Content
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>

        </form>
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

/* Form Card */
.form-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-card-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.header-icon {
    width: 55px;
    height: 55px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.6rem;
    color: #ffc107;
}

.header-title h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 5px;
    font-size: 1.3rem;
}

.header-title p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.8rem;
}

.form-card-body {
    padding: 35px;
}

.form-card-footer {
    padding: 20px 35px 30px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    flex-wrap: wrap;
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

.form-label i {
    margin-right: 6px;
    color: #0d6efd;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    background: white;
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

/* Character Counter */
.char-counter {
    text-align: right;
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: -10px;
    margin-bottom: 15px;
}

.char-counter.text-warning {
    color: #e0a800;
}

.char-counter.text-danger {
    color: #dc3545;
}

/* Status Switch */
.status-switch {
    margin-top: 20px;
    padding: 15px;
    background: #f8fafc;
    border-radius: 16px;
    border: 1px solid #eef2f6;
}

.form-check-input {
    width: 40px;
    height: 20px;
    cursor: pointer;
}

.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.form-check-label {
    font-weight: 600;
    margin-left: 8px;
    cursor: pointer;
}

.form-check-label i {
    color: #198754;
}

/* Image Card */
.image-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
    margin-bottom: 25px;
}

.image-card-header {
    background: #f8fafc;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.image-card-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.image-card-header span {
    font-weight: 600;
    color: #0f172a;
}

.image-card-body {
    padding: 20px;
}

.image-preview-container {
    background: #f8fafc;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 15px;
    border: 1px solid #eef2f6;
}

.image-preview-container img {
    width: 100%;
    height: auto;
    max-height: 220px;
    object-fit: cover;
    display: block;
}

/* File Upload */
.file-upload-area {
    position: relative;
    margin-bottom: 15px;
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

.btn-remove-image {
    background: rgba(220, 53, 69, 0.1);
    border: none;
    padding: 8px 16px;
    border-radius: 50px;
    color: #dc3545;
    font-weight: 500;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-remove-image:hover {
    background: #dc3545;
    color: white;
}

/* Info Card */
.info-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.info-card-header {
    background: #f8fafc;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.info-card-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.info-card-header span {
    font-weight: 600;
    color: #0f172a;
}

.info-card-body {
    padding: 15px 20px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #eef2f6;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    font-size: 0.75rem;
    color: #64748b;
}

.info-value {
    font-size: 0.8rem;
    font-weight: 500;
    color: #0f172a;
}

.status-badge {
    padding: 3px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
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

/* Action Buttons */
.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-cancel:hover {
    background: #e2e8f0;
    transform: translateX(-2px);
}

.btn-submit {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.btn-submit i:last-child {
    transition: transform 0.3s ease;
}

.btn-submit:hover i:last-child {
    transform: translateX(5px);
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .form-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .form-card-body {
        padding: 25px;
    }
    
    .image-card {
        margin-top: 20px;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .form-card-body {
        padding: 20px;
    }
    
    .form-card-footer {
        flex-direction: column;
    }
    
    .btn-cancel, .btn-submit {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .form-card-header {
        padding: 20px;
    }
    
    .header-icon {
        width: 45px;
        height: 45px;
    }
    
    .header-icon i {
        font-size: 1.3rem;
    }
    
    .header-title h3 {
        font-size: 1.1rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ========== IMAGE PREVIEW ==========
function previewImage(event) {
    const reader = new FileReader();
    const file = event.target.files[0];
    
    if (file) {
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'File Too Large',
                text: 'Image size must be less than 2MB!',
                timer: 3000
            });
            event.target.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid File Type',
                text: 'Please upload JPG, JPEG, PNG, WEBP, or GIF image!',
                timer: 3000
            });
            event.target.value = '';
            return;
        }
        
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}

// ========== CHARACTER COUNTERS ==========
function updateCounters() {
    const title = document.getElementById('title');
    const description = document.getElementById('description');
    const titleCounter = document.getElementById('titleCounter');
    const descCounter = document.getElementById('descCounter');
    
    if (title && titleCounter) {
        const titleLength = title.value.length;
        titleCounter.innerHTML = titleLength;
        const titleWrapper = document.getElementById('titleCounterWrapper');
        if (titleLength > 255) {
            titleWrapper.classList.add('text-danger');
            titleWrapper.classList.remove('text-warning');
        } else if (titleLength > 200) {
            titleWrapper.classList.add('text-warning');
            titleWrapper.classList.remove('text-danger');
        } else {
            titleWrapper.classList.remove('text-danger', 'text-warning');
        }
    }
    
    if (description && descCounter) {
        const descLength = description.value.length;
        descCounter.innerHTML = descLength;
        const descWrapper = document.getElementById('descCounterWrapper');
        if (descLength > 5000) {
            descWrapper.classList.add('text-danger');
            descWrapper.classList.remove('text-warning');
        } else if (descLength > 4500) {
            descWrapper.classList.add('text-warning');
            descWrapper.classList.remove('text-danger');
        } else if (descLength < 50 && descLength > 0) {
            descWrapper.classList.add('text-warning');
            descWrapper.classList.remove('text-danger');
        } else {
            descWrapper.classList.remove('text-danger', 'text-warning');
        }
    }
}

// ========== LIVE COUNTERS ==========
document.getElementById('title')?.addEventListener('input', updateCounters);
document.getElementById('description')?.addEventListener('input', updateCounters);

// ========== IMAGE INPUT ==========
document.getElementById('imageInput')?.addEventListener('change', previewImage);

// ========== REMOVE IMAGE ==========
document.getElementById('removeImageBtn')?.addEventListener('click', function() {
    Swal.fire({
        title: 'Remove Image?',
        text: 'This will remove the current image. You can upload a new one.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, remove it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('whoWeAreForm');
            const removeInput = document.createElement('input');
            removeInput.type = 'hidden';
            removeInput.name = 'remove_image';
            removeInput.value = '1';
            form.appendChild(removeInput);
            
            document.getElementById('imagePreview').src = 'https://via.placeholder.com/400x300?text=No+Image';
            
            Swal.fire('Removed!', 'Image marked for removal.', 'success');
        }
    });
});

// ========== RESET BUTTON ==========
document.getElementById('resetBtn')?.addEventListener('click', function() {
    Swal.fire({
        title: 'Reset Form?',
        text: 'This will reset all changes to their original values!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, reset',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            location.reload();
        }
    });
});

// ========== FORM SUBMISSION ==========
document.getElementById('whoWeAreForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const title = document.getElementById('title');
    const description = document.getElementById('description');
    let errors = [];
    
    // Validate title
    if (!title.value.trim()) {
        errors.push('Title is required');
        title.classList.add('is-invalid');
    } else if (title.value.length < 3) {
        errors.push('Title must be at least 3 characters');
        title.classList.add('is-invalid');
    } else if (title.value.length > 255) {
        errors.push('Title must be less than 255 characters');
        title.classList.add('is-invalid');
    } else {
        title.classList.remove('is-invalid');
    }
    
    // Validate description
    if (!description.value.trim()) {
        errors.push('Description is required');
        description.classList.add('is-invalid');
    } else if (description.value.length < 50) {
        errors.push('Description must be at least 50 characters');
        description.classList.add('is-invalid');
    } else if (description.value.length > 5000) {
        errors.push('Description must be less than 5000 characters');
        description.classList.add('is-invalid');
    } else {
        description.classList.remove('is-invalid');
    }
    
    if (errors.length > 0) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: errors.join('<br>'),
            confirmButtonColor: '#0d6efd'
        });
        return;
    }
    
    this.submit();
});

// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    updateCounters();
});

// ========== SUCCESS/ERROR MESSAGES ==========
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false,
        background: 'white',
        customClass: {
            popup: 'rounded-3'
        }
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session('error') }}',
        confirmButtonColor: '#dc3545'
    });
@endif

@if($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        confirmButtonColor: '#0d6efd'
    });
@endif
</script>

@endsection