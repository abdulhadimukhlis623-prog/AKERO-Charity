{{-- File: resources/views/admin/messages/index.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container-fluid">
    
    {{-- Header with Stats --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h4 class="fw-bold text-dark mb-0">
                    <i class="bi bi-inbox me-2 text-secondary"></i>Contact Messages
                </h4>
                <div>
                    <a href="{{ route('admin.messages.export') }}" class="btn btn-outline-success me-2">
                        <i class="bi bi-download me-1"></i>Export CSV
                    </a>
                    <button id="bulkDeleteBtn" class="btn btn-outline-danger" disabled>
                        <i class="bi bi-trash me-1"></i>Delete Selected
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics Cards (Simplified colors) --}}
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Messages</small>
                            <h2 class="mb-0 fw-bold mt-1">{{ $totalCount }}</h2>
                        </div>
                        <i class="bi bi-envelope fs-1 text-secondary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Unread</small>
                            <h2 class="mb-0 fw-bold mt-1">{{ $unreadCount }}</h2>
                        </div>
                        <i class="bi bi-envelope-open fs-1 text-secondary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Replied</small>
                            <h2 class="mb-0 fw-bold mt-1">{{ $repliedCount }}</h2>
                        </div>
                        <i class="bi bi-reply-all fs-1 text-secondary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-funnel text-muted"></i></span>
                        <select id="statusFilter" class="form-select border-start-0 ps-0">
                            <option value="">All Status</option>
                            <option value="unread">Unread</option>
                            <option value="read">Read</option>
                            <option value="replied">Replied</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Search by name, email, or subject...">
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="text-muted small" id="resultCount">Showing {{ $messages->count() }} of {{ $totalCount }} messages</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="messagesTable">
                    <thead class="bg-light">
                        <tr>
                            <th width="40" class="ps-3">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th width="80">Ref #</th>
                            <th>From</th>
                            <th>Subject</th>
                            <th width="100">Status</th>
                            <th width="80">Replies</th>
                            <th width="140">Date</th>
                            <th width="130">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                        <tr class="{{ $msg->status === 'unread' ? 'table-active' : '' }}" data-status="{{ $msg->status }}">
                            <td class="ps-3">
                                <input type="checkbox" class="form-check-input message-checkbox" value="{{ $msg->id }}">
                            </td>
                            <td>
                                <code class="small text-muted">{{ $msg->reference_number }}</code>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="bi bi-person text-secondary"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $msg->name }}</div>
                                        <small class="text-muted">{{ $msg->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($msg->subject, 35) }}</div>
                                <small class="text-muted">{{ Str::limit($msg->message, 45) }}</small>
                            </td>
                            <td>
                                @if($msg->status === 'unread')
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-1 rounded-pill">
                                        <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Unread
                                    </span>
                                @elseif($msg->status === 'replied')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill">
                                        <i class="bi bi-check-circle me-1"></i> Replied
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-1 rounded-pill">
                                        <i class="bi bi-check me-1"></i> Read
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark rounded-pill px-3 py-1">
                                    <i class="bi bi-chat-dots me-1 text-muted"></i> {{ $msg->replies_count }}
                                </span>
                            </td>
                            <td>
                                <div class="small">
                                    <i class="bi bi-calendar text-muted me-1"></i> {{ $msg->created_at->format('M d, Y') }}
                                </div>
                                <div class="small text-muted">
                                    <i class="bi bi-clock text-muted me-1"></i> {{ $msg->created_at->format('h:i A') }}
                                </div>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.messages.show', $msg->id) }}" class="btn btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button class="btn btn-outline-secondary quick-reply-btn" data-id="{{ $msg->id }}" title="Quick Reply">
                                        <i class="bi bi-reply"></i>
                                    </button>
                                    <button class="btn btn-outline-danger delete-single" data-id="{{ $msg->id }}" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                                <h6 class="text-muted mb-0">No messages found</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($messages->hasPages())
        <div class="card-footer bg-white border-0 pt-0">
            {{ $messages->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Quick Reply Modal --}}
<div class="modal fade" id="quickReplyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-white border-bottom">
                <h5 class="modal-title">
                    <i class="bi bi-lightning-charge me-2 text-secondary"></i>Quick Reply
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="quickReplyForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="quickReplyId">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Template</label>
                        <select class="form-select form-select-sm" id="quickReplyTemplate">
                            <option value="">Choose a template...</option>
                            <option value="thanks">📧 Thank You & Confirmation</option>
                            <option value="received">📬 Message Received</option>
                            <option value="review">🔍 Under Review</option>
                            <option value="resolved">✅ Issue Resolved</option>
                            <option value="custom">✏️ Custom Reply</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Reply Message</label>
                        <textarea class="form-control" id="quickReplyMessage" rows="6" required placeholder="Type your reply here..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-send me-1"></i>Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
    // Select All functionality
    $('#selectAll').change(function(){
        $('.message-checkbox').prop('checked', $(this).prop('checked'));
        updateBulkDeleteButton();
    });
    
    $('.message-checkbox').change(updateBulkDeleteButton);
    
    function updateBulkDeleteButton(){
        let checked = $('.message-checkbox:checked').length;
        $('#bulkDeleteBtn').prop('disabled', checked === 0);
        $('#bulkDeleteBtn').html(`<i class="bi bi-trash me-1"></i>Delete Selected ${checked > 0 ? '('+checked+')' : ''}`);
    }
    
    // Bulk Delete
    $('#bulkDeleteBtn').click(function(){
        let ids = [];
        $('.message-checkbox:checked').each(function(){
            ids.push($(this).val());
        });
        
        Swal.fire({
            title: 'Delete Messages?',
            text: `You are about to delete ${ids.length} message(s). This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Yes, delete them',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: '{{ route("admin.messages.bulk-delete") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: ids.join(',')
                    },
                    success: function(res){
                        Swal.fire('Deleted!', res.message, 'success').then(() => location.reload());
                    },
                    error: function(){
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    }
                });
            }
        });
    });
    
    // Single Delete
    $('.delete-single').click(function(){
        let id = $(this).data('id');
        Swal.fire({
            title: 'Delete Message?',
            text: 'This message will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Yes, delete'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: `/admin/messages/${id}`,
                    method: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function(){
                        Swal.fire('Deleted!', 'Message has been deleted.', 'success').then(() => location.reload());
                    },
                    error: function(){
                        Swal.fire('Error!', 'Failed to delete message.', 'error');
                    }
                });
            }
        });
    });
    
    // Quick Reply
    $('.quick-reply-btn').click(function(){
        let id = $(this).data('id');
        $('#quickReplyId').val(id);
        $('#quickReplyModal').modal('show');
    });
    
    $('#quickReplyTemplate').change(function(){
        let template = $(this).val();
        let messages = {
            'thanks': 'Thank you for contacting us. We have received your message and will get back to you shortly.\n\nBest regards,\nSupport Team',
            'received': 'We have received your inquiry and appreciate you reaching out to us. A member of our team will review your message.\n\nBest regards,\nSupport Team',
            'review': 'Your message is being reviewed by our support team. We will respond with a detailed answer within 24-48 hours.\n\nBest regards,\nSupport Team',
            'resolved': 'We believe your inquiry has been resolved. Please let us know if you need any further assistance.\n\nBest regards,\nSupport Team',
        };
        
        if(template && template !== 'custom'){
            $('#quickReplyMessage').val(messages[template]);
        } else if(template === 'custom'){
            $('#quickReplyMessage').val('').focus();
        }
    });
    
    $('#quickReplyForm').submit(function(e){
        e.preventDefault();
        let id = $('#quickReplyId').val();
        let message = $('#quickReplyMessage').val();
        
        if(!message.trim()){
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
            success: function(res){
                $('#quickReplyModal').modal('hide');
                Swal.fire('Sent!', 'Quick reply sent successfully.', 'success').then(() => location.reload());
            },
            error: function(){
                Swal.fire('Error!', 'Failed to send reply.', 'error');
            }
        });
    });
    
    // Search & Filter
    let searchTimeout;
    $('#searchInput').on('keyup', function(){
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(filterTable, 300);
    });
    
    $('#statusFilter').change(function(){
        filterTable();
    });
    
    function filterTable(){
        let search = $('#searchInput').val().toLowerCase();
        let status = $('#statusFilter').val();
        let visibleCount = 0;
        
        $('#messagesTable tbody tr').each(function(){
            let row = $(this);
            let text = row.text().toLowerCase();
            let rowStatus = row.data('status');
            
            let show = true;
            if(search && !text.includes(search)) show = false;
            if(status && rowStatus !== status) show = false;
            
            row.toggle(show);
            if(show) visibleCount++;
        });
        
        $('#resultCount').text(`Showing ${visibleCount} of {{ $totalCount }} messages`);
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