@extends('admin.dashboard')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">
        <h4 class="fw-bold text-primary">Procurement List</h4>
        <a href="{{ route('admin.procurements.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Procurement
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle" id="example">
                <thead class="table-light">
                    <tr>
                        <th>Reference</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Publish</th>
                        <th>Closing</th>
                        <th>Status</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($procurements as $item)
                        <tr>
                            <td>{{ $item->reference }}</td>
                            <td>{{ Str::limit($item->title, 40) }}</td>
                            <td>{{ $item->type }}</td>
<td>{{ \Carbon\Carbon::parse($item->publish_date)->format('M d, Y') }}</td>
<td>{{ \Carbon\Carbon::parse($item->closing_date)->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $item->computed_status == 'Open' ? 'success' : 'danger' }}">
                                    {{ $item->computed_status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.procurements.show', $item) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('admin.procurements.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                              <form action="{{ route('admin.procurements.destroy', $item) }}" 
      method="POST" class="deleteForm d-inline">
    @csrf 
    @method('DELETE')

    <button type="submit" class="btn btn-sm btn-danger">
        Delete
    </button>
</form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


        </div>
    </div>

</div>
<script>
document.querySelectorAll('.deleteForm').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to undo this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endsection