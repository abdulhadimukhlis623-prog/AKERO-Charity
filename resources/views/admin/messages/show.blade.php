@extends('admin.dashboard')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h4 class="fw-bold text-primary mb-0">Message Details</h4>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header  text-white">
            <h5 class="mb-0">{{ $message->subject }}</h5>
        </div>

        <div class="card-body">

            <!-- ORIGINAL MESSAGE -->
            <div class="mb-4 p-3 rounded bg-light border-start border-4 border-primary">
                <div class="d-flex justify-content-between flex-wrap">
                    <strong>{{ $message->name }} <span class="text-muted small">(User)</span></strong>
                    <small class="text-muted">{{ $message->created_at->diffForHumans() }}</small>
                </div>
                <p class="mt-2 mb-0">{{ $message->message }}</p>
            </div>

            <!-- REPLIES THREAD -->
            <div class="mb-4">
                @forelse($message->replies as $reply)

                    <div class="mb-3 p-3 rounded shadow-sm
                        {{ $reply->is_admin ? 'bg-white border-end border-4 border-success ms-auto text-end' : 'bg-light border-start border-4 border-secondary me-auto' }}"
                        style="max-width: 75%;">

                        <div class="d-flex justify-content-between flex-wrap">
                            <strong>
                                {{ $reply->is_admin ? 'Admin' : 'User' }}
                            </strong>
                            <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                        </div>

                        <p class="mt-2 mb-0">{{ $reply->message }}</p>
                    </div>

                @empty
                    <p class="text-muted">No replies yet.</p>
                @endforelse
            </div>

            <hr>

            <!-- REPLY FORM -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h6 class="mb-3 text-success">Send Reply</h6>

                    <form action="{{ route('admin.messages.reply', $message->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="4" placeholder="Write your reply..." required></textarea>
                        </div>

                        <button class="btn btn-success px-4">
                            <i class="fas fa-paper-plane"></i> Send Reply
                        </button>
                    </form>

                </div>
            </div>

        </div>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: "{{ session('success') }}",
    timer: 2000, // ⏱ 2 seconds
    showConfirmButton: false
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Validation Error',
    text: "{{ session('error') }}",
    timer: 2500,
    showConfirmButton: false
});
</script>
@endif
@endsection