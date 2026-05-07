@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Edit Procurement Request</h1>
                <p class="page-subtitle">Update the details of this tender opportunity</p>
            </div>
            <a href="{{ route('admin.procurement.index') }}" class="btn-secondary-custom">
                <i class="fas fa-arrow-left"></i>
                <span>Back to List</span>
            </a>
        </div>
    </div>

    <!-- Success/Error Alerts -->
    @if(session('success'))
        <div class="alert alert-success-custom mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger-custom mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    <!-- Main Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-pencil-alt"></i>
            </div>
            <div class="header-title">
                <h3>Edit Procurement Details</h3>
                <p>Update the information for this tender opportunity</p>
            </div>
            <div class="header-right">
                <span class="required-badge"><i class="fas fa-asterisk"></i> Required fields</span>
            </div>
        </div>
        
        <div class="form-card-body">
            <form action="{{ route('admin.procurement.update', $procurement) }}" method="POST" id="procurementForm">
                @csrf
                @method('PUT')
                
                <div class="row g-5">
                    <!-- LEFT COLUMN -->
                    <div class="col-lg-8">
                        <!-- Title Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-file-alt"></i> Title <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper">
                                <input type="text" name="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title', $procurement->title) }}" 
                                       placeholder="e.g., Supply of Medical Equipment 2024"
                                       required>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i> Clear, descriptive title for the procurement
                            </div>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Character Counter for Title -->
                        <div class="char-counter" id="titleCounterWrapper">
                            <span id="titleCounter">{{ strlen(old('title', $procurement->title)) }}</span>/255 characters
                        </div>

                        <!-- Category & Quantity Row -->
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-tag"></i> Category <span class="text-danger">*</span>
                                    </label>
                                    <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                                        <option value="medicine" {{ old('category', $procurement->category) == 'medicine' ? 'selected' : '' }}>💊 Medicine</option>
                                        <option value="books" {{ old('category', $procurement->category) == 'books' ? 'selected' : '' }}>📚 Books</option>
                                        <option value="equipment" {{ old('category', $procurement->category) == 'equipment' ? 'selected' : '' }}>⚙️ Equipment</option>
                                        <option value="food" {{ old('category', $procurement->category) == 'food' ? 'selected' : '' }}>🍎 Food & Supplies</option>
                                        <option value="furniture" {{ old('category', $procurement->category) == 'furniture' ? 'selected' : '' }}>🪑 Furniture</option>
                                        <option value="other" {{ old('category', $procurement->category) == 'other' ? 'selected' : '' }}>📦 Other</option>
                                    </select>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-cubes"></i> Quantity Required <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="quantity_required" 
                                           class="form-control @error('quantity_required') is-invalid @enderror" 
                                           value="{{ old('quantity_required', $procurement->quantity_required) }}" 
                                           placeholder="100"
                                           min="1"
                                           required>
                                    @error('quantity_required')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-balance-scale"></i> Unit <span class="text-danger">*</span>
                                    </label>
                                    <select name="unit" class="form-control @error('unit') is-invalid @enderror" required>
                                        <option value="piece" {{ old('unit', $procurement->unit) == 'piece' ? 'selected' : '' }}>Piece</option>
                                        <option value="kg" {{ old('unit', $procurement->unit) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                        <option value="box" {{ old('unit', $procurement->unit) == 'box' ? 'selected' : '' }}>Box</option>
                                        <option value="liter" {{ old('unit', $procurement->unit) == 'liter' ? 'selected' : '' }}>Liter</option>
                                        <option value="set" {{ old('unit', $procurement->unit) == 'set' ? 'selected' : '' }}>Set</option>
                                    </select>
                                    @error('unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Budget & Deadline Row -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-dollar-sign"></i> Estimated Budget (USD)
                                    </label>
                                    <input type="number" step="0.01" name="estimated_budget" 
                                           class="form-control @error('estimated_budget') is-invalid @enderror" 
                                           value="{{ old('estimated_budget', $procurement->estimated_budget) }}" 
                                           placeholder="0.00"
                                           min="0">
                                    <div class="form-hint">
                                        <i class="fas fa-chart-line"></i> Optional - helps vendors plan their proposals
                                    </div>
                                    @error('estimated_budget')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt"></i> Submission Deadline <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="deadline" 
                                           class="form-control @error('deadline') is-invalid @enderror" 
                                           value="{{ old('deadline', $procurement->deadline instanceof \Carbon\Carbon ? $procurement->deadline->format('Y-m-d') : $procurement->deadline) }}"
                                           min="{{ date('Y-m-d') }}"
                                           required>
                                    <div class="form-hint">
                                        <i class="fas fa-clock"></i> Submission deadline for proposals
                                    </div>
                                    @error('deadline')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Description Field -->
                        <div class="form-group mt-4">
                            <label class="form-label">
                                <i class="fas fa-align-left"></i> Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="8" 
                                      placeholder="Provide detailed description of the required item, specifications, quality standards, etc." 
                                      required>{{ old('description', $procurement->description) }}</textarea>
                            <div class="form-hint">
                                <i class="fas fa-chat-text"></i> Detailed description helps vendors understand requirements better. Minimum 50 characters.
                            </div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description Character Counter -->
                        <div class="char-counter" id="descCounterWrapper">
                            <span id="descCounter">{{ strlen(old('description', $procurement->description)) }}</span>/5000 characters
                        </div>

                        <!-- Status Switch -->
                        <div class="status-switch">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       value="published" 
                                       id="statusSwitch"
                                       {{ old('status', $procurement->status) == 'published' ? 'checked' : '' }}>
                                <label class="form-check-label" for="statusSwitch">
                                    <i class="fas fa-globe"></i> Published (Visible for proposals)
                                </label>
                            </div>
                            <small class="form-hint">When published, this tender will be visible to vendors. Draft items are only visible to admins.</small>
                            <input type="hidden" name="status" value="{{ old('status', $procurement->status) == 'published' ? 'published' : 'draft' }}" id="statusHidden">
                            
                            @if($procurement->status == 'cancelled')
                                <div class="alert alert-warning-custom mt-3">
                                    <i class="fas fa-exclamation-triangle"></i> This procurement is currently cancelled. Change status to draft or published to reactivate.
                                </div>
                            @endif
                        </div>

                        <!-- Info Alert for Existing Proposals -->
                        @if($procurement->proposals_count > 0)
                        <div class="alert alert-warning-custom mt-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Note:</strong> This procurement has {{ $procurement->proposals_count }} proposal(s). Changing details may affect existing submissions.
                        </div>
                        @endif
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="col-lg-4">
                        <!-- Status Information Card -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <i class="fas fa-chart-line"></i>
                                <span>Current Status</span>
                            </div>
                            <div class="info-card-body">
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-tag me-1"></i> Current Status:</span>
                                    <span class="info-value">
                                        <span class="status-badge {{ $procurement->status }}">
                                            @if($procurement->status == 'published')
                                                <i class="fas fa-check-circle"></i> Published
                                            @elseif($procurement->status == 'draft')
                                                <i class="fas fa-pencil-alt"></i> Draft
                                            @else
                                                <i class="fas fa-ban"></i> Cancelled
                                            @endif
                                        </span>
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-calendar-plus me-1"></i> Created:</span>
                                    <span class="info-value">{{ $procurement->created_at ? $procurement->created_at->format('F d, Y H:i') : 'N/A' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-edit me-1"></i> Last Updated:</span>
                                    <span class="info-value">{{ $procurement->updated_at ? $procurement->updated_at->format('F d, Y H:i') : 'N/A' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-envelope me-1"></i> Proposals Received:</span>
                                    <span class="info-value">{{ $procurement->proposals_count ?? 0 }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Guidelines Card -->
                        <div class="info-card mt-4">
                            <div class="info-card-header">
                                <i class="fas fa-lightbulb"></i>
                                <span>Best Practices</span>
                            </div>
                            <div class="info-card-body">
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-check-circle text-success me-1"></i> Tip 1:</span>
                                    <span class="info-value">Use a clear, specific title</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-check-circle text-success me-1"></i> Tip 2:</span>
                                    <span class="info-value">Include technical specifications</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-check-circle text-success me-1"></i> Tip 3:</span>
                                    <span class="info-value">Set a realistic deadline</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-check-circle text-success me-1"></i> Tip 4:</span>
                                    <span class="info-value">Mention delivery terms</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-check-circle text-success me-1"></i> Tip 5:</span>
                                    <span class="info-value">Add quality requirements</span>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Card -->
                        <div class="preview-card mt-4">
                            <div class="preview-card-header">
                                <i class="fas fa-eye"></i>
                                <span>Live Preview</span>
                            </div>
                            <div class="preview-card-body">
                                <div class="preview-content">
                                    <div class="preview-placeholder" id="previewTitle">
                                        <i class="fas fa-file-alt"></i>
                                        <span>{{ Str::limit($procurement->title, 60) }}</span>
                                    </div>
                                    <div class="preview-badge" id="previewStatus">
                                        <span class="status-badge {{ $procurement->status }}">
                                            @if($procurement->status == 'published') Published @elseif($procurement->status == 'draft') Draft @else Cancelled @endif
                                        </span>
                                    </div>
                                    <div class="preview-meta">
                                        <small><i class="fas fa-tag"></i> <span id="previewCategory">{{ ucfirst($procurement->category) }}</span></small>
                                        <small><i class="fas fa-cubes"></i> <span id="previewQuantity">{{ $procurement->quantity_required }}</span> <span id="previewUnit">{{ $procurement->unit }}</span></small>
                                    </div>
                                </div>
                                <div class="form-hint mt-2">
                                    <i class="fas fa-sync-alt"></i> Updates as you type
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
                        <i class="fas fa-save"></i> Update Request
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

* {
    font-family: 'Inter', sans-serif;
}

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

.btn-secondary-custom {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-secondary-custom:hover {
    background: #e2e8f0;
    color: #475569;
    transform: translateX(-2px);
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

.header-right {
    margin-left: auto;
}

.required-badge {
    background: rgba(255, 255, 255, 0.15);
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.7rem;
    color: #94a3b8;
}

.required-badge i {
    font-size: 0.6rem;
    color: #ffc107;
    margin-right: 4px;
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

textarea.form-control {
    resize: vertical;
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

.form-hint i {
    margin-right: 3px;
}

/* Character Counter */
.char-counter {
    text-align: right;
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: -12px;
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

/* Alert Custom */
.alert-success-custom {
    background: #f0fdf4;
    border-left: 4px solid #22c55e;
    border-radius: 16px;
    padding: 15px 20px;
    color: #166534;
    position: relative;
}

.alert-danger-custom {
    background: #fef2f2;
    border-left: 4px solid #ef4444;
    border-radius: 16px;
    padding: 15px 20px;
    color: #991b1b;
    position: relative;
}

.alert-danger-custom ul {
    margin-left: 20px;
    margin-bottom: 0;
}

.alert-warning-custom {
    background: #fffbeb;
    border-left: 4px solid #f59e0b;
    border-radius: 16px;
    padding: 15px 20px;
    color: #92400e;
    font-size: 0.8rem;
}

.btn-close-custom {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    opacity: 0.6;
}

.btn-close-custom:hover {
    opacity: 1;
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
    padding: 10px 0;
    border-bottom: 1px solid #eef2f6;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    font-size: 0.75rem;
    color: #64748b;
}

.info-label i {
    font-size: 0.7rem;
}

.info-value {
    font-size: 0.8rem;
    font-weight: 500;
    color: #0f172a;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-badge.published {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.status-badge.draft {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.status-badge.cancelled {
    background: rgba(239, 68, 68, 0.1);
    color: #dc3545;
}

/* Preview Card */
.preview-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.preview-card-header {
    background: #f8fafc;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.preview-card-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.preview-card-header span {
    font-weight: 600;
    color: #0f172a;
}

.preview-card-body {
    padding: 20px;
}

.preview-content {
    background: #f8fafc;
    border-radius: 16px;
    padding: 15px;
    border: 1px solid #eef2f6;
}

.preview-placeholder {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.8rem;
    margin-bottom: 12px;
}

.preview-placeholder i {
    font-size: 1rem;
    color: #0d6efd;
}

.preview-placeholder span {
    color: #0f172a;
    font-weight: 500;
}

.preview-badge {
    margin-bottom: 12px;
}

.preview-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    color: #94a3b8;
    border-top: 1px solid #eef2f6;
    padding-top: 10px;
    margin-top: 5px;
}

.preview-meta i {
    margin-right: 3px;
}

/* Danger Card */
.danger-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #fecaca;
    overflow: hidden;
}

.danger-card-header {
    background: #fef2f2;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #fecaca;
}

.danger-card-header i {
    font-size: 1rem;
    color: #dc3545;
}

.danger-card-header span {
    font-weight: 600;
    color: #991b1b;
}

.danger-card-body {
    padding: 20px;
}

.btn-danger-zone {
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid #fecaca;
    padding: 10px 20px;
    border-radius: 50px;
    color: #dc3545;
    font-weight: 600;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-danger-zone:hover:not(:disabled) {
    background: #dc3545;
    color: white;
    border-color: #dc3545;
}

.btn-danger-zone:disabled {
    opacity: 0.5;
    cursor: not-allowed;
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

.btn-submit:disabled {
    opacity: 0.7;
    transform: none;
    cursor: not-allowed;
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
    
    .header-right {
        margin-left: 0;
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
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('procurementForm');
    const submitBtn = document.getElementById('submitBtn');
    const statusCheckbox = document.getElementById('statusSwitch');
    const statusHidden = document.getElementById('statusHidden');
    let isSubmitting = false;

    // Elements for live preview
    const titleInput = document.querySelector('input[name="title"]');
    const categorySelect = document.querySelector('select[name="category"]');
    const quantityInput = document.querySelector('input[name="quantity_required"]');
    const unitSelect = document.querySelector('select[name="unit"]');
    const previewTitle = document.getElementById('previewTitle');
    const previewCategory = document.getElementById('previewCategory');
    const previewQuantity = document.getElementById('previewQuantity');
    const previewUnit = document.getElementById('previewUnit');
    const previewStatusBadge = document.querySelector('#previewStatus .status-badge');
    const previewStatusContainer = document.getElementById('previewStatus');

    // Update hidden status field and preview
    function updateStatusPreview() {
        if (statusCheckbox && statusHidden) {
            if (statusCheckbox.checked) {
                statusHidden.value = 'published';
                if (previewStatusBadge) {
                    previewStatusBadge.className = 'status-badge published';
                    previewStatusBadge.innerHTML = '<i class="fas fa-check-circle"></i> Published';
                }
            } else {
                statusHidden.value = 'draft';
                if (previewStatusBadge) {
                    previewStatusBadge.className = 'status-badge draft';
                    previewStatusBadge.innerHTML = '<i class="fas fa-pencil-alt"></i> Draft';
                }
            }
        }
    }

    if (statusCheckbox) {
        statusCheckbox.addEventListener('change', updateStatusPreview);
    }

    // Live preview update functions
    function updatePreview() {
        // Update title preview
        if (titleInput && previewTitle) {
            const titleText = titleInput.value.trim();
            if (titleText) {
                previewTitle.innerHTML = `<i class="fas fa-file-alt"></i><span style="color: #0f172a; font-weight: 500;">${escapeHtml(titleText.substring(0, 60))}${titleText.length > 60 ? '...' : ''}</span>`;
            } else {
                previewTitle.innerHTML = `<i class="fas fa-file-alt"></i><span style="color: #94a3b8;">Your procurement title will appear here</span>`;
            }
        }
        
        // Update category preview
        if (categorySelect && previewCategory) {
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            if (selectedOption && selectedOption.value) {
                let categoryText = selectedOption.text.replace(/[💊📚⚙️🍎🪑📦]/g, '').trim();
                previewCategory.textContent = categoryText.charAt(0).toUpperCase() + categoryText.slice(1);
            } else {
                previewCategory.textContent = 'Category';
            }
        }
        
        // Update quantity and unit preview
        if (quantityInput && previewQuantity) {
            const qty = quantityInput.value;
            previewQuantity.textContent = qty && qty > 0 ? qty : '0';
        }
        
        if (unitSelect && previewUnit) {
            const selectedUnit = unitSelect.options[unitSelect.selectedIndex];
            if (selectedUnit && selectedUnit.value) {
                previewUnit.textContent = selectedUnit.text;
            } else {
                previewUnit.textContent = 'units';
            }
        }
    }
    
    // Helper to escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Attach event listeners for live preview
    if (titleInput) titleInput.addEventListener('input', updatePreview);
    if (categorySelect) categorySelect.addEventListener('change', updatePreview);
    if (quantityInput) quantityInput.addEventListener('input', updatePreview);
    if (unitSelect) unitSelect.addEventListener('change', updatePreview);
    
    // Initial preview
    updatePreview();
    updateStatusPreview();

    // Character counters
    const titleField = document.querySelector('input[name="title"]');
    const descriptionField = document.querySelector('textarea[name="description"]');
    const titleCounter = document.getElementById('titleCounter');
    const descCounter = document.getElementById('descCounter');
    const titleWrapper = document.getElementById('titleCounterWrapper');
    const descWrapper = document.getElementById('descCounterWrapper');

    function updateCounters() {
        if (titleField && titleCounter) {
            const titleLength = titleField.value.length;
            titleCounter.innerHTML = titleLength;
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
        
        if (descriptionField && descCounter) {
            const descLength = descriptionField.value.length;
            descCounter.innerHTML = descLength;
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

    if (titleField) titleField.addEventListener('input', updateCounters);
    if (descriptionField) descriptionField.addEventListener('input', updateCounters);
    updateCounters();

    // Set deadline min date to today
    const deadlineInput = document.querySelector('input[name="deadline"]');
    if (deadlineInput) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        deadlineInput.min = today.toISOString().split('T')[0];
    }

    // Real-time validation feedback - remove invalid class on input
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
                const feedback = this.closest('.form-group')?.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.style.display = 'none';
                }
            }
        });
    });

    // Reset button functionality
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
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
    }

    // Cancel Procurement button
    const cancelBtn = document.getElementById('cancelProcurementBtn');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            Swal.fire({
                title: 'Cancel Procurement Request?',
                text: 'Are you sure you want to cancel this procurement? This will make it inactive for vendors.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Cancel it',
                cancelButtonText: 'No, Keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    isSubmitting = true;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Cancelling...';
                    
                    const cancelForm = document.createElement('form');
                    cancelForm.method = 'POST';
       
                    cancelForm.innerHTML = '@csrf<input type="hidden" name="_method" value="PUT">';
                    document.body.appendChild(cancelForm);
                    cancelForm.submit();
                }
            });
        });
    }

    // Form submission with validation
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (isSubmitting) return;
        
        // Clear previous inline errors
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        // Collect and validate
        const formData = new FormData(form);
        const errors = {};
        
        const title = formData.get('title')?.trim() || '';
        if (!title) {
            errors.title = 'Title is required.';
        } else if (title.length > 255) {
            errors.title = 'Title must not exceed 255 characters.';
        } else if (title.length < 5) {
            errors.title = 'Title must be at least 5 characters.';
        }
        
        const description = formData.get('description')?.trim() || '';
        if (!description) {
            errors.description = 'Description is required.';
        } else if (description.length < 50) {
            errors.description = 'Description must be at least 50 characters.';
        } else if (description.length > 5000) {
            errors.description = 'Description must not exceed 5000 characters.';
        }
        
        const category = formData.get('category') || '';
        if (!category) {
            errors.category = 'Please select a category.';
        }
        
        const quantity = parseInt(formData.get('quantity_required'));
        if (!quantity || quantity < 1) {
            errors.quantity_required = 'Quantity required must be at least 1.';
        }
        
        const unit = formData.get('unit') || '';
        if (!unit) {
            errors.unit = 'Please select a unit.';
        }
        
        const budget = parseFloat(formData.get('estimated_budget'));
        if (formData.get('estimated_budget') && (isNaN(budget) || budget < 0)) {
            errors.estimated_budget = 'Estimated budget cannot be negative.';
        }
        
        const deadline = formData.get('deadline') || '';
        if (!deadline) {
            errors.deadline = 'Deadline is required.';
        } else {
            const selectedDate = new Date(deadline);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            if (selectedDate < today) {
                errors.deadline = 'Deadline cannot be in the past.';
            }
        }
        
        // Display errors if any
        if (Object.keys(errors).length > 0) {
            let errorHtml = '<ul style="text-align:left; margin:0; padding-left:20px;">';
            for (const [field, message] of Object.entries(errors)) {
                errorHtml += `<li>${message}</li>`;
                const fieldEl = document.querySelector(`[name="${field}"]`);
                if (fieldEl) {
                    fieldEl.classList.add('is-invalid');
                }
            }
            errorHtml += '</ul>';
            
            Swal.fire({
                icon: 'error',
                title: 'Validation Failed',
                html: errorHtml,
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'OK',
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
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Update it!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                isSubmitting = true;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';
                form.submit();
            }
        });
    });
    
    // Auto-dismiss alerts after 4 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-success-custom, .alert-danger-custom');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        });
    }, 4000);

    // Success/Error messages from session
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
});
</script>
@endsection