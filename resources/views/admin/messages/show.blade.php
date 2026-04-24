{{-- File: resources/views/admin/messages/show.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container-fluid">
    
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                <i class="bi bi-arrow-left me-1"></i>Back to Messages
            </a>
            <h4 class="fw-bold text-dark mb-0">
                <i class="bi bi-envelope-paper me-2 text-secondary"></i>Message Details
                <span class="badge bg-secondary ms-2">{{ $message->reference_number }}</span>
            </h4>
        </div>
        <div>
            <button class="btn btn-outline-danger" onclick="deleteMessage({{ $message->id }})">
                <i class="bi bi-trash me-1"></i>Delete
            </button>
        </div>
    </div>

    <div class="row g-4">
        {{-- Main Content --}}
        <div class="col-lg-8">
            {{-- Original Message --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-envelope me-2 text-secondary"></i>Original Message
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex mb-3">
                        <div class="bg-light rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                            <i class="bi bi-person fs-3 text-secondary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-1">{{ $message->name }}</h5>
                            <p class="text-muted mb-0 small">
                                <i class="bi bi-envelope me-1"></i>{{ $message->email }}
                                <span class="mx-2">•</span>
                                <i class="bi bi-clock me-1"></i>{{ $message->created_at->format('F j, Y g:i A') }}
                                <span class="mx-2">•</span>
                                <i class="bi bi-geo-alt me-1"></i>{{ $message->ip_address }}
                            </p>
                        </div>
                        <div>
                            {!! $message->status_badge !!}
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <span class="fw-semibold text-secondary">Subject:</span>
                        <h6 class="d-inline-block ms-2 mb-0">{{ $message->subject }}</h6>
                    </div>
                    
                    <div class="message-content p-3 bg-light rounded">
                        {!! nl2br(e($message->message)) !!}
                    </div>
                </div>
            </div>

            {{-- Replies Thread --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-dots me-2 text-secondary"></i>Conversation History
                        <span class="badge bg-secondary ms-2">{{ $message->replies->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($message->replies as $reply)
                    <div class="reply-item mb-4 {{ $reply->is_admin ? 'admin-reply' : 'user-reply' }}">
                        <div class="d-flex {{ $reply->is_admin ? 'justify-content-end' : '' }}">
                            <div class="{{ $reply->is_admin ? 'bg-primary text-white' : 'bg-light' }} p-3 rounded-3" style="max-width: 85%;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>
                                        <i class="bi bi-{{ $reply->is_admin ? 'shield-shaded' : 'person' }} me-1"></i>
                                        {{ $reply->sender_name }}
                                    </strong>
                                    <small class="{{ $reply->is_admin ? 'text-white-50' : 'text-muted' }} ms-3">
                                        <i class="bi bi-clock me-1"></i>{{ $reply->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                <p class="mb-0">{{ $reply->message }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-chat-square-text fs-1 opacity-50 mb-2 d-block"></i>
                        <p class="mb-0">No replies yet. Be the first to respond!</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Reply Form --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-send me-2"></i>Send Reply
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.messages.reply', $message->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="5" placeholder="Type your reply here..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i>Send Reply
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            {{-- Quick Replies --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning-charge me-2 text-secondary"></i>Quick Replies
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($quickReplies as $index => $reply)
                        <button class="list-group-item list-group-item-action quick-reply-btn border-0 py-3" data-reply="{{ $reply }}">
                            <i class="bi bi-reply me-2 text-primary"></i>
                            <span class="small">{{ Str::limit($reply, 60) }}</span>
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-person-badge me-2 text-secondary"></i>Contact Information
                    </h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center">
                            <i class="bi bi-person text-primary me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Name</small>
                                <span class="fw-semibold">{{ $message->name }}</span>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="bi bi-envelope text-success me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <a href="mailto:{{ $message->email }}" class="text-decoration-none">{{ $message->email }}</a>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="bi bi-calendar text-info me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Submitted</small>
                                <span>{{ $message->created_at->format('M d, Y h:i A') }}</span>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="bi bi-globe text-warning me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">IP Address</small>
                                <span><code>{{ $message->ip_address }}</code></span>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="bi bi-display text-danger me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Browser</small>
                                <span class="small">{{ Str::limit($message->user_agent, 50) }}</span>
                            </div>
                        </li>
                        @if($message->read_at)
                        <li class="list-group-item d-flex align-items-center">
                            <i class="bi bi-check2-circle text-success me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Read</small>
                                <span>{{ $message->read_at->diffForHumans() }}</span>
                            </div>
                        </li>
                        @endif
                        @if($message->replied_at)
                        <li class="list-group-item d-flex align-items-center">
                            <i class="bi bi-reply-all text-primary me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Replied</small>
                                <span>{{ $message->replied_at->diffForHumans() }}</span>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            {{-- Actions --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-tools me-2 text-secondary"></i>Actions
                    </h5>
                </div>
                <div class="card-body">
                    <button class="btn btn-outline-primary w-100 mb-2" onclick="copyToClipboard('{{ $message->email }}')">
                        <i class="bi bi-copy me-1"></i>Copy Email
                    </button>
                    <a href="mailto:{{ $message->email }}" class="btn btn-outline-success w-100 mb-2">
                        <i class="bi bi-envelope me-1"></i>Open in Mail Client
                    </a>
                    <button class="btn btn-outline-warning w-100" onclick="markAsSpam({{ $message->id }})">
                        <i class="bi bi-flag me-1"></i>Mark as Spam
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
    // Quick reply functionality
    $('.quick-reply-btn').click(function(){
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
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if(result.isConfirmed){
            $.ajax({
                url: `/admin/messages/${id}`,
                method: 'DELETE',
                data: {_token: '{{ csrf_token() }}'},
                success: function(){
                    window.location.href = '{{ route("admin.messages.index") }}';
                },
                error: function(){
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
        if(result.isConfirmed){
            $.ajax({
                url: `/admin/messages/${id}/spam`,
                method: 'POST',
                data: {_token: '{{ csrf_token() }}'},
                success: function(){
                    Swal.fire('Marked!', 'Message marked as spam.', 'success').then(() => {
                        window.location.href = '{{ route("admin.messages.index") }}';
                    });
                },
                error: function(){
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
});
</script>
@endif
@endsection