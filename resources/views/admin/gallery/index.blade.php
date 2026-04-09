@extends('admin.dashboard')

@section('content')
<div class="container my-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Galleries</h3>
        <a href="{{ route('gallery.create') }}" class="btn btn-primary">Add New Gallery</a>
    </div>

    <!-- Gallery Table -->
    <div class="card shadow-sm border-0 rounded">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle" id="example">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Image</th>
                            <th scope="col">Category</th>
                            <th scope="col">Project</th>
                            <th scope="col">Total Images</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($galleries as $g)
                        <tr>
                            <td>
                                <img src="/{{ $g->cover_image }}" class="img-thumbnail" width="80" alt="Gallery Cover">
                            </td>
                            <td>{{ $g->category->name }}</td>
                            <td>{{ $g->project->title }}</td>
                            <td>{{ is_array($g->images) ? count($g->images) : 0 }}</td>
                            <td>
                                <span class="badge bg-{{ $g->status ? 'success' : 'danger' }}">
                                    {{ $g->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('gallery.show', $g->id) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('gallery.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('gallery.destroy', $g->id) }}">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if(count($galleries) == 0)
                        <tr>
                            <td colspan="6" class="text-center text-muted">No galleries found.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Optional CSS for small adjustments -->
<style>
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }
    @media (max-width: 576px) {
        table thead {
            font-size: 0.85rem;
        }
    }
</style>
@endsection