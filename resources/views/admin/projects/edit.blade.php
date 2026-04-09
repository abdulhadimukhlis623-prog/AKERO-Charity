@extends('admin.dashboard')

@section('content')
<div class="container">
    <div class="card shadow-sm p-4">
        <h3 class="mb-4">Edit Project</h3>

        <form action="{{ route('projects.update',$project->id) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              id="projectEditForm">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- LEFT SIDE --}}
                <div class="col-md-8">

                    <div class="mb-3">
                        <label class="form-label">Project Title *</label>
                        <input type="text" name="title"
                               value="{{ old('title',$project->title) }}"
                               class="form-control">
                        <small class="text-danger error-title"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sector *</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select Sector</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                {{ $project->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Donor *</label>
                        <select name="donor_id" class="form-control">
                            <option value="">Select Donor</option>
                            @foreach($donors as $donor)
                                <option value="{{ $donor->id }}"
                                {{ $project->donor_id == $donor->id ? 'selected' : '' }}>
                                    {{ $donor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Short Description</label>
                        <textarea name="short_description" class="form-control" rows="3">
{{ old('short_description',$project->short_description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Full Description *</label>
                        <textarea name="full_description" class="form-control" rows="5">
{{ old('full_description',$project->full_description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Project Details</label>
                        <textarea name="details_text" class="form-control" rows="6">
{{ old('details_text',$project->details_text) }}</textarea>
                    </div>

                </div>

                {{-- RIGHT SIDE --}}
                <div class="col-md-4">

                    <div class="mb-3">
                        <label>Start Date *</label>
                        <input type="date" name="start_date"
                               value="{{ old('start_date',$project->start_date) }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>End Date</label>
                        <input type="date" name="end_date"
                               value="{{ old('end_date',$project->end_date) }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Beneficiaries *</label>
                        <input type="number" name="beneficiaries"
                               value="{{ old('beneficiaries',$project->beneficiaries) }}"
                               class="form-control" min="1">
                    </div>

                    <div class="mb-3">
                        <label>Project Image</label>
                        <input type="file" name="image" class="form-control">

                        @if($project->image)
                        <img src="{{ asset('storage/'.$project->image) }}"
                             class="img-fluid mt-2 rounded" width="150">
                        @endif
                    </div>

                </div>

                {{-- Provinces --}}
                <div class="mt-4">
                    <label class="fw-bold">Implementation Provinces *</label>
                    <div class="row mt-2">
                        @foreach($provinces as $province)
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input type="checkbox"
                                           name="provinces[]"
                                           value="{{ $province->id }}"
                                           class="form-check-input"
                                    {{ $project->provinces->contains($province->id) ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        {{ $province->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-success">Update Project</button>
                    <a href="{{ route('projects.index') }}" 
                       class="btn btn-secondary">Cancel</a>
                </div>

            </div>
        </form>
    </div>
</div>
<script>
document.getElementById('projectEditForm').addEventListener('submit', function(e){
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async (res) => {

        let data;

        try {
            data = await res.json();
        } catch (e) {
            showError("Invalid server response");
            return;
        }

        // ✅ SUCCESS
        if (res.status === 200 && data.success) {
            showSuccess(data.message);

            setTimeout(() => {
                window.location.href = "{{ route('projects.index') }}";
            }, 1000);
        }

        // ❌ VALIDATION ERROR
        else if (res.status === 422) {
            let messages = Object.values(data.errors).flat().join('\n');
            showError(messages);
        }

        // ❌ OTHER ERROR
        else {
            showError(data.message || "Something went wrong");
        }

    })
    .catch((err) => {
        console.log(err);
        showError("Server Error");
    });
});
</script>

@endsection