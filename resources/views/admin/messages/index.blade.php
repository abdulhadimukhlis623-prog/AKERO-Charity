@extends('admin.dashboard')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">
        <h4 class="fw-bold text-primary">Inbox Messages</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle" id="example">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($messages as $key => $msg)
                    <tr class="{{ $msg->status == 'unread' ? 'table-warning' : '' }}">
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $msg->name }}</td>
                        <td>{{ Str::limit($msg->subject, 30) }}</td>

                        <td>
                            @if($msg->status == 'unread')
                                <span class="badge bg-danger">Unread</span>
                            @elseif($msg->status == 'read')
                                <span class="badge bg-primary">Read</span>
                            @else
                                <span class="badge bg-success">Replied</span>
                            @endif
                        </td>

                        <td>{{ $msg->created_at->diffForHumans() }}</td>

                        <td>
                            <a href="{{ route('admin.messages.show', $msg->id) }}" 
                               class="btn btn-sm btn-info">
                               View
                            </a>

                            <form action="{{ route('admin.messages.destroy', $msg->id) }}" 
                                  method="POST" 
                                  class="d-inline deleteForm">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center">No messages found</td>
                    </tr>
                @endforelse
                </tbody>

            </table>

           

        </div>
    </div>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.deleteForm').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        })
    });
});
</script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Deleted!',
        text: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif
@endsection