@extends('admin.dashboard')



@section('content')
<div class="container-fluid py-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom">
            <h5 class="fw-bold mb-0">Create New Report</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.reports.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <!-- Title -->
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">Report Title</label>
                        <input type="text" 
                               name="title"
                               value="{{ old('title') }}"
                               class="form-control @error('title') is-invalid @enderror"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Publish Date -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Publish Date</label>
                        <input type="date"
                               name="published_at"
                               value="{{ old('published_at') }}"
                               class="form-control @error('published_at') is-invalid @enderror"
                               required>
                        @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Cover Image (Optional)</label>
                        <input type="file"
                               name="image"
                               id="imageInput"
                               accept="image/*"
                               class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-3">
                            <img id="previewImage"
                                 src="https://via.placeholder.com/400x250?text=Image+Preview"
                                 class="img-fluid rounded shadow-sm">
                        </div>
                    </div>

                    <!-- Document -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Upload PDF Document</label>
                        <input type="file"
                               name="document"
                               id="pdfInput"
                               accept="application/pdf"
                               class="form-control @error('document') is-invalid @enderror"
                               required>
                        @error('document')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-3">
                            <p class="text-muted small mb-0">
                                Selected File: <span id="pdfName">None</span>
                            </p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-semibold">Report Description</label>
                        <textarea name="description"
                                  rows="6"
                                  class="form-control @error('description') is-invalid @enderror"
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.reports.index') }}" 
                       class="btn btn-secondary">
                        Back
                    </a>

                    <button type="submit" 
                            class="btn btn-primary px-4">
                        Save Report
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
document.getElementById('imageInput').addEventListener('change', function(event){
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('previewImage').src = reader.result;
    }
    if(event.target.files[0]){
        reader.readAsDataURL(event.target.files[0]);
    }
});

document.getElementById('pdfInput').addEventListener('change', function(event){
    if(event.target.files.length > 0){
        document.getElementById('pdfName').innerText = event.target.files[0].name;
    }
});
</script>
@endsection