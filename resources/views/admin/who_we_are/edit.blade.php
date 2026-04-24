@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-3 px-md-4">

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0 fw-bold text-primary">
                            <i class="bi bi-building me-2"></i>Who We Are
                        </h4>
                        <p class="text-muted small mb-0 mt-1">Manage your organization's about page content</p>
                    </div>
                   
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.who-we-are.update') }}" method="POST" enctype="multipart/form-data" id="whoWeAreForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            {{-- LEFT COLUMN --}}
                            <div class="col-lg-8">
                                {{-- Title Input --}}
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-type me-1"></i>Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="title"
                                           id="title"
                                           value="{{ old('title', $data->title) }}"
                                           class="form-control @error('title') is-invalid @enderror"
                                           placeholder="Enter main title (e.g., Who We Are)">
                                    
                                    <div class="form-text text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        This title will be displayed at the top of the page.
                                    </div>
                                    
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Character Counter --}}
                                <div class="mb-2 d-flex justify-content-end">
                                    <span id="titleCounter" class="small text-muted">0/255</span>
                                </div>

                                {{-- Description with TinyMCE or Summernote --}}
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-file-text me-1"></i>Description <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="description"
                                              id="description"
                                              rows="12"
                                              class="form-control @error('description') is-invalid @enderror"
                                              placeholder="Enter your organization's description...">{{ old('description', $data->description) }}</textarea>
                                    
                                    <div class="form-text text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Minimum 50 characters. You can use HTML formatting.
                                    </div>
                                    
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Description Character Counter --}}
                                <div class="mb-3 d-flex justify-content-between align-items-center">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               name="status" 
                                               value="1" 
                                               id="statusSwitch"
                                               {{ $data->status ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="statusSwitch">
                                            <i class="bi bi-check-circle me-1"></i>Active Status
                                        </label>
                                    </div>
                                    <span id="descCounter" class="small text-muted">0/5000</span>
                                </div>
                            </div>

                            {{-- RIGHT COLUMN --}}
                            <div class="col-lg-4">
                                {{-- Image Upload Card --}}
                                <div class="card border">
                                    <div class="card-header bg-light">
                                        <strong><i class="bi bi-image me-1"></i> Featured Image</strong>
                                    </div>
                                    <div class="card-body text-center">
                                        {{-- Image Preview --}}
                                        <div class="image-preview-container mb-3">
                                            <img id="imagePreview"
                                                 src="{{ $data->image ? asset('uploads/who_we_are/'.$data->image) : 'https://via.placeholder.com/400x300?text=No+Image+Uploaded' }}"
                                                 class="img-fluid rounded shadow-sm"
                                                 style="max-height: 250px; width: 100%; object-fit: cover;">
                                        </div>

                                        {{-- File Input --}}
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Upload Image</label>
                                            <input type="file"
                                                   name="image"
                                                   id="imageInput"
                                                   class="form-control @error('image') is-invalid @enderror"
                                                   accept="image/jpeg,image/jpg,image/png,image/webp,image/gif"
                                                   onchange="previewImage(event)">
                                            
                                            <div class="form-text text-muted small mt-2">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Allowed formats: JPG, JPEG, PNG, WEBP, GIF<br>
                                                Maximum size: 2MB<br>
                                                Recommended size: 800x600px
                                            </div>
                                        </div>

                                        {{-- Remove Image Button --}}
                                        @if($data->image)
                                        <button type="button" class="btn btn-outline-danger btn-sm w-100" id="removeImageBtn">
                                            <i class="bi bi-trash me-1"></i> Remove Image
                                        </button>
                                        @endif

                                        @error('image')
                                            <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Information Card --}}
                                <div class="card border mt-3">
                                    <div class="card-header bg-light">
                                        <strong><i class="bi bi-info-circle me-1"></i> Information</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <small class="text-muted">Created:</small>
                                            <div class="fw-semibold">{{ $data->created_at ? $data->created_at->format('F d, Y H:i') : 'N/A' }}</div>
                                        </div>
                                        <div class="mb-2">
                                            <small class="text-muted">Last Updated:</small>
                                            <div class="fw-semibold">{{ $data->updated_at ? $data->updated_at->format('F d, Y H:i') : 'N/A' }}</div>
                                        </div>
                                        <div class="mb-2">
                                            <small class="text-muted">Status:</small>
                                            <div>
                                                <span class="badge {{ $data->status ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $data->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <button type="button" class="btn btn-outline-secondary px-4" id="resetBtn">
                                <i class="bi bi-arrow-repeat me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                <i class="bi bi-save me-1"></i> Update Content
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- SweetAlert CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Advanced JavaScript --}}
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
        titleCounter.innerHTML = `${titleLength}/255`;
        if (titleLength > 255) {
            titleCounter.classList.add('text-danger');
        } else if (titleLength > 200) {
            titleCounter.classList.add('text-warning');
            titleCounter.classList.remove('text-danger');
        } else {
            titleCounter.classList.remove('text-danger', 'text-warning');
        }
    }
    
    if (description && descCounter) {
        const descLength = description.value.length;
        descCounter.innerHTML = `${descLength}/5000`;
        if (descLength > 5000) {
            descCounter.classList.add('text-danger');
        } else if (descLength > 4500) {
            descCounter.classList.add('text-warning');
            descCounter.classList.remove('text-danger');
        } else if (descLength < 50 && descLength > 0) {
            descCounter.classList.add('text-warning');
            descCounter.classList.remove('text-danger');
        } else {
            descCounter.classList.remove('text-danger', 'text-warning');
        }
    }
}

// ========== LIVE COUNTERS ==========
document.getElementById('title')?.addEventListener('input', updateCounters);
document.getElementById('description')?.addEventListener('input', updateCounters);

// ========== REMOVE IMAGE ==========
document.getElementById('removeImageBtn')?.addEventListener('click', function() {
    Swal.fire({
        title: 'Remove Image?',
        text: 'This will remove the current image. You can upload a new one.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, remove it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Add hidden input to mark image for removal
            const form = document.getElementById('whoWeAreForm');
            const removeInput = document.createElement('input');
            removeInput.type = 'hidden';
            removeInput.name = 'remove_image';
            removeInput.value = '1';
            form.appendChild(removeInput);
            
            // Update preview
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
        cancelButtonColor: '#3085d6',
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
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
    // Show loading state
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
    
    // Submit the form
    this.submit();
});

// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    updateCounters();
    
    // Add loading animation on form submit
    const form = document.getElementById('whoWeAreForm');
    form?.addEventListener('submit', function() {
        const submitBtn = document.getElementById('submitBtn');
        if (submitBtn && !submitBtn.disabled) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
        }
    });
});

// ========== SUCCESS/ERROR MESSAGES ==========
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false,
        didClose: () => {
            // Optional: reload or update any dynamic content
        }
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session('error') }}',
        confirmButtonColor: '#d33'
    });
@endif

@if($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        confirmButtonColor: '#d33'
    });
@endif
</script>

{{-- Custom Styles --}}
<style>
.image-preview-container {
    background-color: #f8f9fa;
    border-radius: 8px;
    overflow: hidden;
}

#imagePreview {
    transition: transform 0.3s ease;
}

#imagePreview:hover {
    transform: scale(1.02);
}

.form-control:focus, .form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.card {
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.invalid-feedback {
    display: block;
}
</style>

@endsection