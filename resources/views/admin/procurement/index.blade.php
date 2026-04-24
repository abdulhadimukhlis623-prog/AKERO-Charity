@extends('admin.dashboard')

@section('content')
{{-- Advanced Styling for Admin Procurement Management --}}
<style>
    :root {
        --admin-primary: #2c7da0;
        --admin-primary-light: #e9f2f5;
        --admin-dark: #1e293b;
        --admin-gray: #64748b;
        --admin-border: #e2e8f0;
        --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.02);
        --hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }

    .admin-card {
        border-radius: 1rem;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        transition: all 0.2s ease;
        background: white;
    }

    .admin-card .card-header {
        background: white;
        border-bottom: 1px solid var(--admin-border);
        padding: 1rem 1.5rem;
    }

    .admin-table th {
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--admin-gray);
        border-bottom-width: 1px;
        padding: 1rem 0.75rem;
    }

    .admin-table td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
        border-bottom-color: var(--admin-border);
    }

    .admin-table tbody tr {
        transition: background 0.15s;
    }

    .admin-table tbody tr:hover {
        background: #f8fafc;
    }

    .badge-custom {
        padding: 0.35rem 0.85rem;
        font-weight: 500;
        font-size: 0.7rem;
        border-radius: 40px;
        letter-spacing: 0.3px;
    }

    .btn-icon-group {
        display: inline-flex;
        gap: 0.3rem;
        background: #f1f5f9;
        padding: 0.2rem;
        border-radius: 60px;
    }

    .btn-icon-group .btn {
        border-radius: 40px;
        padding: 0.3rem 0.7rem;
        transition: all 0.15s;
        border: none;
        background: transparent;
    }

    .btn-icon-group .btn:hover {
        transform: translateY(-1px);
    }

    .btn-icon-group .btn-outline-primary:hover {
        background: #2c7da0;
        color: white;
    }

    .btn-icon-group .btn-outline-info:hover {
        background: #0ea5e9;
        color: white;
    }

    .btn-icon-group .btn-outline-success:hover {
        background: #10b981;
        color: white;
    }

    .btn-icon-group .btn-outline-danger:hover {
        background: #ef4444;
        color: white;
    }

    .stat-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        background: #f1f5f9;
        padding: 0.2rem 0.6rem;
        border-radius: 40px;
        font-size: 0.7rem;
        font-weight: 500;
        color: var(--admin-gray);
    }

    .modal-custom .modal-content {
        border-radius: 1.25rem;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    .modal-custom .modal-header {
        border-bottom: 1px solid var(--admin-border);
        background: #fafcff;
    }

    .alert-modern {
        border: none;
        border-radius: 0.75rem;
        background: #f0fdf4;
        color: #166534;
        border-left: 4px solid #22c55e;
    }

    @media (max-width: 768px) {
        .admin-table th, .admin-table td {
            font-size: 0.75rem;
            padding: 0.75rem 0.5rem;
        }
        .btn-icon-group .btn {
            padding: 0.25rem 0.5rem;
        }
        .badge-custom {
            font-size: 0.65rem;
            padding: 0.25rem 0.6rem;
        }
    }
</style>

<div class="container-fluid px-4 py-4">
    <div class="row">
        <div class="col-12">
            <div class="admin-card">
                {{-- Card Header --}}
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-clipboard-data-fill me-2" style="color: var(--admin-primary);"></i>
                            Procurement Requests
                        </h5>
                        <p class="text-muted small mb-0 mt-1">Manage all tenders, proposals, and purchase status</p>
                    </div>
                    <a href="{{ route('admin.procurement.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                        <i class="bi bi-plus-circle me-1"></i> New Request
                    </a>
                </div>

                <div class="card-body p-0">
                    {{-- Success Alert --}}
                    @if(session('success'))
                        <div class="alert alert-modern m-3 d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    {{-- Table Responsive --}}
                    <div class="table-responsive">
                        <table class="table admin-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">ID</th>
                                    <th width="25%">Title & Description</th>
                                    <th width="10%">Category</th>
                                    <th width="8%">Quantity</th>
                                    <th width="12%">Deadline</th>
                                    <th width="10%">Proposals</th>
                                    <th width="8%">Status</th>
                                    <th width="8%">Purchased</th>
                                    <th width="14%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                <tr>
                                    {{-- ID --}}
                                    <td class="fw-semibold">#{{ $item->id }}</td>
                                    
                                    {{-- Title & Description --}}
                                    <td>
                                        <strong class="text-dark">{{ $item->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($item->description, 55) }}</small>
                                    </td>
                                    
                                    {{-- Category --}}
                                    <td>
                                        <span class="badge-custom" style="background: #e9f2f5; color: #2c7da0;">
                                            <i class="bi bi-tag-fill me-1" style="font-size: 0.6rem;"></i> {{ $item->category }}
                                        </span>
                                    </td>
                                    
                                    {{-- Quantity --}}
                                    <td>
                                        <span class="stat-badge">
                                            <i class="bi bi-cube"></i> {{ number_format($item->quantity_required) }} {{ $item->unit }}
                                        </span>
                                    </td>
                                    
                                    {{-- Deadline --}}
                                    <td>
                                        @if($item->deadline->isPast())
                                            <div class="text-danger">
                                                <i class="bi bi-calendar-x me-1"></i> {{ $item->deadline->format('M d, Y') }}
                                                <br><small class="fw-bold">Expired</small>
                                            </div>
                                        @else
                                            <div class="text-dark">
                                                <i class="bi bi-calendar-check me-1"></i> {{ $item->deadline->format('M d, Y') }}
                                                <br><small class="text-muted">{{ $item->deadline->diffForHumans() }}</small>
                                            </div>
                                        @endif
                                    </td>
                                    
                                    {{-- Proposals Count --}}
                                    <td>
                                        <a href="{{ route('admin.procurement.proposals', $item) }}" class="text-decoration-none fw-bold" style="color: var(--admin-primary);">
                                            <i class="bi bi-envelope-paper me-1"></i> 
                                            {{ $item->proposals_count }} proposal{{ $item->proposals_count != 1 ? 's' : '' }}
                                        </a>
                                    </td>
                                    
                                    {{-- Status --}}
                                    <td>
                                        @php
                                            $statusColors = [
                                                'draft' => ['bg' => '#f1f5f9', 'color' => '#475569', 'icon' => 'bi-pencil-square'],
                                                'published' => ['bg' => '#d1fae5', 'color' => '#065f46', 'icon' => 'bi-megaphone'],
                                                'awarded' => ['bg' => '#fef3c7', 'color' => '#92400e', 'icon' => 'bi-trophy'],
                                                'completed' => ['bg' => '#dbeafe', 'color' => '#1e40af', 'icon' => 'bi-check2-circle'],
                                                'cancelled' => ['bg' => '#fee2e2', 'color' => '#991b1b', 'icon' => 'bi-x-circle']
                                            ];
                                            $status = $statusColors[$item->status] ?? $statusColors['draft'];
                                        @endphp
                                        <span class="badge-custom d-inline-flex align-items-center gap-1" style="background: {{ $status['bg'] }}; color: {{ $status['color'] }};">
                                            <i class="bi {{ $status['icon'] }}" style="font-size: 0.65rem;"></i> {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    
                                    {{-- Purchased --}}
                                    <td>
                                        @if($item->is_purchased)
                                            <span class="badge-custom" style="background: #d1fae5; color: #065f46;">
                                                <i class="bi bi-check-circle-fill me-1"></i> Yes
                                            </span>
                                        @else
                                            <span class="badge-custom" style="background: #f1f5f9; color: #64748b;">
                                                <i class="bi bi-clock me-1"></i> No
                                            </span>
                                        @endif
                                    </td>
                                    
                                    {{-- Actions --}}
                                    <td>
                                        <div class="btn-icon-group">
                                            {{-- Edit --}}
                                            <a href="{{ route('admin.procurement.edit', $item) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            
                                            {{-- View Proposals --}}
                                            <a href="{{ route('admin.procurement.proposals', $item) }}" class="btn btn-outline-info btn-sm" title="View Proposals">
                                                <i class="bi bi-envelope-paper"></i>
                                            </a>
                                            
                                            {{-- Mark as Purchased (only when awarded and not purchased) --}}
                                            @if(!$item->is_purchased && $item->status == 'awarded')
                                                <button type="button" class="btn btn-outline-success btn-sm" title="Mark as Purchased" data-bs-toggle="modal" data-bs-target="#purchaseModal{{ $item->id }}">
                                                    <i class="bi bi-cart-check"></i>
                                                </button>
                                            @endif
                                            
                                            {{-- Delete --}}
                                            <button type="button" class="btn btn-outline-danger btn-sm" title="Delete" onclick="deleteItem({{ $item->id }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        
                                        {{-- Purchase Modal --}}
                                        <div class="modal fade modal-custom" id="purchaseModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.procurement.purchased', $item) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header border-0 pb-0">
                                                            <h5 class="modal-title fw-bold">
                                                                <i class="bi bi-cart-check-fill me-2" style="color: #10b981;"></i>
                                                                Confirm Purchase
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body pt-3">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Purchase Notes <span class="text-danger">*</span></label>
                                                                <textarea name="purchase_notes" class="form-control" rows="4" required placeholder="Enter purchase details, vendor information, invoice reference, delivery status, etc..."></textarea>
                                                                <div class="form-text text-muted small">These notes will be stored for audit purposes.</div>
                                                            </div>
                                                            <div class="alert alert-light small p-3 rounded-3">
                                                                <i class="bi bi-info-circle me-1"></i>
                                                                You are about to mark <strong>{{ $item->title }}</strong> as purchased. This action cannot be undone.
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0 pt-0">
                                                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-success rounded-pill px-4">
                                                                <i class="bi bi-check-lg me-1"></i> Confirm Purchase
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="bi bi-inbox display-1 text-muted"></i>
                                            <p class="mt-3 mb-2 text-muted">No procurement requests found.</p>
                                            <a href="{{ route('admin.procurement.create') }}" class="btn btn-primary rounded-pill px-4 mt-2">
                                                <i class="bi bi-plus-circle me-1"></i> Create First Request
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Pagination with styling --}}
                    @if($items->hasPages())
                    <div class="px-3 py-3 border-top">
                        {{ $items->onEachSide(1)->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Sweet Delete Confirmation Script --}}
<script>
function deleteItem(id) {
    if(confirm('⚠️ Are you sure you want to delete this procurement item?\n\nAll associated proposals will also be permanently deleted. This action cannot be undone.')) {
        window.location.href = '/admin/procurement/' + id + '/delete';
    }
}

// Auto-dismiss alerts after 4 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert-modern');
        alerts.forEach(function(alert) {
            let bsAlert = new bootstrap.Alert(alert);
            setTimeout(function() {
                bsAlert.close();
            }, 300);
        });
    }, 4000);
});
</script>
@endsection