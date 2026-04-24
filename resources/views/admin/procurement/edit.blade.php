@extends('admin.dashboard')

@section('content')
{{-- Advanced Styling for Edit Procurement Page --}}
<style>
    :root {
        --admin-primary: #2c7da0;
        --admin-primary-light: #e9f2f5;
        --admin-success: #10b981;
        --admin-danger: #ef4444;
        --admin-warning: #f59e0b;
        --admin-gray: #64748b;
        --admin-border: #e2e8f0;
        --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
    }

    .form-card {
        border-radius: 1.25rem;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        background: white;
    }

    .form-card .card-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--admin-border);
        padding: 1.25rem 1.5rem;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        color: #1e293b;
    }

    .form-control, .form-select {
        border-radius: 0.75rem;
        border: 1px solid var(--admin-border);
        padding: 0.7rem 1rem;
        transition: all 0.2s ease;
        font-size: 0.9rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--admin-primary);
        box-shadow: 0 0 0 3px rgba(44, 125, 160, 0.1);
        outline: none;
    }

    .form-control.is-invalid, .form-select.is-invalid {
        border-color: var(--admin-danger);
        background-image: none;
    }

    .invalid-feedback {
        font-size: 0.75rem;
        margin-top: 0.35rem;
        color: var(--admin-danger);
    }

    .btn-primary-custom {
        background: linear-gradient(95deg, var(--admin-primary) 0%, #1f6392 100%);
        border: none;
        border-radius: 60px;
        padding: 0.7rem 1.8rem;
        font-weight: 600;
        transition: all 0.25s ease;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -8px rgba(44, 125, 160, 0.4);
        background: linear-gradient(95deg, #246e8f 0%, #1a546d 100%);
    }

    .btn-secondary-custom {
        border-radius: 60px;
        padding: 0.7rem 1.8rem;
        background: white;
        border: 1px solid var(--admin-border);
        color: var(--admin-gray);
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-secondary-custom:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #1e293b;
    }

    .required-star {
        color: var(--admin-danger);
        margin-left: 2px;
    }

    .info-hint {
        font-size: 0.7rem;
        color: var(--admin-gray);
        margin-top: 0.3rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .field-icon {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--admin-gray);
        font-size: 1rem;
        pointer-events: none;
    }

    .input-group-icon {
        position: relative;
    }

    .input-group-icon .form-control {
        padding-right: 2.5rem;
    }

    .status-badge-preview {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.25rem 0.85rem;
        border-radius: 40px;
        font-size: 0.7rem;
        font-weight: 500;
        background: #f1f5f9;
        color: #475569;
    }

    @media (max-width: 768px) {
        .form-card .card-header h5 {
            font-size: 1.1rem;
        }
        .btn-primary-custom, .btn-secondary-custom {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        .form-card .card-body {
            padding: 1.25rem;
        }
    }
</style>

<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-9">
            <div class="form-card">
                <div class="card-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-pencil-square fs-5" style="color: var(--admin-primary);"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Edit Procurement Request</h5>
                            <p class="text-muted small mb-0 mt-1">Update the details of this procurement opportunity</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4 p-lg-5">
                    <form action="{{ route('admin.procurement.update', $procurement) }}" method="POST" id="procurementForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4">
                            {{-- Title Field --}}
                            <div class="col-md-8">
                                <label class="form-label">
                                    Title <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <input type="text" name="title" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           value="{{ old('title', $procurement->title) }}" 
                                           placeholder="e.g., Supply of Medical Equipment 2024"
                                           required>
                                    <i class="bi bi-file-text field-icon"></i>
                                </div>
                                <div class="info-hint">
                                    <i class="bi bi-info-circle-fill"></i> Clear, descriptive title for the procurement
                                </div>
                                @error('title')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            {{-- Category Field --}}
                            <div class="col-md-4">
                                <label class="form-label">
                                    Category <span class="required-star">*</span>
                                </label>
                                <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                    <option value="medicine" {{ old('category', $procurement->category) == 'medicine' ? 'selected' : '' }}>💊 Medicine</option>
                                    <option value="books" {{ old('category', $procurement->category) == 'books' ? 'selected' : '' }}>📚 Books</option>
                                    <option value="equipment" {{ old('category', $procurement->category) == 'equipment' ? 'selected' : '' }}>⚙️ Equipment</option>
                                    <option value="food" {{ old('category', $procurement->category) == 'food' ? 'selected' : '' }}>🍎 Food & Supplies</option>
                                    <option value="furniture" {{ old('category', $procurement->category) == 'furniture' ? 'selected' : '' }}>🪑 Furniture</option>
                                    <option value="other" {{ old('category', $procurement->category) == 'other' ? 'selected' : '' }}>📦 Other</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            {{-- Description Field --}}
                            <div class="col-12">
                                <label class="form-label">
                                    Description <span class="required-star">*</span>
                                </label>
                                <textarea name="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          rows="4" 
                                          placeholder="Provide detailed description of the required item, specifications, quality standards, etc." 
                                          required>{{ old('description', $procurement->description) }}</textarea>
                                <div class="info-hint">
                                    <i class="bi bi-chat-text-fill"></i> Detailed description helps vendors understand requirements better
                                </div>
                                @error('description')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            {{-- Quantity Required --}}
                            <div class="col-md-3">
                                <label class="form-label">
                                    Quantity Required <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <input type="number" name="quantity_required" 
                                           class="form-control @error('quantity_required') is-invalid @enderror" 
                                           value="{{ old('quantity_required', $procurement->quantity_required) }}" 
                                           placeholder="100"
                                           min="1"
                                           required>
                                    <i class="bi bi-hash field-icon"></i>
                                </div>
                                @error('quantity_required')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            {{-- Unit --}}
                            <div class="col-md-3">
                                <label class="form-label">Unit</label>
                                <select name="unit" class="form-select">
                                    <option value="piece" {{ old('unit', $procurement->unit) == 'piece' ? 'selected' : '' }}>Piece</option>
                                    <option value="kg" {{ old('unit', $procurement->unit) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                    <option value="box" {{ old('unit', $procurement->unit) == 'box' ? 'selected' : '' }}>Box</option>
                                    <option value="liter" {{ old('unit', $procurement->unit) == 'liter' ? 'selected' : '' }}>Liter</option>
                                    <option value="set" {{ old('unit', $procurement->unit) == 'set' ? 'selected' : '' }}>Set</option>
                                </select>
                            </div>
                            
                            {{-- Estimated Budget --}}
                            <div class="col-md-3">
                                <label class="form-label">Estimated Budget (USD)</label>
                                <div class="input-group-icon">
                                    <input type="number" step="0.01" name="estimated_budget" 
                                           class="form-control @error('estimated_budget') is-invalid @enderror" 
                                           value="{{ old('estimated_budget', $procurement->estimated_budget) }}" 
                                           placeholder="0.00"
                                           min="0">
                                    <i class="bi bi-currency-dollar field-icon"></i>
                                </div>
                                <div class="info-hint">
                                    <i class="bi bi-graph-up"></i> Optional - helps vendors plan their proposals
                                </div>
                                @error('estimated_budget')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            {{-- Deadline --}}
                            <div class="col-md-3">
                                <label class="form-label">
                                    Deadline <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <input type="date" name="deadline" 
                                           class="form-control @error('deadline') is-invalid @enderror" 
                                           value="{{ old('deadline', $procurement->deadline->format('Y-m-d')) }}"
                                           min="{{ date('Y-m-d') }}"
                                           required>
                                    <i class="bi bi-calendar-event-fill field-icon"></i>
                                </div>
                                <div class="info-hint">
                                    <i class="bi bi-clock-fill"></i> Submission deadline for proposals
                                </div>
                                @error('deadline')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            {{-- Status --}}
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="draft" {{ old('status', $procurement->status) == 'draft' ? 'selected' : '' }}>
                                        📝 Draft (Not visible to public)
                                    </option>
                                    <option value="published" {{ old('status', $procurement->status) == 'published' ? 'selected' : '' }}>
                                        🌍 Published (Visible for proposals)
                                    </option>
                                    <option value="cancelled" {{ old('status', $procurement->status) == 'cancelled' ? 'selected' : '' }}>
                                        🚫 Cancelled (No longer active)
                                    </option>
                                </select>
                                <div class="info-hint">
                                    <i class="bi bi-eye-slash-fill"></i> Changing status affects public visibility
                                </div>
                            </div>
                            
                            {{-- Info Alert for Existing Proposals --}}
                            @if($procurement->proposals_count > 0)
                            <div class="col-12">
                                <div class="alert alert-warning rounded-3 d-flex align-items-center gap-2" style="background: #fef3c7; border: none; color: #92400e;">
                                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                                    <div>
                                        <strong>Note:</strong> This procurement has {{ $procurement->proposals_count }} proposal(s). Changing details may affect existing submissions.
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        {{-- Form Actions --}}
                        <div class="mt-5 pt-3 d-flex flex-wrap gap-3 justify-content-start">
                            <button type="submit" class="btn btn-primary-custom text-white" id="submitBtn">
                                <i class="bi bi-save2 me-2"></i> Update Request
                            </button>
                            <a href="{{ route('admin.procurement.index') }}" class="btn btn-secondary-custom">
                                <i class="bi bi-arrow-left me-2"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('procurementForm');
    const submitBtn = document.getElementById('submitBtn');
    
    // Real-time validation feedback - clear errors on input
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
                const feedback = this.nextElementSibling;
                if (feedback && feedback.classList && feedback.classList.contains('invalid-feedback')) {
                    feedback.style.display = 'none';
                }
            }
        });
    });
    
    // Form submission with SweetAlert validation
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Clear previous inline errors
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            if (el.style) el.style.display = 'none';
        });
        
        // Collect form data
        const formData = new FormData(form);
        const formObject = {};
        formData.forEach((value, key) => { formObject[key] = value; });
        
        // Validate required fields
        const errors = {};
        
        if (!formObject.title || formObject.title.trim() === '') {
            errors.title = 'Title is required.';
        } else if (formObject.title.length > 255) {
            errors.title = 'Title must not exceed 255 characters.';
        }
        
        if (!formObject.description || formObject.description.trim() === '') {
            errors.description = 'Description is required.';
        }
        
        if (!formObject.category) {
            errors.category = 'Please select a category.';
        }
        
        if (!formObject.quantity_required || parseInt(formObject.quantity_required) < 1) {
            errors.quantity_required = 'Quantity required must be at least 1.';
        }
        
        if (!formObject.deadline) {
            errors.deadline = 'Deadline is required.';
        } else {
            const selectedDate = new Date(formObject.deadline);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            if (selectedDate < today) {
                errors.deadline = 'Deadline cannot be in the past.';
            }
        }
        
        if (formObject.estimated_budget && parseFloat(formObject.estimated_budget) < 0) {
            errors.estimated_budget = 'Estimated budget cannot be negative.';
        }
        
        // Display errors via SweetAlert
        if (Object.keys(errors).length > 0) {
            let errorMessage = '';
            for (const [field, message] of Object.entries(errors)) {
                errorMessage += `• ${message}\n`;
                // Highlight the field
                const fieldEl = document.querySelector(`[name="${field}"]`);
                if (fieldEl) {
                    fieldEl.classList.add('is-invalid');
                    let feedback = fieldEl.nextElementSibling;
                    if (feedback && feedback.classList && feedback.classList.contains('invalid-feedback')) {
                        feedback.innerHTML = message;
                        feedback.style.display = 'block';
                    } else {
                        const div = document.createElement('div');
                        div.className = 'invalid-feedback d-block';
                        div.innerHTML = message;
                        if (fieldEl.parentNode.classList.contains('input-group-icon')) {
                            fieldEl.parentNode.parentNode.insertBefore(div, fieldEl.parentNode.nextSibling);
                        } else {
                            fieldEl.parentNode.insertBefore(div, fieldEl.nextSibling);
                        }
                    }
                }
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Validation Failed',
                html: `Please fix the following errors:<br><br><pre style="text-align:left; font-size:0.85rem; background:#f1f5f9; padding:0.75rem; border-radius:0.5rem;">${errorMessage}</pre>`,
                confirmButtonColor: '#2c7da0',
                confirmButtonText: 'OK',
                background: '#fff',
                customClass: {
                    popup: 'rounded-4'
                }
            });
            return;
        }
        
        // Show confirmation dialog before updating
        Swal.fire({
            title: 'Update Procurement Request?',
            text: 'Are you sure you want to save these changes?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2c7da0',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Update it!',
            cancelButtonText: 'Cancel',
            background: '#fff',
            customClass: {
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Disable button to prevent double submission
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Updating...';
                
                // Submit the form via AJAX
                const xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                
                // Handle form data with PUT method override
                const submitData = new FormData(form);
                submitData.append('_method', 'PUT');
                
                xhr.onload = function() {
                    if (xhr.status === 200 || xhr.status === 302) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated!',
                                    text: response.message || 'Procurement request updated successfully!',
                                    confirmButtonColor: '#2c7da0',
                                    timer: 2000,
                                    showConfirmButton: true
                                }).then(() => {
                                    window.location.href = response.redirect || '{{ route("admin.procurement.index") }}';
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message || 'Something went wrong. Please try again.',
                                    confirmButtonColor: '#2c7da0'
                                });
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = '<i class="bi bi-save2 me-2"></i> Update Request';
                            }
                        } catch (e) {
                            // If response is HTML redirect or not JSON, submit normally
                            form.submit();
                        }
                    } else {
                        // Fallback to normal submission
                        form.submit();
                    }
                };
                
                xhr.onerror = function() {
                    // Fallback to normal submission
                    form.submit();
                };
                
                xhr.send(submitData);
            }
        });
    });
    
    // Display existing validation errors from server (if any) using SweetAlert
    @if($errors->any())
        let serverErrors = [];
        @foreach($errors->all() as $error)
            serverErrors.push('• {{ addslashes($error) }}');
        @endforeach
        
        Swal.fire({
            icon: 'error',
            title: 'Validation Failed',
            html: `Please fix the following errors:<br><br><pre style="text-align:left; font-size:0.85rem; background:#f1f5f9; padding:0.75rem; border-radius:0.5rem;">${serverErrors.join('<br>')}</pre>`,
            confirmButtonColor: '#2c7da0',
            confirmButtonText: 'OK',
            background: '#fff',
            customClass: {
                popup: 'rounded-4'
            }
        });
    @endif
    
    // Deadline date picker: prevent past dates
    const deadlineInput = document.querySelector('input[name="deadline"]');
    if (deadlineInput) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const todayStr = today.toISOString().split('T')[0];
        if (deadlineInput.value < todayStr) {
            // If current deadline is in the past, show warning but don't block
            const warningDiv = document.createElement('div');
            warningDiv.className = 'alert alert-warning small mt-2 rounded-3 d-flex align-items-center gap-2';
            warningDiv.style.background = '#fef3c7';
            warningDiv.style.border = 'none';
            warningDiv.style.padding = '0.5rem 0.75rem';
            warningDiv.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> Current deadline is in the past. Consider updating it.';
            deadlineInput.parentNode.insertBefore(warningDiv, deadlineInput.nextSibling);
        }
    }
});
</script>
@endsection