@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        Edit Village
                    </h5>
                </div>

                <div class="card-body">

                    {{-- Backend error --}}
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form id="editVillageForm"
                          action="{{ route('villages.update', $village->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        {{-- Province --}}
                        <div class="mb-3">
                            <label class="form-label">Province <span class="text-danger">*</span></label>
                            <select id="province_select" class="form-control" required>
                                <option value="">Select Province</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}"
                                        {{ $village->district->province->id == $province->id ? 'selected' : '' }}>
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- District --}}
                        <div class="mb-3">
                            <label class="form-label">District <span class="text-danger">*</span></label>
                            <select name="district_id"
                                    id="district_select"
                                    class="form-control"
                                    required>
                                <option value="{{ $village->district->id }}">
                                    {{ $village->district->name }}
                                </option>
                            </select>
                        </div>

                        {{-- Village name --}}
                        <div class="mb-3">
                            <label class="form-label">Village Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   id="village_name"
                                   class="form-control"
                                   value="{{ $village->name }}">
                        </div>

                        {{-- Current image --}}
                        <div class="mb-3">
                            <label class="form-label">Current Image</label><br>
                            @if($village->image)
                                <img src="{{ asset('storage/'.$village->image) }}"
                                     class="img-thumbnail"
                                     width="120">
                            @else
                                <span class="text-muted">No image uploaded</span>
                            @endif
                        </div>

                        {{-- Change image --}}
                        <div class="mb-3">
                            <label class="form-label">Change Image</label>
                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   accept="image/*">
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ $village->status ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ !$village->status ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Village
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ================= JavaScript ================= --}}
<script>
/* Dynamic district loading */
document.getElementById('province_select').addEventListener('change', function () {
    let provinceId = this.value;
    let districtSelect = document.getElementById('district_select');

    districtSelect.innerHTML = '<option value="">Loading...</option>';

    if (!provinceId) {
        districtSelect.innerHTML = '<option value="">Select District</option>';
        return;
    }

    fetch('/api/province/' + provinceId + '/districts')
        .then(res => res.json())
        .then(data => {
            districtSelect.innerHTML = '<option value="">Select District</option>';
            data.forEach(district => {
                let option = document.createElement('option');
                option.value = district.id;
                option.textContent = district.name;
                districtSelect.appendChild(option);
            });
        });
});

/* Form validation */
document.getElementById('editVillageForm').addEventListener('submit', function (e) {

    let province = document.getElementById('province_select').value;
    let district = document.getElementById('district_select').value;
    let name = document.getElementById('village_name').value.trim();

    if (province === '') {
        alert('Please select a province');
        e.preventDefault();
        return;
    }

    if (district === '') {
        alert('Please select a district');
        e.preventDefault();
        return;
    }

    if (name === '') {
        alert('Village name is required');
        e.preventDefault();
        return;
    }

    if (name.length < 3) {
        alert('Village name must be at least 3 characters');
        e.preventDefault();
        return;
    }
});
</script>
@endsection
