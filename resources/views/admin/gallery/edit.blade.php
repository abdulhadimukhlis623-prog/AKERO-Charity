@extends('admin.dashboard')

@section('content')
<div class="container">
    <div class="card shadow p-4">
        <h4 class="mb-4">Edit Gallery</h4>

        <form action="{{ route('gallery.update',$gallery->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- Category Dropdown --}}
                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <select name="category_id" id="category" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ $gallery->category_id == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Project Dropdown --}}
                <div class="col-md-6 mb-3">
                    <label>Project</label>
                    <select name="project_id" id="project" class="form-control" required>
                        @if($gallery->project)
                            <option value="{{ $gallery->project->id }}">{{ $gallery->project->title }}</option>
                        @else
                            <option value="">Select Project</option>
                        @endif
                    </select>
                </div>

                {{-- Title --}}
                <div class="col-md-6 mb-3">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ $gallery->title }}" class="form-control" required>
                </div>

                {{-- Status --}}
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $gallery->status ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$gallery->status ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Description --}}
                <div class="col-md-12 mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control">{{ $gallery->description }}</textarea>
                </div>

                {{-- Add New Images --}}
                <div class="col-md-12 mb-3">
                    <label>Add More Images</label>
                    <input type="file" name="images[]" multiple class="form-control">
                </div>

                {{-- Existing Images Preview --}}
                <div class="col-md-12 mb-3">
                    <label>Existing Images</label>
                    <div class="row mt-2">
                        @if($gallery->images)
                            @foreach($gallery->images as $img)
                                <div class="col-md-2 mb-3">
                                    <img src="/{{ $img }}" class="img-fluid rounded shadow">
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

            </div>

            <button class="btn btn-primary mt-3">Update Gallery</button>
        </form>
    </div>
</div>

{{-- Dynamic Category → Project --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.getElementById('category');
    const projectSelect = document.getElementById('project');

    categorySelect.addEventListener('change', function() {
        const categoryId = this.value;

        projectSelect.innerHTML = '<option>Loading...</option>';

        if(!categoryId) {
            projectSelect.innerHTML = '<option value="">Select Project</option>';
            return;
        }

        fetch(`/admin/get-projects/${categoryId}`)
            .then(response => {
                if(!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                projectSelect.innerHTML = '<option value="">Select Project</option>';
                if(data.length === 0) {
                    projectSelect.innerHTML = '<option value="">No Projects Found</option>';
                }
                data.forEach(project => {
                    const option = document.createElement('option');
                    option.value = project.id;
                    option.text = project.title;
                    projectSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error loading projects:', error);
                projectSelect.innerHTML = '<option value="">Error loading projects</option>';
            });
    });
});
</script>
@endsection