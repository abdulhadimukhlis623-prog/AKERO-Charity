@extends('admin.dashboard')

@section('content')
{{-- Advanced Styling for Proposals Management Page --}}
<style>
    :root {
        --admin-primary: #2c7da0;
        --admin-primary-light: #e9f2f5;
        --admin-success: #10b981;
        --admin-danger: #ef4444;
        --admin-warning: #f59e0b;
        --admin-info: #0ea5e9;
        --admin-gray: #64748b;
        --admin-border: #e2e8f0;
        --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        --hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
    }

    .stats-card {
        border-radius: 1rem;
        border: none;
        transition: all 0.2s ease;
        overflow: hidden;
    }

    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--hover-shadow);
    }

    .stats-icon {
        width: 48px;
        height: 48px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .proposal-card {
        border-radius: 1rem;
        border: 1px solid var(--admin-border);
        transition: all 0.2s ease;
        overflow: hidden;
        background: white;
    }

    .proposal-card:hover {
        box-shadow: var(--hover-shadow);
        border-color: transparent;
    }

    .proposal-card.border-accepted {
        border-left: 4px solid var(--admin-success);
    }

    .proposal-card.border-awarded {
        border-left: 4px solid var(--admin-warning);
    }

    .proposal-card.border-rejected {
        border-left: 4px solid var(--admin-danger);
    }

    .info-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.85rem;
    }

    .info-row i {
        width: 20px;
        color: var(--admin-gray);
    }

    .badge-custom {
        padding: 0.4rem 1rem;
        font-weight: 500;
        font-size: 0.7rem;
        border-radius: 40px;
        letter-spacing: 0.3px;
    }

    .status-select {
        border-radius: 40px;
        padding: 0.4rem 1rem;
        font-size: 0.85rem;
        border-color: var(--admin-border);
        background: white;
        cursor: pointer;
    }

    .status-select:focus {
        border-color: var(--admin-primary);
        box-shadow: 0 0 0 2px rgba(44, 125, 160, 0.1);
    }

    .notes-area {
        background: #fefce8;
        border-radius: 0.75rem;
        padding: 0.75rem;
        border-left: 3px solid var(--admin-warning);
    }

    .btn-confirm {
        background: linear-gradient(95deg, var(--admin-primary) 0%, #1f6392 100%);
        border: none;
        border-radius: 40px;
        padding: 0.5rem 1.2rem;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-confirm:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(44, 125, 160, 0.3);
        color: white;
    }

    .btn-outline-cancel {
        border-radius: 40px;
        padding: 0.4rem 1.2rem;
        font-size: 0.8rem;
        border-color: var(--admin-border);
    }

    .detail-label {
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--admin-gray);
        margin-bottom: 0.25rem;
    }

    .detail-value {
        font-size: 0.9rem;
        color: #1e293b;
    }

    .donation-card {
        border-radius: 1rem;
        border: 1px solid var(--admin-border);
        transition: all 0.2s ease;
    }

    .donation-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--hover-shadow);
    }

    @media (max-width: 768px) {
        .stats-card .card-body {
            padding: 1rem;
        }
        .stats-icon {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }
        .proposal-card .card-header {
            flex-direction: column;
            text-align: center;
        }
        .proposal-card .card-header .text-end {
            text-align: center !important;
            margin-top: 0.5rem;
        }
        .admin-notes-input {
            flex-direction: column;
        }
    }
</style>

<div class="container-fluid px-4 py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                {{-- Card Header --}}
                <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-bottom: 1px solid var(--admin-border);">
                    <div>
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-envelope-paper-fill me-2" style="color: var(--admin-primary);"></i>
                            Proposals for: {{ $procurement->title }}
                        </h5>
                        <div class="d-flex gap-3 mt-1 flex-wrap">
                            <small class="text-muted">
                                <i class="bi bi-calendar-event me-1"></i> Deadline: {{ $procurement->deadline->format('M d, Y') }}
                            </small>
                            <small class="text-muted">
                                <i class="bi bi-tag me-1"></i> Category: {{ ucfirst($procurement->category) }}
                            </small>
                            @if($procurement->deadline->isPast())
                                <small class="text-danger">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Deadline Passed
                                </small>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('admin.procurement.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back to Requests
                    </a>
                </div>
                
                <div class="card-body p-4">
                    {{-- Success Alert --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" style="background: #d1fae5; border: none; color: #065f46;">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    {{-- Stats Cards --}}
                    <div class="row g-3 mb-5">
                        <div class="col-md-4">
                            <div class="card stats-card bg-white shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Proposals</h6>
                                        <h3 class="mb-0 fw-bold">{{ $proposals->total() }}</h3>
                                    </div>
                                    <div class="stats-icon" style="background: #e9f2f5; color: var(--admin-primary);">
                                        <i class="bi bi-file-text-fill"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card stats-card bg-white shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Pending Review</h6>
                                        <h3 class="mb-0 fw-bold">{{ $proposals->where('status', 'pending')->count() }}</h3>
                                    </div>
                                    <div class="stats-icon" style="background: #fef3c7; color: #d97706;">
                                        <i class="bi bi-hourglass-split"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card stats-card bg-white shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Accepted / Awarded</h6>
                                        <h3 class="mb-0 fw-bold">{{ $proposals->whereIn('status', ['accepted', 'awarded'])->count() }}</h3>
                                    </div>
                                    <div class="stats-icon" style="background: #d1fae5; color: #10b981;">
                                        <i class="bi bi-trophy-fill"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Proposals List --}}
                    @forelse($proposals as $proposal)
                    <div class="proposal-card mb-4 
                        @if($proposal->status == 'accepted') border-accepted 
                        @elseif($proposal->status == 'awarded') border-awarded 
                        @elseif($proposal->status == 'rejected') border-rejected 
                        @endif">
                        
                        {{-- Card Header --}}
                        <div class="card-header bg-light bg-opacity-50 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center" style="border-bottom: 1px solid var(--admin-border);">
                            <div>
                                <strong class="fs-6">
                                    <i class="bi bi-building me-2" style="color: var(--admin-primary);"></i>
                                    {{ $proposal->company_name }}
                                </strong>
                                <br>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i> Submitted: {{ $proposal->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <div>
                                @php
                                    $statusConfig = [
                                        'pending' => ['class' => 'secondary', 'icon' => 'bi-clock-history', 'text' => 'Pending'],
                                        'under_review' => ['class' => 'info', 'icon' => 'bi-eye', 'text' => 'Under Review'],
                                        'accepted' => ['class' => 'success', 'icon' => 'bi-check-circle', 'text' => 'Accepted'],
                                        'rejected' => ['class' => 'danger', 'icon' => 'bi-x-circle', 'text' => 'Rejected'],
                                        'awarded' => ['class' => 'warning', 'icon' => 'bi-trophy', 'text' => 'Awarded']
                                    ];
                                    $config = $statusConfig[$proposal->status] ?? $statusConfig['pending'];
                                @endphp
                                <span class="badge-custom" style="background: rgba({{ $config['class'] == 'success' ? '16,185,129' : ($config['class'] == 'danger' ? '239,68,68' : ($config['class'] == 'warning' ? '245,158,11' : '100,116,139')) }}, 0.15); color: {{ $config['class'] == 'success' ? '#10b981' : ($config['class'] == 'danger' ? '#ef4444' : ($config['class'] == 'warning' ? '#f59e0b' : '#475569')) }};">
                                    <i class="bi {{ $config['icon'] }} me-1"></i> {{ $config['text'] }}
                                </span>
                            </div>
                        </div>
                        
                        {{-- Card Body --}}
                        <div class="card-body p-4">
                            <div class="row g-4">
                                {{-- Left Column --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="detail-label">Contact Information</div>
                                        <div class="info-row"><i class="bi bi-person-badge"></i> <span><strong>{{ $proposal->contact_person }}</strong></span></div>
                                        <div class="info-row"><i class="bi bi-envelope"></i> <span>{{ $proposal->email }}</span></div>
                                        <div class="info-row"><i class="bi bi-telephone"></i> <span>{{ $proposal->phone }}</span></div>
                                    </div>
                                    <div>
                                        <div class="detail-label">Product Details</div>
                                        <div class="info-row"><i class="bi bi-tag"></i> <span><strong>{{ $proposal->product_name }}</strong></span></div>
                                        <div class="info-row"><i class="bi bi-box-seam"></i> <span>Quantity: {{ number_format($proposal->quantity_offered) }} units</span></div>
                                        <div class="info-row"><i class="bi bi-truck"></i> <span>Delivery: {{ $proposal->delivery_time }}</span></div>
                                        @if($proposal->warranty_period)
                                        <div class="info-row"><i class="bi bi-shield-check"></i> <span>Warranty: {{ $proposal->warranty_period }}</span></div>
                                        @endif
                                    </div>
                                </div>
                                
                                {{-- Right Column --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="detail-label">Financial Details</div>
                                        <div class="info-row"><i class="bi bi-currency-dollar"></i> <span>Unit Price: <strong>${{ number_format($proposal->unit_price, 2) }}</strong></span></div>
                                        <div class="info-row"><i class="bi bi-cash-stack"></i> <span>Total Price: <strong class="text-success">${{ number_format($proposal->total_price, 2) }}</strong></span></div>
                                    </div>
                                    <div>
                                        <div class="detail-label">Product Description</div>
                                        <p class="small text-muted mb-2">{{ $proposal->product_description }}</p>
                                        @if($proposal->specifications)
                                            <div class="detail-label mt-2">Specifications</div>
                                            <p class="small text-muted">{{ $proposal->specifications }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Status Update Section --}}
                            <hr class="my-4">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label class="detail-label mb-1">
                                        <i class="bi bi-arrow-repeat me-1"></i> Update Status
                                    </label>
                                    <select class="form-select status-select" data-proposal-id="{{ $proposal->id }}" style="border-radius: 40px; font-size: 0.85rem;">
                                        <option value="pending" {{ $proposal->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                        <option value="under_review" {{ $proposal->status == 'under_review' ? 'selected' : '' }}>👁️ Under Review</option>
                                        <option value="accepted" {{ $proposal->status == 'accepted' ? 'selected' : '' }}>✅ Accept</option>
                                        <option value="rejected" {{ $proposal->status == 'rejected' ? 'selected' : '' }}>❌ Reject</option>
                                        <option value="awarded" {{ $proposal->status == 'awarded' ? 'selected' : '' }}>🏆 Award Contract</option>
                                    </select>
                                </div>
                                <div class="col-md-6 admin-notes-input" style="display: none;">
                                    <label class="detail-label mb-1">
                                        <i class="bi bi-pencil-square me-1"></i> Admin Notes (sent via email)
                                    </label>
                                    <textarea class="form-control notes-text" rows="2" placeholder="Add notes about this decision for the vendor..." style="border-radius: 0.75rem; font-size: 0.85rem;"></textarea>
                                </div>
                                <div class="col-md-2 admin-notes-input" style="display: none;">
                                    <button class="btn btn-confirm text-white w-100 update-status-btn" data-proposal-id="{{ $proposal->id }}">
                                        <i class="bi bi-send-check me-1"></i> Confirm
                                    </button>
                                </div>
                            </div>
                            
                            {{-- Show Cancel/Reset button when notes are shown --}}
                            <div class="admin-notes-input" style="display: none; margin-top: 0.75rem;">
                                <button class="btn btn-sm btn-outline-secondary rounded-pill cancel-update">
                                    <i class="bi bi-x-circle me-1"></i> Cancel
                                </button>
                            </div>
                            
                            @if($proposal->admin_notes)
                                <div class="notes-area mt-3">
                                    <i class="bi bi-chat-left-text-fill me-1" style="color: #d97706;"></i>
                                    <small><strong>Previous notes:</strong> {{ $proposal->admin_notes }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                    @empty
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-inbox display-1 text-muted"></i>
                                <h5 class="mt-3 text-muted">No proposals submitted yet</h5>
                                <p class="small text-muted">Vendors will appear here once they submit proposals for this procurement request.</p>
                            </div>
                        </div>
                    @endforelse
                    
                    {{-- Pagination --}}
                    @if($proposals->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $proposals->onEachSide(1)->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Why Your Donation Matters Section - Preserved from original --}}
<div class="container-fluid px-4 mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card donation-card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <i class="bi bi-star-fill fs-1 text-warning"></i>
                        <div>
                            <h3 class="fw-bold mb-0">Why Your Donation Matters</h3>
                            <p class="text-muted small mb-0">Understanding the impact of your contribution</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        {{-- Direct Impact --}}
                        <div class="col-md-4">
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-graph-up fs-2 text-success"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold fs-5 mb-2">Direct Impact</h4>
                                    <p class="text-muted mb-0">
                                        Every dollar goes directly to programs serving vulnerable communities across Afghanistan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Transparency --}}
                        <div class="col-md-4">
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-eye fs-2 text-info"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold fs-5 mb-2">Transparency</h4>
                                    <p class="text-muted mb-0">
                                        We maintain the highest standards of financial accountability and transparency.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Certified --}}
                        <div class="col-md-4">
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-patch-check fs-2 text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold fs-5 mb-2">Certified</h4>
                                    <p class="text-muted mb-0">
                                        ISO Certified, Low Risk Rating (UNICEF), and PSEAH Certified organization.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track active notes input for each proposal
    const statusSelects = document.querySelectorAll('.status-select');
    
    statusSelects.forEach(select => {
        let notesVisible = false;
        
        select.addEventListener('change', function() {
            const cardBody = this.closest('.card-body');
            const notesDivs = cardBody.querySelectorAll('.admin-notes-input');
            const notesTextarea = cardBody.querySelector('.notes-text');
            const cancelBtn = cardBody.querySelector('.cancel-update');
            
            // Show all notes sections
            notesDivs.forEach(div => {
                div.style.display = 'block';
            });
            notesVisible = true;
            
            // Adjust layout
            const notesRow = cardBody.querySelector('.row.g-3');
            if (notesRow) {
                notesRow.style.alignItems = 'flex-start';
            }
            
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
                    notesDivs.forEach(div => {
                        div.style.display = 'none';
                    });
                    notesVisible = false;
                    if (notesTextarea) notesTextarea.value = '';
                    if (notesRow) notesRow.style.alignItems = 'end';
                    
                    // Reset select to original value
                    const originalStatus = select.querySelector('option[selected]')?.value || 'pending';
                    select.value = originalStatus;
                };
            }
            
            const updateBtn = cardBody.querySelector('.update-status-btn');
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
                            confirmButtonColor: '#2c7da0'
                        });
                        return;
                    }
                    
                    // Show loading
                    this.disabled = true;
                    this.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Updating...';
                    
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
                                confirmButtonColor: '#2c7da0',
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
                                confirmButtonColor: '#2c7da0'
                            });
                            this.disabled = false;
                            this.innerHTML = '<i class="bi bi-send-check me-1"></i> Confirm';
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Network error. Please try again.',
                            confirmButtonColor: '#2c7da0'
                        });
                        this.disabled = false;
                        this.innerHTML = '<i class="bi bi-send-check me-1"></i> Confirm';
                    });
                };
            }
        });
    });
});
</script>
@endsection