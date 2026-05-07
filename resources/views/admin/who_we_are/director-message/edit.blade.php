@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Director Message</h1>
                <p class="page-subtitle">Manage the Director & Founder's message</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="header-title">
                <h3>Director's Message</h3>
                <p>Update the welcome message from the Director</p>
            </div>
        </div>

        <div class="form-card-body">
            <form id="directorMessageForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="leader_id" id="leader_id" value="{{ $director->id ?? '' }}">

                <div class="row g-4">
                    <!-- LEFT COLUMN -->
                    <div class="col-lg-8">
                        <!-- Director Info Card -->
                        @if($director)
                        <div class="info-panel mb-4">
                            <div class="info-panel-header">
                                <i class="fas fa-user-tie"></i>
                                <span>Director Information</span>
                            </div>
                            <div class="info-panel-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <span class="info-label">Name</span>
                                            <span class="info-value">{{ $director->name }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <span class="info-label">Position</span>
                                            <span class="info-value">{{ $director->position }}</span>
                                        </div>
                                    </div>
                                    @if($director->email)
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <span class="info-label">Email</span>
                                            <span class="info-value">{{ $director->email }}</span>
                                        </div>
                                    </div>
                                    @endif
                                    @if($director->phone)
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <span class="info-label">Phone</span>
                                            <span class="info-value">{{ $director->phone }}</span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="alert-warning-custom mb-4">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div>
                                <strong>No Director Found</strong>
                                <p>Please add a leader with position "General Director & Founder" first.</p>
                            </div>
                        </div>
                        @endif

                        <!-- Title Input -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-heading"></i> Title <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="title"
                                   id="title"
                                   value="{{ old('title', $message->title ?? '') }}"
                                   class="form-control"
                                   placeholder="Enter message title (e.g., Message from the Director)">
                            <small class="form-hint">
                                <i class="fas fa-info-circle"></i> This title will be displayed above the director's message.
                            </small>
                            <div class="invalid-feedback" id="title_error"></div>
                        </div>

                        <!-- Title Character Counter -->
                        <div class="char-counter" id="titleCounterWrapper">
                            <span id="titleCounter">0</span>/255 characters
                        </div>

                        <!-- Message Input -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-comment-dots"></i> Message <span class="text-danger">*</span>
                            </label>
                            <textarea name="message"
                                      id="message"
                                      rows="12"
                                      class="form-control"
                                      placeholder="Enter the director's message...">{{ old('message', $message->message ?? '') }}</textarea>
                            <small class="form-hint">
                                <i class="fas fa-info-circle"></i> Minimum 10 characters. You can use HTML formatting for better presentation.
                            </small>
                            <div class="invalid-feedback" id="message_error"></div>
                        </div>

                        <!-- Message Character Counter -->
                        <div class="char-counter" id="messageCounterWrapper">
                            <span id="messageCounter">0</span>/5000 characters
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="col-lg-4">
                        <!-- Director Image Card -->
                        <div class="image-card">
                            <div class="image-card-header">
                                <i class="fas fa-image"></i>
                                <span>Director Image</span>
                            </div>
                            <div class="image-card-body">
                                <div class="image-preview-container">
                                    <img id="imagePreview"
                                         src="{{ $director && $director->image ? asset('uploads/leaders/'.$director->image) : 'https://via.placeholder.com/400x300?text=No+Image' }}"
                                         alt="Director Image">
                                </div>
                                <small class="form-hint text-center d-block mt-2">
                                    <i class="fas fa-info-circle"></i> Director image is managed in the Leaders section.
                                </small>
                            </div>
                        </div>

                        <!-- Information Card -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <i class="fas fa-info-circle"></i>
                                <span>Information</span>
                            </div>
                            <div class="info-card-body">
                                @if($message)
                                <div class="info-row">
                                    <span class="info-label">Created:</span>
                                    <span class="info-value">{{ $message->created_at ? $message->created_at->format('F d, Y H:i') : 'N/A' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Last Updated:</span>
                                    <span class="info-value">{{ $message->updated_at ? $message->updated_at->format('F d, Y H:i') : 'N/A' }}</span>
                                </div>
                                @else
                                <div class="empty-info">
                                    <i class="fas fa-envelope"></i>
                                    <p>No message has been created yet.</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Writing Tips Card -->
                        <div class="tips-card">
                            <div class="tips-card-header">
                                <i class="fas fa-lightbulb"></i>
                                <span>Writing Tips</span>
                            </div>
                            <div class="tips-card-body">
                                <ul>
                                    <li>Keep the message personal and inspiring</li>
                                    <li>Highlight the organization's vision and mission</li>
                                    <li>Include a call to action for stakeholders</li>
                                    <li>Keep paragraphs short for better readability</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <button type="button" class="btn-cancel" id="resetBtn">
                        <i class="fas fa-undo-alt"></i> Reset
                    </button>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save"></i> Save Message
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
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
    margin-bottom: 20px;
}

.char-counter.text-warning {
    color: #e0a800;
}

.char-counter.text-danger {
    color: #dc3545;
}

/* Info Panel */
.info-panel {
    background: #f8fafc;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.info-panel-header {
    background: #f1f5f9;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.info-panel-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.info-panel-header span {
    font-weight: 600;
    color: #0f172a;
}

.info-panel-body {
    padding: 20px;
}

.info-item {
    margin-bottom: 15px;
}

.info-item:last-child {
    margin-bottom: 0;
}

.info-label {
    font-size: 0.7rem;
    color: #64748b;
    display: block;
    margin-bottom: 3px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 0.9rem;
    font-weight: 500;
    color: #0f172a;
}

/* Alert Warning */
.alert-warning-custom {
    background: #fef3c7;
    border-left: 4px solid #f59e0b;
    border-radius: 16px;
    padding: 15px 20px;
    display: flex;
    gap: 12px;
    align-items: flex-start;
}

.alert-warning-custom i {
    font-size: 1.2rem;
    color: #f59e0b;
    margin-top: 2px;
}

.alert-warning-custom strong {
    display: block;
    color: #78350f;
    margin-bottom: 4px;
}

.alert-warning-custom p {
    margin: 0;
    font-size: 0.8rem;
    color: #78350f;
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
}

.image-preview-container img {
    width: 100%;
    max-height: 220px;
    object-fit: cover;
    display: block;
}

/* Info Card */
.info-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
    margin-bottom: 25px;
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
    padding: 20px;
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

.empty-info {
    text-align: center;
    padding: 20px;
}

.empty-info i {
    font-size: 2rem;
    color: #cbd5e1;
    margin-bottom: 10px;
}

.empty-info p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.8rem;
}

/* Tips Card */
.tips-card {
    background: linear-gradient(135deg, #fef9e6, #fffef5);
    border-radius: 20px;
    border: 1px solid #fef3c7;
    overflow: hidden;
}

.tips-card-header {
    background: #fef3c7;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #fde68a;
}

.tips-card-header i {
    font-size: 1rem;
    color: #f59e0b;
}

.tips-card-header span {
    font-weight: 600;
    color: #78350f;
}

.tips-card-body {
    padding: 20px;
}

.tips-card-body ul {
    margin: 0;
    padding-left: 20px;
}

.tips-card-body li {
    font-size: 0.8rem;
    color: #78350f;
    margin-bottom: 8px;
}

.tips-card-body li:last-child {
    margin-bottom: 0;
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 35px;
    padding-top: 25px;
    border-top: 1px solid #eef2f6;
    flex-wrap: wrap;
}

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
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .form-card-body {
        padding: 20px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn-cancel, .btn-submit {
        width: 100%;
        justify-content: center;
    }
    
    .info-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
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
    
    .image-preview-container img {
        max-height: 180px;
    }
    
    .tips-card-body ul {
        padding-left: 15px;
    }
    
    .tips-card-body li {
        font-size: 0.75rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ========== CHARACTER COUNTERS ==========
function updateCounters() {
    const title = document.getElementById('title');
    const message = document.getElementById('message');
    const titleCounter = document.getElementById('titleCounter');
    const messageCounter = document.getElementById('messageCounter');
    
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
    
    if (message && messageCounter) {
        const messageLength = message.value.length;
        messageCounter.innerHTML = messageLength;
        const messageWrapper = document.getElementById('messageCounterWrapper');
        if (messageLength > 5000) {
            messageWrapper.classList.add('text-danger');
            messageWrapper.classList.remove('text-warning');
        } else if (messageLength > 4500) {
            messageWrapper.classList.add('text-warning');
            messageWrapper.classList.remove('text-danger');
        } else {
            messageWrapper.classList.remove('text-danger', 'text-warning');
        }
    }
}

// ========== LIVE COUNTERS ==========
document.getElementById('title')?.addEventListener('input', updateCounters);
document.getElementById('message')?.addEventListener('input', updateCounters);

// ========== CLEAR ERRORS ==========
function clearErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
}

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
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, reset',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                title.value = originalTitle;
                message.value = originalMessage;
                updateCounters();
                clearErrors();
                Swal.fire('Reset!', 'Form has been reset.', 'success');
            }
        });
    } else {
        Swal.fire({
            icon: 'info',
            title: 'No Changes',
            text: 'No changes to reset.',
            timer: 1500,
            showConfirmButton: false
        });
    }
});

// ========== FORM SUBMISSION ==========
document.getElementById('directorMessageForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    clearErrors();
    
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
            confirmButtonColor: '#0d6efd'
        });
        return;
    }
    
    // Validate title
    if (!title.value.trim()) {
        errors.push('Title is required');
        title.classList.add('is-invalid');
        document.getElementById('title_error').textContent = 'Title is required';
    } else if (title.value.length < 3) {
        errors.push('Title must be at least 3 characters');
        title.classList.add('is-invalid');
        document.getElementById('title_error').textContent = 'Title must be at least 3 characters';
    } else if (title.value.length > 255) {
        errors.push('Title must be less than 255 characters');
        title.classList.add('is-invalid');
        document.getElementById('title_error').textContent = 'Title must be less than 255 characters';
    } else {
        title.classList.remove('is-invalid');
    }
    
    // Validate message
    if (!message.value.trim()) {
        errors.push('Message is required');
        message.classList.add('is-invalid');
        document.getElementById('message_error').textContent = 'Message is required';
    } else if (message.value.length < 10) {
        errors.push('Message must be at least 10 characters');
        message.classList.add('is-invalid');
        document.getElementById('message_error').textContent = 'Message must be at least 10 characters';
    } else if (message.value.length > 5000) {
        errors.push('Message must be less than 5000 characters');
        message.classList.add('is-invalid');
        document.getElementById('message_error').textContent = 'Message must be less than 5000 characters';
    } else {
        message.classList.remove('is-invalid');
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
    
    // Show loading state
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
    
    const formData = new FormData(this);
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    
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
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message || 'Something went wrong!',
                confirmButtonColor: '#dc3545'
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
            confirmButtonColor: '#dc3545'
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
        showConfirmButton: false,
        background: 'white',
        customClass: { popup: 'rounded-3' }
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