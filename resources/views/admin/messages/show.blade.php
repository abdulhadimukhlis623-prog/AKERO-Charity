{{-- File: resources/views/admin/messages/show.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Message Details</h1>
                <p class="page-subtitle">View and respond to customer inquiries</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('admin.messages.index') }}" class="btn-outline-header">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Messages</span>
                </a>
                <button class="btn-danger-header" onclick="deleteMessage({{ $message->id }})">
                    <i class="fas fa-trash-alt"></i>
                    <span>Delete</span>
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Original Message Card -->
            <div class="message-card mb-4">
                <div class="message-card-header">
                    <div class="header-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="header-title">
                        <h5>Original Message</h5>
                        <span class="reference-badge">{{ $message->reference_number }}</span>
                    </div>
                    <div class="header-status">
                        {!! $message->status_badge !!}
                    </div>
                </div>
                <div class="message-card-body">
                    <div class="sender-info">
                        <div class="sender-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="sender-details">
                            <h5>{{ $message->name }}</h5>
                            <div class="sender-meta">
                                <span><i class="fas fa-envelope"></i> {{ $message->email }}</span>
                                <span><i class="fas fa-clock"></i> {{ $message->created_at->format('F j, Y g:i A') }}</span>
                                <span><i class="fas fa-globe"></i> {{ $message->ip_address }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="subject-section">
                        <span class="subject-label">Subject:</span>
                        <h6 class="subject-text">{{ $message->subject }}</h6>
                    </div>
                    
                    <div class="message-content">
                        {!! nl2br(e($message->message)) !!}
                    </div>
                </div>
            </div>

            <!-- Replies Thread Card -->
            <div class="replies-card mb-4">
                <div class="replies-card-header">
                    <i class="fas fa-comments"></i>
                    <h5>Conversation History</h5>
                    <span class="replies-count">{{ $message->replies->count() }} replies</span>
                </div>
                <div class="replies-card-body">
                    @forelse($message->replies as $reply)
                    <div class="reply-item {{ $reply->is_admin ? 'admin-reply' : 'user-reply' }}">
                        <div class="reply-bubble">
                            <div class="reply-header">
                                <strong>
                                    <i class="fas fa-{{ $reply->is_admin ? 'shield-alt' : 'user' }}"></i>
                                    {{ $reply->sender_name }}
                                </strong>
                                <small>{{ $reply->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="reply-message">{{ $reply->message }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="empty-replies">
                        <i class="fas fa-comment-dots"></i>
                        <p>No replies yet. Be the first to respond!</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Reply Form Card -->
            <div class="reply-form-card">
                <div class="reply-form-header">
                    <i class="fas fa-reply-all"></i>
                    <h5>Send Reply</h5>
                </div>
                <div class="reply-form-body">
                    <form action="{{ route('admin.messages.reply', $message->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <textarea name="message" class="form-control" rows="5" placeholder="Type your reply here..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn-send">
                                <i class="fas fa-paper-plane"></i> Send Reply
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Replies Card -->
            <div class="sidebar-card mb-4">
                <div class="sidebar-card-header">
                    <i class="fas fa-bolt"></i>
                    <h5>Quick Replies</h5>
                </div>
                <div class="sidebar-card-body p-0">
                    <div class="quick-replies-list">
                        @foreach($quickReplies as $index => $reply)
                        <button class="quick-reply-btn" data-reply="{{ $reply }}">
                            <i class="fas fa-reply"></i>
                            <span>{{ Str::limit($reply, 55) }}</span>
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Contact Info Card -->
            <div class="sidebar-card mb-4">
                <div class="sidebar-card-header">
                    <i class="fas fa-address-card"></i>
                    <h5>Contact Information</h5>
                </div>
                <div class="sidebar-card-body">
                    <div class="info-item">
                        <i class="fas fa-user text-primary"></i>
                        <div>
                            <small>Name</small>
                            <strong>{{ $message->name }}</strong>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope text-success"></i>
                        <div>
                            <small>Email</small>
                            <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-calendar-alt text-info"></i>
                        <div>
                            <small>Submitted</small>
                            <span>{{ $message->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-globe text-warning"></i>
                        <div>
                            <small>IP Address</small>
                            <code>{{ $message->ip_address }}</code>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-laptop text-danger"></i>
                        <div>
                            <small>Browser</small>
                            <span class="small">{{ Str::limit($message->user_agent, 50) }}</span>
                        </div>
                    </div>
                    @if($message->read_at)
                    <div class="info-item">
                        <i class="fas fa-check-circle text-success"></i>
                        <div>
                            <small>Read</small>
                            <span>{{ $message->read_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @endif
                    @if($message->replied_at)
                    <div class="info-item">
                        <i class="fas fa-reply-all text-primary"></i>
                        <div>
                            <small>Replied</small>
                            <span>{{ $message->replied_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions Card -->
            <div class="sidebar-card">
                <div class="sidebar-card-header">
                    <i class="fas fa-tools"></i>
                    <h5>Actions</h5>
                </div>
                <div class="sidebar-card-body">
                    <button class="action-btn-primary w-100 mb-2" onclick="copyToClipboard('{{ $message->email }}')">
                        <i class="fas fa-copy"></i> Copy Email
                    </button>
                    <a href="mailto:{{ $message->email }}" class="action-btn-success w-100 mb-2">
                        <i class="fas fa-envelope"></i> Open in Mail Client
                    </a>
                    <button class="action-btn-warning w-100" onclick="markAsSpam({{ $message->id }})">
                        <i class="fas fa-flag"></i> Mark as Spam
                    </button>
                </div>
            </div>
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
    transform: translateX(-3px);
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

/* Message Card */
.message-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.message-card-header {
    background: #f8fafc;
    padding: 18px 25px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid #eef2f6;
}

.header-icon {
    width: 40px;
    height: 40px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.header-title {
    flex: 1;
}

.header-title h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.reference-badge {
    font-family: monospace;
    font-size: 0.7rem;
    background: #f1f5f9;
    padding: 2px 10px;
    border-radius: 50px;
    color: #64748b;
}

.message-card-body {
    padding: 25px;
}

/* Sender Info */
.sender-info {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eef2f6;
}

.sender-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.sender-avatar i {
    font-size: 1.8rem;
    color: white;
}

.sender-details h5 {
    font-weight: 700;
    margin: 0 0 5px;
    color: #0f172a;
}

.sender-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    font-size: 0.7rem;
    color: #64748b;
}

.sender-meta i {
    margin-right: 4px;
}

/* Subject Section */
.subject-section {
    margin-bottom: 20px;
}

.subject-label {
    font-size: 0.7rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
    margin-bottom: 5px;
}

.subject-text {
    font-size: 1rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0;
}

/* Message Content */
.message-content {
    background: #f8fafc;
    border-radius: 16px;
    padding: 20px;
    font-size: 0.9rem;
    line-height: 1.7;
    color: #334155;
}

/* Replies Card */
.replies-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.replies-card-header {
    background: #f8fafc;
    padding: 18px 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #eef2f6;
}

.replies-card-header i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.replies-card-header h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
    flex: 1;
}

.replies-count {
    background: #eef2ff;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    color: #0d6efd;
}

.replies-card-body {
    padding: 25px;
    max-height: 500px;
    overflow-y: auto;
}

/* Reply Items */
.reply-item {
    margin-bottom: 20px;
}

.reply-item:last-child {
    margin-bottom: 0;
}

.admin-reply {
    text-align: right;
}

.user-reply {
    text-align: left;
}

.reply-bubble {
    display: inline-block;
    max-width: 85%;
    padding: 15px 20px;
    border-radius: 20px;
    text-align: left;
}

.admin-reply .reply-bubble {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
}

.user-reply .reply-bubble {
    background: #f1f5f9;
    color: #334155;
}

.reply-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 8px;
    font-size: 0.7rem;
}

.admin-reply .reply-header strong {
    color: white;
}

.user-reply .reply-header strong {
    color: #0d6efd;
}

.reply-message {
    margin-bottom: 0;
    font-size: 0.85rem;
    line-height: 1.6;
}

/* Empty Replies */
.empty-replies {
    text-align: center;
    padding: 40px;
}

.empty-replies i {
    font-size: 3rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-replies p {
    color: #94a3b8;
    margin: 0;
}

/* Reply Form Card */
.reply-form-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.reply-form-header {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    padding: 18px 25px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.reply-form-header i {
    font-size: 1.1rem;
    color: white;
}

.reply-form-header h5 {
    font-weight: 700;
    margin: 0;
    color: white;
}

.reply-form-body {
    padding: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    resize: vertical;
}

.form-control:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.error-text {
    font-size: 0.7rem;
    color: #dc3545;
    margin-top: 5px;
    display: block;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
}

.btn-send {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-send:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

/* Sidebar Cards */
.sidebar-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.sidebar-card-header {
    background: #f8fafc;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.sidebar-card-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.sidebar-card-header h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
    font-size: 0.9rem;
}

.sidebar-card-body {
    padding: 20px;
}

/* Quick Replies */
.quick-replies-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.quick-reply-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 12px 15px;
    background: #f8fafc;
    border: none;
    border-radius: 12px;
    text-align: left;
    cursor: pointer;
    transition: all 0.3s ease;
}

.quick-reply-btn:hover {
    background: #eef2ff;
    transform: translateX(5px);
}

.quick-reply-btn i {
    color: #0d6efd;
    font-size: 0.9rem;
}

.quick-reply-btn span {
    font-size: 0.8rem;
    color: #334155;
}

/* Info Items */
.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #eef2f6;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item i {
    width: 32px;
    font-size: 1rem;
}

.info-item div {
    flex: 1;
}

.info-item small {
    font-size: 0.65rem;
    color: #64748b;
    display: block;
}

.info-item strong,
.info-item span,
.info-item a {
    font-size: 0.8rem;
    color: #0f172a;
    text-decoration: none;
}

.info-item a:hover {
    color: #0d6efd;
}

.info-item code {
    font-size: 0.7rem;
    background: #f1f5f9;
    padding: 2px 6px;
    border-radius: 6px;
}

/* Action Buttons */
.action-btn-primary {
    background: rgba(13, 110, 253, 0.1);
    border: none;
    padding: 10px 15px;
    border-radius: 12px;
    color: #0d6efd;
    font-weight: 500;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.action-btn-primary:hover {
    background: #0d6efd;
    color: white;
}

.action-btn-success {
    background: rgba(25, 135, 84, 0.1);
    border: none;
    padding: 10px 15px;
    border-radius: 12px;
    color: #198754;
    font-weight: 500;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.action-btn-success:hover {
    background: #198754;
    color: white;
}

.action-btn-warning {
    background: rgba(255, 193, 7, 0.1);
    border: none;
    padding: 10px 15px;
    border-radius: 12px;
    color: #e0a800;
    font-weight: 500;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.action-btn-warning:hover {
    background: #ffc107;
    color: #1e2a3a;
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .sender-info {
        flex-direction: column;
        text-align: center;
    }
    
    .sender-meta {
        justify-content: center;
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
    
    .message-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .header-status {
        margin-top: 10px;
    }
    
    .reply-bubble {
        max-width: 95%;
    }
    
    .reply-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .admin-reply .reply-header {
        align-items: flex-end;
    }
    
    .admin-reply .reply-header small {
        color: rgba(255, 255, 255, 0.7);
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .sender-avatar {
        width: 50px;
        height: 50px;
    }
    
    .sender-avatar i {
        font-size: 1.5rem;
    }
    
    .sender-meta {
        flex-direction: column;
        gap: 8px;
        align-items: center;
    }
    
    .reply-bubble {
        padding: 12px 15px;
    }
    
    .quick-reply-btn span {
        font-size: 0.75rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Quick reply functionality
    $('.quick-reply-btn').click(function() {
        let replyText = $(this).data('reply');
        $('textarea[name="message"]').val(replyText).focus();
        $('html, body').animate({
            scrollTop: $('textarea[name="message"]').offset().top - 100
        }, 500);
    });
});

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: 'Email address copied to clipboard',
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });
}

function deleteMessage(id) {
    Swal.fire({
        title: 'Delete Message?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/messages/${id}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function() {
                    window.location.href = '{{ route("admin.messages.index") }}';
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete message.', 'error');
                }
            });
        }
    });
}

function markAsSpam(id) {
    Swal.fire({
        title: 'Mark as Spam?',
        text: 'This will delete the message and block the email address.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        confirmButtonText: 'Yes, mark as spam',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/messages/${id}/spam`,
                method: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function() {
                    Swal.fire('Marked!', 'Message marked as spam.', 'success').then(() => {
                        window.location.href = '{{ route("admin.messages.index") }}';
                    });
                },
                error: function() {
                    deleteMessage(id);
                }
            });
        }
    });
}
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: "{{ session('success') }}",
    timer: 3000,
    showConfirmButton: false,
    toast: true,
    position: 'top-end'
});
</script>
@endif

@if($errors->any())
<script>
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: "{{ $errors->first() }}",
    confirmButtonColor: '#0d6efd'
});
</script>
@endif
@endsection