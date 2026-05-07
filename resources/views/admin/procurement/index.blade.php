@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Procurement Requests</h1>
                <p class="page-subtitle">Manage all tenders, proposals, and purchase status</p>
            </div>
            <a href="{{ route('admin.procurement.create') }}" class="btn-add">
                <i class="fas fa-plus-circle"></i>
                <span>New Request</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $items->total() }}</h3>
                    <p>Total Requests</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-megaphone"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $items->where('status', 'published')->count() }}</h3>
                    <p>Published</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-envelope-paper"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $items->sum('proposals_count') }}</h3>
                    <p>Total Proposals</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-cart-check"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $items->where('is_purchased', true)->count() }}</h3>
                    <p>Purchased</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="search-filter-card">
        <div class="row align-items-center g-3">
            <div class="col-md-4">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search by title, category...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="statusFilter" class="filter-select">
                    <option value="all">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="awarded">Awarded</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="purchasedFilter" class="filter-select">
                    <option value="all">All Items</option>
                    <option value="yes">Purchased Only</option>
                    <option value="no">Not Purchased</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="search-stats" id="searchStats">
                    <i class="fas fa-database"></i> Total: {{ $items->total() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success-custom mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    <!-- Procurement Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-truck-fast"></i>
                <h5>All Procurement Requests</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="procurementTable">
                    <thead>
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
                    <tbody id="procurementTableBody">
                        @forelse($items as $item)
                        <tr data-title="{{ strtolower($item->title) }}" data-category="{{ strtolower($item->category) }}" data-status="{{ $item->status }}" data-purchased="{{ $item->is_purchased ? 'yes' : 'no' }}">
                            <td data-label="ID" class="fw-semibold">#{{ $item->id }}</td>
                            <td data-label="Title">
                                <strong class="policy-title">{{ $item->title }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($item->description, 55) }}</small>
                            </td>
                            <td data-label="Category">
                                <span class="type-badge">{{ $item->category }}</span>
                            </td>
                            <td data-label="Quantity">
                                <span class="stat-badge-inline">
                                    <i class="fas fa-cube"></i> {{ number_format($item->quantity_required) }} {{ $item->unit }}
                                </span>
                            </td>
                            <td data-label="Deadline">
                                @if($item->deadline->isPast())
                                    <div class="text-danger">
                                        <i class="fas fa-calendar-xmark me-1"></i> {{ $item->deadline->format('M d, Y') }}
                                        <br><small class="fw-bold">Expired</small>
                                    </div>
                                @else
                                    <div>
                                        <i class="fas fa-calendar-check me-1"></i> {{ $item->deadline->format('M d, Y') }}
                                        <br><small class="text-muted">{{ $item->deadline->diffForHumans() }}</small>
                                    </div>
                                @endif
                            </td>
                            <td data-label="Proposals">
                                <a href="{{ route('admin.procurement.proposals', $item) }}" class="proposals-link">
                                    <i class="fas fa-envelope-paper me-1"></i> 
                                    {{ $item->proposals_count }} proposal{{ $item->proposals_count != 1 ? 's' : '' }}
                                </a>
                            </td>
                            <td data-label="Status">
                                @php
                                    $statusColors = [
                                        'draft' => ['class' => 'status-draft', 'icon' => 'fa-pencil-square'],
                                        'published' => ['class' => 'status-public', 'icon' => 'fa-megaphone'],
                                        'awarded' => ['class' => 'status-awarded', 'icon' => 'fa-trophy'],
                                        'completed' => ['class' => 'status-protected', 'icon' => 'fa-check-circle'],
                                        'cancelled' => ['class' => 'status-cancelled', 'icon' => 'fa-ban']
                                    ];
                                    $status = $statusColors[$item->status] ?? $statusColors['draft'];
                                @endphp
                                <span class="status-badge {{ $status['class'] }}">
                                    <i class="fas {{ $status['icon'] }}"></i> {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td data-label="Purchased">
                                @if($item->is_purchased)
                                    <span class="status-badge status-public">
                                        <i class="fas fa-check-circle"></i> Yes
                                    </span>
                                @else
                                    <span class="status-badge status-cancelled">
                                        <i class="fas fa-clock"></i> No
                                    </span>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    {{-- fa-clipboard-list Proposals --}}
                                    <a href="{{ route('admin.procurement.proposals', $item) }}" class="action-btn fa-clipboard-list" title="fa-clipboard-list Proposals">
                                        <i class="fas fa-envelope-paper"></i>
                                    </a>
                                    
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.procurement.edit', $item) }}" class="action-btn edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    {{-- Mark as Purchased (only when awarded and not purchased) --}}
                                    @if(!$item->is_purchased && $item->status == 'awarded')
                                        <button type="button" class="action-btn purchase" title="Mark as Purchased" data-bs-toggle="modal" data-bs-target="#purchaseModal{{ $item->id }}">
                                            <i class="fas fa-cart-check"></i>
                                        </button>
                                    @endif
                                    
                                    {{-- Delete --}}
                                    <button type="button" class="action-btn delete" title="Delete" onclick="deleteItem({{ $item->id }})">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="no-results" style="display: block;">
                                    <i class="fas fa-inbox"></i>
                                    <h5>No procurement requests found</h5>
                                    <p>Click "New Request" to create your first procurement request</p>
                                    <a href="{{ route('admin.procurement.create') }}" class="btn-add mt-3 d-inline-flex">
                                        <i class="fas fa-plus-circle"></i> Create First Request
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-filter"></i>
                    <h5>No matching requests</h5>
                    <p>Try adjusting your search or filter criteria</p>
                </div>
            </div>
        </div>
        @if($items->hasPages())
        <div class="data-card-footer">
            {{ $items->onEachSide(1)->links() }}
        </div>
        @endif
    </div>

</div>

{{-- Purchase Modals --}}
@foreach($items as $item)
@if(!$item->is_purchased && $item->status == 'awarded')
<div class="modal fade" id="purchaseModal{{ $item->id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-cart-check"></i> Confirm Purchase
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.procurement.purchased', $item) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Purchase Notes <span class="text-danger">*</span></label>
                        <textarea name="purchase_notes" class="form-control" rows="5" required placeholder="Enter purchase details, vendor information, invoice reference, delivery status, etc..."></textarea>
                        <small class="form-hint">These notes will be stored for audit purposes.</small>
                    </div>
                    <div class="alert alert-warning-custom small p-3 rounded-3">
                        <i class="fas fa-info-circle me-2"></i>
                        You are about to mark <strong>{{ $item->title }}</strong> as purchased. This action cannot be undone.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-check-circle"></i> Confirm Purchase
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

* {
    font-family: 'Inter', sans-serif;
}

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
    text-decoration: none;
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
.stat-icon.bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800); }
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

/* Search Filter Card */
.search-filter-card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
}

.search-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    z-index: 1;
}

.search-input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.filter-select, .filter-input {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    background: white;
    transition: all 0.3s ease;
}

.filter-select:focus, .filter-input:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.search-stats {
    background: #f8fafc;
    padding: 10px 15px;
    border-radius: 50px;
    font-size: 0.8rem;
    color: #64748b;
    text-align: center;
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
    align-items: center;
    padding: 18px 25px;
    border-bottom: 1px solid #eef2f6;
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

.data-card-body {
    padding: 0;
}

.data-card-footer {
    padding: 15px 20px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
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

.policy-title {
    font-weight: 600;
    color: #0f172a;
}

.type-badge {
    display: inline-block;
    padding: 4px 12px;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
}

.stat-badge-inline {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f8fafc;
    padding: 4px 10px;
    border-radius: 40px;
    font-size: 0.7rem;
    font-weight: 500;
    color: #475569;
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-public {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-protected {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.status-draft {
    background: rgba(100, 116, 139, 0.1);
    color: #475569;
}

.status-awarded {
    background: rgba(255, 193, 7, 0.1);
    color: #b45309;
}

.status-cancelled {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.proposals-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f1f5f9;
    color: #0d6efd;
    padding: 5px 12px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.7rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.proposals-link:hover {
    background: #0d6efd;
    color: white;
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
    background: transparent;
    text-decoration: none;
}

.action-btn.fa-clipboard-list {
    background: rgba(1, 8, 17, 0.1);
    color: #000710;
}

.action-btn.fa-clipboard-list:hover {
    background: #0d6efd;
    color: white;
    transform: translateY(-2px);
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

.action-btn.purchase {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.action-btn.purchase:hover {
    background: #198754;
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

/* Alert Custom */
.alert-success-custom {
    background: #f0fdf4;
    border-left: 4px solid #22c55e;
    border-radius: 16px;
    padding: 15px 20px;
    color: #166534;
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
    color: #166534;
    opacity: 0.6;
}

.btn-close-custom:hover {
    opacity: 1;
}

.alert-warning-custom {
    background: #fefce8;
    border-left: 4px solid #eab308;
    border-radius: 12px;
    color: #854d0e;
}

.form-hint {
    display: block;
    margin-top: 5px;
    font-size: 0.7rem;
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

/* Pagination */
.data-card-footer .pagination {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
    justify-content: center;
    margin: 0;
    padding: 0;
}

.data-card-footer .page-link {
    color: #0d6efd;
    border-radius: 50px;
    padding: 8px 16px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    background: white;
}

.data-card-footer .page-item.active .page-link {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-color: #0d6efd;
    color: white;
}

.data-card-footer .page-link:hover {
    background: #eef2ff;
    transform: translateY(-1px);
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

<script>
// Add data-label attributes for responsive table
document.addEventListener('DOMContentLoaded', function() {
    const tableHeaders = document.querySelectorAll('#procurementTable thead th');
    const tableRows = document.querySelectorAll('#procurementTable tbody tr');
    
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
    const statusFilter = document.getElementById('statusFilter');
    const purchasedFilter = document.getElementById('purchasedFilter');
    const tableBody = document.getElementById('procurementTableBody');
    const noResults = document.getElementById('noResults');
    const searchStats = document.getElementById('searchStats');
    let totalRows = {{ $items->total() }};
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        const purchasedValue = purchasedFilter.value;
        const rows = document.querySelectorAll('#procurementTableBody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const title = (row.getAttribute('data-title') || '').toLowerCase();
            const category = (row.getAttribute('data-category') || '').toLowerCase();
            const rowStatus = row.getAttribute('data-status') || '';
            const rowPurchased = row.getAttribute('data-purchased') || 'no';
            
            let show = true;
            
            // Search filter (title + category)
            if (searchTerm && !title.includes(searchTerm) && !category.includes(searchTerm)) {
                show = false;
            }
            
            // Status filter
            if (show && statusValue !== 'all' && rowStatus !== statusValue) {
                show = false;
            }
            
            // Purchased filter
            if (show && purchasedValue !== 'all' && rowPurchased !== purchasedValue) {
                show = false;
            }
            
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            if (tableBody) tableBody.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            if (tableBody) tableBody.style.display = '';
        }
        
        if (searchStats) {
            if (searchTerm || statusValue !== 'all' || purchasedValue !== 'all') {
                searchStats.innerHTML = `<i class="fas fa-filter"></i> Showing ${visibleCount} of ${totalRows} requests`;
            } else {
                searchStats.innerHTML = `<i class="fas fa-database"></i> Total: ${totalRows} requests`;
            }
        }
    }
    
    if (searchInput) searchInput.addEventListener('keyup', filterTable);
    if (statusFilter) statusFilter.addEventListener('change', filterTable);
    if (purchasedFilter) purchasedFilter.addEventListener('change', filterTable);
});

// Delete confirmation
function deleteItem(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This action cannot be undone! All associated proposals will also be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '/admin/procurement/' + id + '/delete';
        }
    });
}

// Auto-dismiss alerts after 4 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert-success-custom');
        alerts.forEach(function(alert) {
            if (alert) {
                alert.style.transition = 'opacity 0.3s ease';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            }
        });
    }, 4000);
});
</script>
@endsection