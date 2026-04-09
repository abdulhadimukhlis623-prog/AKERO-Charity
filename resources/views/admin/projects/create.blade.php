@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-3 px-md-4">

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h4 class="mb-0 fw-bold text-primary">Create New Project</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" id="projectForm">
                    
                        @csrf

                        <div class="row g-4">

                            {{-- LEFT SIDE --}}
                            <div class="col-md-8">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Project Title *</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Enter project title">
                                    @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Sector *</label>
                                    <select name="category_id" class="form-select">
                                        <option value="">Select Sector</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Donor *</label>
                                    <select name="donor_id" class="form-select">
                                        <option value="">Select Donor</option>
                                        @foreach($donors as $donor)
                                            <option value="{{ $donor->id }}">
                                                {{ $donor->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Short Description</label>
                                    <textarea name="short_description" class="form-control" rows="3" placeholder="Brief summary">{{ old('short_description') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Full Description *</label>
                                    <textarea name="full_description" class="form-control" rows="5" placeholder="Detailed description">{{ old('full_description') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Project Details (Long Text)</label>
                                    <textarea name="details_text" class="form-control" rows="6" placeholder="Extra project details">{{ old('details_text') }}</textarea>
                                </div>

                            </div>

                            {{-- RIGHT SIDE --}}
           <div class="col-md-4">

<div class="mb-3">
<label class="form-label fw-semibold">Start Date *</label>
<input type="date" name="start_date" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">End Date</label>
<input type="date" name="end_date" class="form-control">
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Beneficiaries *</label>
<input type="number" name="beneficiaries" class="form-control" min="1" required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Project Image</label>
<input type="file" name="image" class="form-control">
</div>

</div>

                        {{-- Provinces --}}
                        <div class="mt-4">
                            <label class="form-label fw-bold mb-2">Implementation Provinces *</label>

                            <div class="row g-2">
                                @foreach($provinces as $province)
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        <div class="form-check border rounded p-2">
                                            <input type="checkbox"
                                                   name="provinces[]"
                                                   value="{{ $province->id }}"
                                                   class="form-check-input"
                                                   id="province{{ $province->id }}">
                                            <label class="form-check-label" for="province{{ $province->id }}">
                                                {{ $province->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button class="btn btn-success px-4">Save Project</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('projectForm').addEventListener('submit', function(e){
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if(data.success){
            showSuccess(data.message);
            setTimeout(() => {
                window.location.href = "{{ route('projects.index') }}";
            }, 1000);
        }else{

            if(data.errors){
                let messages = Object.values(data.errors).flat();
                showError(messages.join('\n'));
            }else{
                showError(data.message);
            }
        }

    })
    .catch(() => showError("Server Error"));
});

function showSuccess(message){
    Swal.fire({
        icon:'success',
        title:'Success',
        text:message,
        timer:1500,
        showConfirmButton:false
    });
}

function showError(message){
    Swal.fire({
        icon:'error',
        title:'Error',
        text:message
    });
}
</script>
@endsection