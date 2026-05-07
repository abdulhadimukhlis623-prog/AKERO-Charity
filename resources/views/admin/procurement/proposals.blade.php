@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Proposals for: {{ $procurement->title }}</h1>
                <p class="page-subtitle">Review and manage vendor proposals for this procurement request</p>
            </div>
            <a href="{{ route('admin.procurement.index') }}" class="btn-secondary-custom">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Requests</span>
            </a>
        </div>
    </div>

    <!-- Procurement Info Bar -->
    <div class="info-bar mb-4">
        <div class="info-bar-content">
            <div class="info-item">
                <i class="fas fa-calendar-alt"></i>
                <span>Deadline: <strong>{{ $procurement->deadline->format('M d, Y') }}</strong></span>
                @if($procurement->deadline->isPast())
                    <span class="badge-danger"><i class="fas fa-exclamation-triangle"></i> Deadline Passed</span>
                @endif
            </div>
            <div class="info-item">
                <i class="fas fa-tag"></i>
                <span>Category: <strong>{{ ucfirst($procurement->category) }}</strong></span>
            </div>
            <div class="info-item">
                <i class="fas fa-cubes"></i>
                <span>Quantity: <strong>{{ $procurement->quantity_required }} {{ $procurement->unit }}(s)</strong></span>
            </div>
            <div class="info-item">
                <i class="fas fa-chart-line"></i>
                <span>Status: 
                    <span class="status-badge {{ $procurement->status }}">
                        @if($procurement->status == 'published') <i class="fas fa-check-circle"></i> Published
                        @elseif($procurement->status == 'draft') <i class="fas fa-pencil-alt"></i> Draft
                        @else <i class="fas fa-ban"></i> Cancelled
                        @endif
                    </span>
                </span>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid mb-4">
        <div class="stat-card">
            <div class="stat-icon bg-primary-light">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-details">
                <h3 class="stat-number">{{ $proposals->total() }}</h3>
                <p class="stat-label">Total Proposals</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-warning-light">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="stat-details">
                <h3 class="stat-number">{{ $proposals->where('status', 'pending')->count() }}</h3>
                <p class="stat-label">Pending Review</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-success-light">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-details">
                <h3 class="stat-number">{{ $proposals->whereIn('status', ['accepted', 'awarded'])->count() }}</h3>
                <p class="stat-label">Accepted / Awarded</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-danger-light">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-details">
                <h3 class="stat-number">{{ $proposals->where('status', 'rejected')->count() }}</h3>
                <p class="stat-label">Rejected</p>
            </div>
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

    @if(session('error'))
        <div class="alert alert-danger-custom mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    <!-- Proposals List -->
    @forelse($proposals as $proposal)
    <div class="proposal-card mb-4 proposal-status-{{ $proposal->status }}">
        <div class="proposal-card-header">
            <div class="company-info">
                <div class="company-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h5 class="company-name">{{ $proposal->company_name }}</h5>
                    <div class="submission-date">
                        <i class="fas fa-clock"></i> Submitted: {{ $proposal->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
            <div class="status-badge-large status-{{ $proposal->status }}">
                @php
                    $statusConfig = [
                        'pending' => ['icon' => 'fa-clock', 'text' => 'Pending'],
                        'under_review' => ['icon' => 'fa-eye', 'text' => 'Under Review'],
                        'accepted' => ['icon' => 'fa-check-circle', 'text' => 'Accepted'],
                        'rejected' => ['icon' => 'fa-times-circle', 'text' => 'Rejected'],
                        'awarded' => ['icon' => 'fa-trophy', 'text' => 'Awarded']
                    ];
                    $config = $statusConfig[$proposal->status] ?? $statusConfig['pending'];
                @endphp
                <i class="fas {{ $config['icon'] }}"></i> {{ $config['text'] }}
            </div>
        </div>

        <div class="proposal-card-body">
            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-6">
                    <div class="info-section">
                        <h6 class="section-title"><i class="fas fa-address-card"></i> Contact Information</h6>
                        <div class="info-grid">
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-user"></i> Contact Person:</span>
                                <span class="info-value">{{ $proposal->contact_person }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-envelope"></i> Email:</span>
                                <span class="info-value">{{ $proposal->email }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-phone"></i> Phone:</span>
                                <span class="info-value">{{ $proposal->phone }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="info-section mt-3">
                        <h6 class="section-title"><i class="fas fa-box"></i> Product Details</h6>
                        <div class="info-grid">
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-tag"></i> Product Name:</span>
                                <span class="info-value font-medium">{{ $proposal->product_name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-cubes"></i> Quantity Offered:</span>
                                <span class="info-value">{{ number_format($proposal->quantity_offered) }} units</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-truck"></i> Delivery Time:</span>
                                <span class="info-value">{{ $proposal->delivery_time }}</span>
                            </div>
                            @if($proposal->warranty_period)
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-shield-alt"></i> Warranty:</span>
                                <span class="info-value">{{ $proposal->warranty_period }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-6">
                    <div class="info-section">
                        <h6 class="section-title"><i class="fas fa-chart-line"></i> Financial Details</h6>
                        <div class="info-grid">
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-dollar-sign"></i> Unit Price:</span>
                                <span class="info-value">${{ number_format($proposal->unit_price, 2) }}</span>
                            </div>
                            <div class="info-row highlight">
                                <span class="info-label"><i class="fas fa-calculator"></i> Total Price:</span>
                                <span class="info-value price-highlight">${{ number_format($proposal->total_price, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="info-section mt-3">
                        <h6 class="section-title"><i class="fas fa-align-left"></i> Product Description</h6>
                        <p class="description-text">{{ $proposal->product_description }}</p>
                        @if($proposal->specifications)
                            <h6 class="section-title mt-3"><i class="fas fa-microchip"></i> Specifications</h6>
                            <p class="description-text">{{ $proposal->specifications }}</p>
                        @endif
                    </div>

                    <!-- Proposal Document -->
                    @if($proposal->proposal_file)
                    <div class="document-link mt-3">
                        <i class="fas fa-file-pdf"></i>
                        <a href="{{ Storage::url($proposal->proposal_file) }}" target="_blank">
                            View Full Proposal Document <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Status Update Section -->
            <div class="status-update-section">
                <hr class="section-divider">
                <h6 class="section-title"><i class="fas fa-arrow-right"></i> Update Proposal Status</h6>
                
                <div class="status-update-form">
                    <div class="status-select-wrapper">
                        <select class="status-select" data-proposal-id="{{ $proposal->id }}">
                            <option value="pending" {{ $proposal->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="under_review" {{ $proposal->status == 'under_review' ? 'selected' : '' }}>👁️ Under Review</option>
                            <option value="accepted" {{ $proposal->status == 'accepted' ? 'selected' : '' }}>✅ Accept</option>
                            <option value="rejected" {{ $proposal->status == 'rejected' ? 'selected' : '' }}>❌ Reject</option>
                            <option value="awarded" {{ $proposal->status == 'awarded' ? 'selected' : '' }}>🏆 Award Contract</option>
                        </select>
                    </div>

                    <div class="notes-input-wrapper" style="display: none;">
                        <textarea class="notes-textarea" rows="2" placeholder="Add notes about this decision for the vendor..."></textarea>
                    </div>

                    <div class="action-buttons" style="display: none;">
                        <button class="btn-confirm-update" data-proposal-id="{{ $proposal->id }}">
                            <i class="fas fa-check-circle"></i> Confirm Update
                        </button>
                        <button class="btn-cancel-update">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </div>

                @if($proposal->admin_notes)
                    <div class="admin-notes">
                        <i class="fas fa-sticky-note"></i>
                        <div>
                            <strong>Previous Notes:</strong>
                            <p class="mb-0">{{ $proposal->admin_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @empty
        <div class="empty-state-card">
            <div class="empty-state-content">
                <i class="fas fa-inbox"></i>
                <h4>No Proposals Yet</h4>
                <p>Vendors will appear here once they submit proposals for this procurement request.</p>
            </div>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($proposals->hasPages())
    <div class="pagination-wrapper mt-4">
        {{ $proposals->onEachSide(1)->links() }}
    </div>
    @endif

    <!-- Why Your Donation Matters Section -->
    <div class="donation-section mt-5">
        <div class="donation-card">
            <div class="donation-header">
                <i class="fas fa-star"></i>
                <div>
                    <h3>Why Your Donation Matters</h3>
                    <p>Understanding the impact of your contribution</p>
                </div>
            </div>
            <div class="donation-grid">
                <div class="donation-item">
                    <i class="fas fa-chart-line"></i>
                    <h4>Direct Impact</h4>
                    <p>Every dollar goes directly to programs serving vulnerable communities across Afghanistan.</p>
                </div>
                <div class="donation-item">
                    <i class="fas fa-eye"></i>
                    <h4>Transparency</h4>
                    <p>We maintain the highest standards of financial accountability and transparency.</p>
                </div>
                <div class="donation-item">
                    <i class="fas fa-certificate"></i>
                    <h4>Certified</h4>
                    <p>ISO Certified, Low Risk Rating (UNICEF), and PSEAH Certified organization.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

* {
    font-family: 'Inter', sans-serif;
}

/* Backend Header */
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

/* Info Bar */
.info-bar {
    background: white;
    border-radius: 16px;
    padding: 15px 25px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: 1px solid #eef2f6;
}

.info-bar-content {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    align-items: center;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: #64748b;
}

.info-item i {
    color: #0d6efd;
}

.badge-danger {
    background: #fef2f2;
    color: #dc3545;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-left: 8px;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.stat-card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: 1px solid #eef2f6;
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
}

.bg-primary-light {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.bg-warning-light {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.bg-success-light {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.bg-danger-light {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    line-height: 1.2;
}

.stat-label {
    font-size: 0.75rem;
    color: #64748b;
    margin: 0;
}

/* Proposal Card */
.proposal-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: 1px solid #eef2f6;
    transition: all 0.3s ease;
}

.proposal-card:hover {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

.proposal-status-accepted {
    border-left: 4px solid #198754;
}

.proposal-status-awarded {
    border-left: 4px solid #ffc107;
}

.proposal-status-rejected {
    border-left: 4px solid #dc3545;
}

.proposal-card-header {
    background: #f8fafc;
    padding: 18px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    border-bottom: 1px solid #eef2f6;
}

.company-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.company-icon {
    width: 45px;
    height: 45px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    font-size: 1.2rem;
}

.company-name {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 4px 0;
}

.submission-date {
    font-size: 0.7rem;
    color: #64748b;
}

.submission-date i {
    margin-right: 4px;
}

.status-badge-large {
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.status-pending {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.status-under_review {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.status-accepted {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-rejected {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.status-awarded {
    background: rgba(255, 193, 7, 0.1);
    color: #d97706;
}

.proposal-card-body {
    padding: 25px;
}

/* Info Sections */
.info-section {
    margin-bottom: 20px;
}

.section-title {
    font-size: 0.8rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
}

.section-title i {
    margin-right: 6px;
    color: #0d6efd;
}

.info-grid {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.info-row {
    display: flex;
    align-items: baseline;
    font-size: 0.85rem;
}

.info-row.highlight {
    background: #f8fafc;
    padding: 8px 12px;
    border-radius: 10px;
    margin-top: 5px;
}

.info-label {
    width: 140px;
    color: #64748b;
}

.info-label i {
    width: 20px;
    margin-right: 6px;
    color: #94a3b8;
}

.info-value {
    color: #0f172a;
    font-weight: 500;
}

.price-highlight {
    font-size: 1.1rem;
    font-weight: 700;
    color: #198754;
}

.font-medium {
    font-weight: 600;
}

.description-text {
    font-size: 0.85rem;
    color: #475569;
    line-height: 1.5;
    margin-bottom: 0;
}

.document-link {
    padding: 10px 0;
}

.document-link i {
    color: #dc3545;
    margin-right: 8px;
}

.document-link a {
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
}

.document-link a:hover {
    text-decoration: underline;
}

/* Status Update Section */
.status-update-section {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #eef2f6;
}

.section-divider {
    margin: 0 0 15px 0;
    border-color: #eef2f6;
}

.status-update-form {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 15px;
}

.status-select-wrapper {
    flex: 0 0 200px;
}

.status-select {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.status-select:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.notes-input-wrapper {
    flex: 1;
    min-width: 250px;
}

.notes-textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    font-size: 0.85rem;
    resize: vertical;
    transition: all 0.3s ease;
}

.notes-textarea:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn-confirm-update {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-confirm-update:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
}

.btn-cancel-update {
    background: #f1f5f9;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 500;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-cancel-update:hover {
    background: #e2e8f0;
}

.admin-notes {
    margin-top: 15px;
    background: #fffbeb;
    border-left: 3px solid #f59e0b;
    border-radius: 12px;
    padding: 12px 15px;
    display: flex;
    gap: 10px;
    font-size: 0.8rem;
}

.admin-notes i {
    color: #f59e0b;
    font-size: 1rem;
}

/* Empty State */
.empty-state-card {
    background: white;
    border-radius: 24px;
    padding: 50px;
    text-align: center;
    border: 1px solid #eef2f6;
}

.empty-state-content i {
    font-size: 3rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-state-content h4 {
    font-size: 1.2rem;
    color: #0f172a;
    margin-bottom: 8px;
}

.empty-state-content p {
    color: #64748b;
    font-size: 0.85rem;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
}

.pagination-wrapper nav {
    display: inline-block;
}

.pagination-wrapper .pagination {
    margin: 0;
}

/* Donation Section */
.donation-section {
    margin-top: 30px;
}

.donation-card {
    background: white;
    border-radius: 24px;
    padding: 25px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: 1px solid #eef2f6;
}

.donation-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.donation-header i {
    font-size: 2rem;
    color: #f59e0b;
}

.donation-header h3 {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0 0 4px 0;
    color: #0f172a;
}

.donation-header p {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
}

.donation-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.donation-item {
    text-align: center;
    padding: 15px;
}

.donation-item i {
    font-size: 2rem;
    margin-bottom: 12px;
    display: inline-block;
}

.donation-item i:first-child {
    color: #198754;
}

.donation-item i:nth-child(2) {
    color: #0d6efd;
}

.donation-item i:nth-child(3) {
    color: #0d6efd;
}

.donation-item h4 {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}

.donation-item p {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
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
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

/* Responsive */
@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .donation-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .proposal-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .company-info {
        flex-direction: column;
        text-align: center;
    }
    
    .status-update-form {
        flex-direction: column;
    }
    
    .status-select-wrapper {
        flex: auto;
        width: 100%;
    }
    
    .notes-input-wrapper {
        width: 100%;
    }
    
    .action-buttons {
        width: 100%;
        justify-content: center;
    }
    
    .info-bar-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .donation-header {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track active notes input for each proposal
    const statusSelects = document.querySelectorAll('.status-select');
    
    statusSelects.forEach(select => {
        let notesVisible = false;
        
        select.addEventListener('change', function() {
            const proposalCard = this.closest('.proposal-card');
            const notesWrapper = proposalCard.querySelector('.notes-input-wrapper');
            const actionButtons = proposalCard.querySelector('.action-buttons');
            const notesTextarea = proposalCard.querySelector('.notes-textarea');
            const cancelBtn = proposalCard.querySelector('.btn-cancel-update');
            
            // Show notes and action buttons
            if (notesWrapper) notesWrapper.style.display = 'block';
            if (actionButtons) actionButtons.style.display = 'flex';
            notesVisible = true;
            
            // Focus on textarea
            setTimeout(() => {
                if (notesTextarea) notesTextarea.focus();
            }, 100);
            
            // Set placeholder based on status
            const selectedStatus = this.value;
            if (selectedStatus === 'accepted') {
                notesTextarea.placeholder = "Add acceptance notes, next steps, or contract details...";
            } else if (selectedStatus === 'rejected') {
                notesTextarea.placeholder = "Provide reason for rejection to help vendor improve...";
            } else if (selectedStatus === 'awarded') {
                notesTextarea.placeholder = "Add contract award details, PO number, start date...";
            } else if (selectedStatus === 'under_review') {
                notesTextarea.placeholder = "Add internal review notes or questions for the vendor...";
            } else {
                notesTextarea.placeholder = "Add internal notes about this proposal...";
            }
            
            // Cancel button functionality
            if (cancelBtn) {
                cancelBtn.onclick = function() {
                    if (notesWrapper) notesWrapper.style.display = 'none';
                    if (actionButtons) actionButtons.style.display = 'none';
                    notesVisible = false;
                    if (notesTextarea) notesTextarea.value = '';
                    
                    // Reset select to original value
                    const originalStatus = select.querySelector('option[selected]')?.value || 'pending';
                    select.value = originalStatus;
                };
            }
            
            const updateBtn = proposalCard.querySelector('.btn-confirm-update');
            if (updateBtn) {
                updateBtn.onclick = function() {
                    const proposalId = this.dataset.proposalId;
                    const status = select.value;
                    const notes = notesTextarea ? notesTextarea.value : '';
                    
                    // Validate if notes are required for certain statuses
                    if ((status === 'rejected' || status === 'awarded') && !notes.trim()) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Notes Recommended',
                            text: `Please provide notes when ${status === 'rejected' ? 'rejecting' : 'awarding'} a proposal. This helps vendors understand the decision.`,
                            confirmButtonColor: '#0d6efd'
                        });
                        return;
                    }
                    
                    // Show loading
                    this.disabled = true;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Updating...';
                    
                    fetch(`/admin/procurement/proposal/${proposalId}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ 
                            status: status, 
                            admin_notes: notes 
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Status Updated',
                                text: data.message,
                                confirmButtonColor: '#0d6efd',
                                timer: 2000,
                                showConfirmButton: true
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Something went wrong. Please try again.',
                                confirmButtonColor: '#0d6efd'
                            });
                            this.disabled = false;
                            this.innerHTML = '<i class="fas fa-check-circle me-1"></i> Confirm Update';
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Network error. Please try again.',
                            confirmButtonColor: '#0d6efd'
                        });
                        this.disabled = false;
                        this.innerHTML = '<i class="fas fa-check-circle me-1"></i> Confirm Update';
                    });
                };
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
});
</script>
@endsection