{{-- File: resources/views/admin/messages/index.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Contact Messages</h1>
                <p class="page-subtitle">Manage and respond to customer inquiries</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('admin.messages.export') }}" class="btn-outline-header">
                    <i class="fas fa-download"></i>
                    <span>Export CSV</span>
                </a>
                <button id="bulkDeleteBtn" class="btn-danger-header" disabled>
                    <i class="fas fa-trash-alt"></i>
                    <span>Delete Selected</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalCount }}</h3>
                    <p>Total Messages</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-envelope-open"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $unreadCount }}</h3>
                    <p>Unread</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-reply-all"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $repliedCount }}</h3>
                    <p>Replied</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="search-filter-card">
        <div class="row align-items-center g-3">
            <div class="col-md-3">
                <div class="filter-wrapper">
                    <i class="fas fa-filter filter-icon"></i>
                    <select id="statusFilter" class="filter-select">
                        <option value="">All Status</option>
                        <option value="unread">Unread</option>
                        <option value="read">Read</option>
                        <option value="replied">Replied</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search by name, email, or subject...">
                </div>
            </div>
            <div class="col-md-3">
                <div class="result-stats" id="resultCount">
                    <i class="fas fa-database"></i> Showing {{ $messages->count() }} of {{ $totalCount }} messages
                </div>
            </div>
        </div>
    </div>

    <!-- Messages Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Messages</h5>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="messagesTable">
                    <thead>
                        <tr>
                            <th width="40"><input type="checkbox" id="selectAll" class="select-checkbox"></th>
                            <th width="90">Ref #</th>
                            <th>From</th>
                            <th>Subject</th>
                            <th width="100">Status</th>
                            <th width="80">Replies</th>
                            <th width="140">Date</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                        <tr class="{{ $msg->status === 'unread' ? 'unread-row' : '' }}" data-status="{{ $msg->status }}">
                            <td><input type="checkbox" class="message-checkbox" value="{{ $msg->id }}"></td>
                            <td>
                                <span class="reference-number">{{ $msg->reference_number }}</span>
                            </td>
                            <td>
                                <div class="sender-info">
                                    <div class="sender-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="sender-details">
                                        <strong>{{ $msg->name }}</strong>
                                        <small>{{ $msg->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="subject-info">
                                    <strong>{{ Str::limit($msg->subject, 35) }}</strong>
                                    <small>{{ Str::limit($msg->message, 45) }}</small>
                                </div>
                            </td>
                            <td>
                                @if($msg->status === 'unread')
                                    <span class="status-badge unread">
                                        <i class="fas fa-circle"></i> Unread
                                    </span>
                                @elseif($msg->status === 'replied')
                                    <span class="status-badge replied">
                                        <i class="fas fa-check-circle"></i> Replied
                                    </span>
                                @else
                                    <span class="status-badge read">
                                        <i class="fas fa-check"></i> Read
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="replies-badge">
                                    <i class="fas fa-comment-dots"></i> {{ $msg->replies_count }}
                                </span>
                            </td>
                            <td>
                                <div class="date-info">
                                    <div><i class="fas fa-calendar-alt"></i> {{ $msg->created_at->format('M d, Y') }}</div>
                                    <div class="time"><i class="fas fa-clock"></i> {{ $msg->created_at->format('h:i A') }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.messages.show', $msg->id) }}" class="action-btn view" title="View Message">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button class="action-btn reply quick-reply-btn" data-id="{{ $msg->id }}" title="Quick Reply">
                                        <i class="fas fa-reply"></i>
                                    </button>
                                    <button class="action-btn delete delete-single" data-id="{{ $msg->id }}" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </td>
                        @empty
                        <tr class="empty-row">
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h5>No messages found</h5>
                                    <p>There are no contact messages at the moment</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($messages->hasPages())
        <div class="data-card-footer">
            {{ $messages->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Quick Reply Modal -->
<div class="modal fade" id="quickReplyModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-reply-all"></i> Quick Reply
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="quickReplyForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="quickReplyId">
                    <div class="form-group">
                        <label class="form-label">Reply Template</label>
                        <select class="form-control" id="quickReplyTemplate">
                            <option value="">Choose a template...</option>
                            <option value="thanks">📧 Thank You & Confirmation</option>
                            <option value="received">📬 Message Received</option>
                            <option value="review">🔍 Under Review</option>
                            <option value="resolved">✅ Issue Resolved</option>
                            <option value="custom">✏️ Custom Reply</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Reply Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="quickReplyMessage" rows="6" placeholder="Type your reply message here..."></textarea>
                        <small class="form-hint">This message will be sent to the sender's email address</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-paper-plane"></i> Send Reply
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

.header-actions {
    display: flex;
    gap: 12px;
}

.btn-outline-header {
    background: #f1f5f9;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    color: #475569;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-outline-header:hover {
    background: #e2e8f0;
    transform: translateY(-2px);
    color: #0f172a;
}

.btn-danger-header {
    background: rgba(220, 53, 69, 0.1);
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    color: #dc3545;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-danger-header:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

.btn-danger-header:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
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
.stat-icon.bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800); }
.stat-icon.bg-success { background: linear-gradient(135deg, #198754, #157347); }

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

.filter-wrapper {
    position: relative;
}

.filter-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    z-index: 1;
}

.filter-select {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-select:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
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

.result-stats {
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
    padding: 15px 15px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #eef2f6;
}

.modern-table tbody td {
    padding: 15px;
    font-size: 0.85rem;
    color: #334155;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.modern-table tbody tr:hover {
    background: #f8fafc;
}

.unread-row {
    background: #eef2ff;
    font-weight: 500;
}

/* Sender Info */
.sender-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.sender-avatar {
    width: 36px;
    height: 36px;
    background: #f1f5f9;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.sender-avatar i {
    font-size: 0.9rem;
    color: #94a3b8;
}

.sender-details {
    display: flex;
    flex-direction: column;
}

.sender-details strong {
    font-size: 0.85rem;
    color: #0f172a;
}

.sender-details small {
    font-size: 0.7rem;
    color: #64748b;
}

.reference-number {
    font-family: monospace;
    font-size: 0.75rem;
    color: #64748b;
}

.subject-info {
    display: flex;
    flex-direction: column;
}

.subject-info strong {
    font-size: 0.85rem;
    color: #0f172a;
    margin-bottom: 4px;
}

.subject-info small {
    font-size: 0.7rem;
    color: #64748b;
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-badge.unread {
    background: rgba(255, 193, 7, 0.1);
    color: #e0a800;
}

.status-badge.replied {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-badge.read {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.replies-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
    color: #475569;
}

.date-info {
    font-size: 0.7rem;
    color: #64748b;
}

.date-info .time {
    margin-top: 3px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 6px;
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
    text-decoration: none;
}

.action-btn.view {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.action-btn.view:hover {
    background: #0d6efd;
    color: white;
    transform: translateY(-2px);
}

.action-btn.reply {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.action-btn.reply:hover {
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

/* Select Checkbox */
.select-checkbox {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.message-checkbox {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

/* Empty State */
.empty-row td {
    padding: 60px !important;
}

.empty-state {
    text-align: center;
    padding: 40px;
}

.empty-state i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-state h5 {
    color: #475569;
    margin-bottom: 8px;
}

.empty-state p {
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

.form-hint {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 5px;
    display: block;
}

textarea.form-control {
    resize: vertical;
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
}

.data-card-footer .page-link {
    color: #0d6efd;
    border-radius: 50px;
    padding: 8px 16px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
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
    
    .header-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-outline-header, .btn-danger-header {
        width: 100%;
        justify-content: center;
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
    
    .sender-info {
        justify-content: flex-end;
    }
    
    .action-buttons {
        justify-content: flex-end;
    }
    
    .date-info {
        text-align: right;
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
    
    .btn-cancel, .btn-save {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#messagesTable thead th');
    const tableRows = document.querySelectorAll('#messagesTable tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText.trim();
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    // Select All functionality
    $('#selectAll').change(function() {
        $('.message-checkbox').prop('checked', $(this).prop('checked'));
        updateBulkDeleteButton();
    });
    
    $('.message-checkbox').change(updateBulkDeleteButton);
    
    function updateBulkDeleteButton() {
        let checked = $('.message-checkbox:checked').length;
        $('#bulkDeleteBtn').prop('disabled', checked === 0);
        $('#bulkDeleteBtn').html(`<i class="fas fa-trash-alt me-1"></i>Delete Selected ${checked > 0 ? '(' + checked + ')' : ''}`);
    }
    
    // Bulk Delete
    $('#bulkDeleteBtn').click(function() {
        let ids = [];
        $('.message-checkbox:checked').each(function() {
            ids.push($(this).val());
        });
        
        Swal.fire({
            title: 'Delete Messages?',
            text: `You are about to delete ${ids.length} message(s). This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete them',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.messages.bulk-delete") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: ids.join(',')
                    },
                    success: function(res) {
                        Swal.fire('Deleted!', res.message, 'success').then(() => location.reload());
                    },
                    error: function() {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    }
                });
            }
        });
    });
    
    // Single Delete
    $('.delete-single').click(function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Delete Message?',
            text: 'This message will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/admin/messages/${id}`,
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function() {
                        Swal.fire('Deleted!', 'Message has been deleted.', 'success').then(() => location.reload());
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to delete message.', 'error');
                    }
                });
            }
        });
    });
    
    // Quick Reply Modal
    $('.quick-reply-btn').click(function() {
        let id = $(this).data('id');
        $('#quickReplyId').val(id);
        $('#quickReplyModal').modal('show');
    });
    
    // Template selection
    $('#quickReplyTemplate').change(function() {
        let template = $(this).val();
        let messages = {
            'thanks': 'Thank you for contacting us. We have received your message and will get back to you shortly.\n\nBest regards,\nSupport Team',
            'received': 'We have received your inquiry and appreciate you reaching out to us. A member of our team will review your message.\n\nBest regards,\nSupport Team',
            'review': 'Your message is being reviewed by our support team. We will respond with a detailed answer within 24-48 hours.\n\nBest regards,\nSupport Team',
            'resolved': 'We believe your inquiry has been resolved. Please let us know if you need any further assistance.\n\nBest regards,\nSupport Team',
        };
        
        if (template && template !== 'custom') {
            $('#quickReplyMessage').val(messages[template]);
        } else if (template === 'custom') {
            $('#quickReplyMessage').val('').focus();
        }
    });
    
    // Quick Reply Form Submit
    $('#quickReplyForm').submit(function(e) {
        e.preventDefault();
        let id = $('#quickReplyId').val();
        let message = $('#quickReplyMessage').val();
        
        if (!message.trim()) {
            Swal.fire('Error!', 'Please enter a reply message.', 'error');
            return;
        }
        
        $.ajax({
            url: `/admin/messages/${id}/quick-reply`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                message: message
            },
            success: function(res) {
                $('#quickReplyModal').modal('hide');
                Swal.fire('Sent!', 'Quick reply sent successfully.', 'success').then(() => location.reload());
            },
            error: function() {
                Swal.fire('Error!', 'Failed to send reply.', 'error');
            }
        });
    });
    
    // Search & Filter
    let searchTimeout;
    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(filterTable, 300);
    });
    
    $('#statusFilter').change(function() {
        filterTable();
    });
    
    function filterTable() {
        let search = $('#searchInput').val().toLowerCase();
        let status = $('#statusFilter').val();
        let visibleCount = 0;
        
        $('#messagesTable tbody tr:not(.empty-row)').each(function() {
            let row = $(this);
            let text = row.text().toLowerCase();
            let rowStatus = row.data('status');
            
            let show = true;
            if (search && !text.includes(search)) show = false;
            if (status && rowStatus !== status) show = false;
            
            row.toggle(show);
            if (show) visibleCount++;
        });
        
        $('#resultCount').html(`<i class="fas fa-database"></i> Showing ${visibleCount} of {{ $totalCount }} messages`);
    }
    
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: "{{ session('success') }}",
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
    @endif
});
</script>
@endsection