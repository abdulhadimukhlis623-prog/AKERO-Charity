@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-3 px-md-4">

    <div class="row justify-content-center">
        <div class="col-xl-11">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 fw-bold text-primary">Projects List</h4>
                    <a href="{{ route('projects.create') }}" class="btn btn-primary">
                        + Add Project
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="example">

                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Sector</th>
                                    <th>Donor</th>
                                    <th class="text-center">Beneficiaries</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($projects as $project)
                                <tr>
                                    <td class="fw-semibold">{{ $project->title }}</td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $project->category->name }}
                                        </span>
                                    </td>

                                    <td>{{ $project->donor->name }}</td>

                                    <td class="text-center">
                                        {{ number_format($project->beneficiaries) }}
                                    </td>

                                    <td class="text-center">
                                        @if($project->status == 'ongoing')
                                            <span class="badge bg-success">Ongoing</span>
                                        @elseif($project->status == 'completed')
                                            <span class="badge bg-primary">Completed</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Planned</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('projects.show',$project->id) }}" class="btn btn-outline-info btn-sm">
                                                View
                                            </a>

                                            <a href="{{ route('projects.edit',$project->id) }}" class="btn btn-outline-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('projects.destroy',$project->id) }}" method="POST" class="deleteForm">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach

                                @if($projects->count() == 0)
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No projects found.
                                    </td>
                                </tr>
                                @endif
                            </tbody>

                        </table>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

{{-- SweetAlert Script --}}
<script>
document.querySelectorAll('.deleteForm').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "This project will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {

            if (result.isConfirmed) {

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                })
                .then(async res => {
                    let data = await res.json();

                    if(res.ok){
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message || 'Project deleted successfully',
                            timer: 1500,
                            showConfirmButton: false
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 1500);

                    }else{
                        Swal.fire('Error', data.message || 'Delete failed', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Server Error', 'error');
                });

            }

        });
    });
});
</script>

@endsection