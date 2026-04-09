@extends('admin.dashboard')

@section('content')
<div class="container my-5">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Create New Gallery</h4>
        </div>
        <div class="card-body p-4">

            <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">

                    <!-- Category Select -->
                    <div class="col-md-6">
                        <label for="category" class="form-label fw-bold">Category</label>
                        <select name="category_id" id="category" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Project Select -->
                    <div class="col-md-6">
                        <label for="project" class="form-label fw-bold">Project</label>
                        <select name="project_id" id="project" class="form-select" required>
                            <option value="">Select Project</option>
                        </select>
                    </div>

                    <!-- Title -->
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-bold">Title</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Enter gallery title" required>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-bold">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label for="description" class="form-label fw-bold">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="4" placeholder="Write a short description..."></textarea>
                    </div>

                    <!-- Images -->
                    <div class="col-12">
                        <label for="images" class="form-label fw-bold">Upload Images</label>
                        <input type="file" name="images[]" id="images" multiple class="form-control">
                        <small class="text-muted">You can select multiple images at once. Allowed formats: jpg, png, jpeg.</small>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-4 d-flex justify-content-end">
                    <a href="{{ route('gallery.index') }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success">Save Gallery</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- JS: Load Projects Dynamically -->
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

<!-- Optional: Additional Styles for Better UX -->
<style>
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    .form-label {
        font-size: 0.95rem;
    }
    .btn-success {
        min-width: 120px;
    }
    @media (max-width: 576px) {
        .card {
            padding: 0.5rem;
        }
    }
</style>
@endsection