@extends('admin.dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Edit Who We Are</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('who-we-are.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- LEFT SIDE --}}
                    <div class="col-lg-8 col-md-12">

                        {{-- Title --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Title</label>
                            <input type="text"
                                   name="title"
                                   value="{{ old('title', $data->title) }}"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="Enter main title">

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description"
                                      rows="8"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Enter full description">{{ old('description', $data->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="status"
                                   value="1"
                                   {{ $data->status ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Active Status
                            </label>
                        </div>

                    </div>

                    {{-- RIGHT SIDE --}}
                    <div class="col-lg-4 col-md-12">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Image</label>
                            <input type="file"
                                   name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   onchange="previewImage(event)">

                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Preview --}}
                        <div class="text-center mt-3">
                            <img id="imagePreview"
                                 src="{{ $data->image ? asset('uploads/who_we_are/'.$data->image) : 'https://via.placeholder.com/300x200?text=No+Image' }}"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height: 250px;">
                        </div>

                    </div>

                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        Update Content
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

{{-- SweetAlert CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Image Preview --}}
<script>
function previewImage(event) {
    let reader = new FileReader();
    reader.onload = function(){
        document.getElementById('imagePreview').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

{{-- SweetAlert Messages --}}
<script>
    // ✅ Success Message
   @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    });
@endif

    // ❌ Error Message
 @if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: '{{ session('error') }}',
        timer: 2500,
        showConfirmButton: false
    });
@endif

    // ❗ Validation Errors
 @if ($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        timer: 3000,
        showConfirmButton: false
    });
@endif
</script>

@endsection