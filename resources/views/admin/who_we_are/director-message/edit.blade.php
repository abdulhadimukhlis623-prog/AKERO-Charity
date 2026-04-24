@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-3 px-md-4">

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h4 class="mb-0 fw-bold text-primary">
                            <i class="bi bi-megaphone me-2"></i>Director Message
                        </h4>
                        <p class="text-muted small mb-0 mt-1">Manage the Director & Founder's message</p>
                    </div>
                </div>

                <div class="card-body">
                    <form id="directorMessageForm" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="leader_id" id="leader_id" value="{{ $director->id ?? '' }}">

                        <div class="row g-4">
                            {{-- LEFT COLUMN --}}
                            <div class="col-lg-8">
                                {{-- Director Info Card --}}
                                @if($director)
                                <div class="card border mb-4">
                                    <div class="card-header bg-light">
                                        <strong><i class="bi bi-person-badge me-1"></i> Director Information</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold text-muted small">NAME</label>
                                                <p class="fw-semibold mb-0">{{ $director->name }}</p>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold text-muted small">POSITION</label>
                                                <p class="fw-semibold mb-0">{{ $director->position }}</p>
                                            </div>
                                            @if($director->email)
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold text-muted small">EMAIL</label>
                                                <p class="mb-0">{{ $director->email }}</p>
                                            </div>
                                            @endif
                                            @if($director->phone)
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold text-muted small">PHONE</label>
                                                <p class="mb-0">{{ $director->phone }}</p>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    No Director found. Please add a leader with position "General Director & Founder" first.
                                </div>
                                @endif

                                {{-- Title Input --}}
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-type me-1"></i>Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="title"
                                           id="title"
                                           value="{{ old('title', $message->title ?? '') }}"
                                           class="form-control"
                                           placeholder="Enter message title (e.g., Message from the Director)">
                                    
                                    <div class="form-text text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        This title will be displayed above the director's message.
                                    </div>
                                </div>

                                {{-- Character Counter --}}
                                <div class="mb-2 d-flex justify-content-end">
                                    <span id="titleCounter" class="small text-muted">0/255</span>
                                </div>

                                {{-- Message Input --}}
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-chat-quote me-1"></i>Message <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="message"
                                              id="message"
                                              rows="12"
                                              class="form-control"
                                              placeholder="Enter the director's message...">{{ old('message', $message->message ?? '') }}</textarea>
                                    
                                    <div class="form-text text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Minimum 10 characters. You can use HTML formatting for better presentation.
                                    </div>
                                </div>

                                {{-- Message Character Counter --}}
                                <div class="mb-3 d-flex justify-content-end">
                                    <span id="messageCounter" class="small text-muted">0/5000</span>
                                </div>
                            </div>

                            {{-- RIGHT COLUMN --}}
                            <div class="col-lg-4">
                                {{-- Director Image Card --}}
                                <div class="card border">
                                    <div class="card-header bg-light">
                                        <strong><i class="bi bi-image me-1"></i> Director Image</strong>
                                    </div>
                                    <div class="card-body text-center">
                                        {{-- Image Preview --}}
                                        <div class="image-preview-container mb-3">
                                            <img id="imagePreview"
                                                 src="{{ $director && $director->image ? asset('uploads/leaders/'.$director->image) : 'https://via.placeholder.com/400x300?text=No+Image' }}"
                                                 class="img-fluid rounded shadow-sm"
                                                 style="max-height: 250px; width: 100%; object-fit: cover;">
                                        </div>

                                        <div class="form-text text-muted small">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Director image is managed in the Leaders section.
                                        </div>
                                    </div>
                                </div>

                                {{-- Information Card --}}
                                <div class="card border mt-3">
                                    <div class="card-header bg-light">
                                        <strong><i class="bi bi-info-circle me-1"></i> Information</strong>
                                    </div>
                                    <div class="card-body">
                                        @if($message)
                                        <div class="mb-2">
                                            <small class="text-muted">Created:</small>
                                            <div class="fw-semibold">{{ $message->created_at ? $message->created_at->format('F d, Y H:i') : 'N/A' }}</div>
                                        </div>
                                        <div class="mb-2">
                                            <small class="text-muted">Last Updated:</small>
                                            <div class="fw-semibold">{{ $message->updated_at ? $message->updated_at->format('F d, Y H:i') : 'N/A' }}</div>
                                        </div>
                                        @else
                                        <div class="text-muted text-center py-3">
                                            <i class="bi bi-envelope fs-4"></i>
                                            <p class="mb-0 mt-2 small">No message has been created yet.</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Tips Card --}}
                                <div class="card border mt-3">
                                    <div class="card-header bg-light">
                                        <strong><i class="bi bi-lightbulb me-1"></i> Writing Tips</strong>
                                    </div>
                                    <div class="card-body">
                                        <ul class="small text-muted mb-0 ps-3">
                                            <li class="mb-2">Keep the message personal and inspiring</li>
                                            <li class="mb-2">Highlight the organization's vision and mission</li>
                                            <li class="mb-2">Include a call to action for stakeholders</li>
                                            <li>Keep paragraphs short for better readability</li>
                                        </ul>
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
                                <i class="bi bi-save me-1"></i> Save Message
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
// ========== CHARACTER COUNTERS ==========
function updateCounters() {
    const title = document.getElementById('title');
    const message = document.getElementById('message');
    const titleCounter = document.getElementById('titleCounter');
    const messageCounter = document.getElementById('messageCounter');
    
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
    
    if (message && messageCounter) {
        const messageLength = message.value.length;
        messageCounter.innerHTML = `${messageLength}/5000`;
        if (messageLength > 5000) {
            messageCounter.classList.add('text-danger');
        } else if (messageLength > 4500) {
            messageCounter.classList.add('text-warning');
            messageCounter.classList.remove('text-danger');
        } else {
            messageCounter.classList.remove('text-danger', 'text-warning');
        }
    }
}

// ========== LIVE COUNTERS ==========
document.getElementById('title')?.addEventListener('input', updateCounters);
document.getElementById('message')?.addEventListener('input', updateCounters);

// ========== RESET BUTTON ==========
document.getElementById('resetBtn')?.addEventListener('click', function() {
    const title = document.getElementById('title');
    const message = document.getElementById('message');
    const originalTitle = "{{ old('title', $message->title ?? '') }}";
    const originalMessage = "{{ old('message', $message->message ?? '') }}";
    
    if (title.value !== originalTitle || message.value !== originalMessage) {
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
                title.value = originalTitle;
                message.value = originalMessage;
                updateCounters();
                Swal.fire('Reset!', 'Form has been reset.', 'success');
            }
        });
    } else {
        Swal.fire({
            icon: 'info',
            title: 'No Changes',
            text: 'No changes to reset.',
            timer: 1500
        });
    }
});

// ========== FORM SUBMISSION ==========
document.getElementById('directorMessageForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const leaderId = document.getElementById('leader_id')?.value;
    const title = document.getElementById('title');
    const message = document.getElementById('message');
    let errors = [];
    
    // Check if director exists
    if (!leaderId) {
        Swal.fire({
            icon: 'error',
            title: 'No Director Found',
            text: 'Please add a leader with position "General Director & Founder" first.',
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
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
    
    // Validate message
    if (!message.value.trim()) {
        errors.push('Message is required');
        message.classList.add('is-invalid');
    } else if (message.value.length < 10) {
        errors.push('Message must be at least 10 characters');
        message.classList.add('is-invalid');
    } else if (message.value.length > 5000) {
        errors.push('Message must be less than 5000 characters');
        message.classList.add('is-invalid');
    } else {
        message.classList.remove('is-invalid');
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
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
    
    // Get CSRF token
    const token = document.querySelector('input[name="_token"]')?.value;
    
    // Prepare form data
    const formData = new FormData(this);
    
    // Submit via AJAX - USE THE CORRECT URL
    fetch('/admin/director-message', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 2500,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message || 'Something went wrong!',
                confirmButtonColor: '#d33'
            });
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'An unexpected error occurred. Please try again.',
            confirmButtonColor: '#d33'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    updateCounters();
});

// ========== SUCCESS/ERROR MESSAGES FROM SESSION ==========
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false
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
/* Responsive Styles */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
    
    .card-header {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .d-flex.justify-content-end {
        flex-direction: column;
    }
    
    .d-flex.justify-content-end .btn {
        width: 100%;
        margin-left: 0 !important;
    }
    
    .image-preview-container img {
        max-height: 200px !important;
    }
}

@media (max-width: 576px) {
    .card-body {
        padding: 1rem;
    }
    
    h4 {
        font-size: 1.25rem;
    }
    
    .form-label {
        font-size: 0.9rem;
    }
    
    .form-text {
        font-size: 0.7rem;
    }
}

@media (min-width: 768px) and (max-width: 991.98px) {
    .col-lg-8, .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* Smooth transitions */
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

.form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.card {
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    display: block;
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

/* Loading spinner */
.spinner-border-sm {
    width: 1rem;
    height: 1rem;
    border-width: 0.2em;
}
</style>

@endsection