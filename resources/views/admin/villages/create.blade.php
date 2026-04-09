@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Add Village
                    </h5>
                </div>

                <div class="card-body">

                    {{-- Laravel backend alert --}}
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('villages.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Province --}}
                        <div class="mb-3">
                            <label class="form-label">Province</label>
                            <select name="province_id" id="province" class="form-control">
                                <option value="">Select Province</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- District --}}
                        <div class="mb-3">
                            <label class="form-label">District</label>
                            <select name="district_id" id="district" class="form-control">
                                <option value="">Select District</option>
                            </select>
                        </div>

                        {{-- Village Name --}}
                        <div class="mb-3">
                            <label class="form-label">Village Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        {{-- Save Button --}}
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Save
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Dynamic District Loading (existing JS preserved) -->
<script>
document.getElementById('province_select')?.addEventListener('change', function(){
    let provinceId = this.value;
    fetch('/api/province/'+provinceId+'/districts')
    .then(res => res.json())
    .then(data => {
        let districtSelect = document.getElementById('district_select');
        districtSelect.innerHTML = '<option value="">Select District</option>';
        data.forEach(function(district){
            let option = document.createElement('option');
            option.value = district.id;
            option.text = district.name;
            districtSelect.appendChild(option);
        });
    });
});

document.getElementById('province')?.addEventListener('change', function () {

    let provinceId = this.value;
    let districtDropdown = document.getElementById('district');

    districtDropdown.innerHTML = '<option value="">Loading...</option>';

    if (provinceId) {
        fetch('/get-districts/' + provinceId)
            .then(response => response.json())
            .then(data => {

                districtDropdown.innerHTML = '<option value="">Select District</option>';

                data.forEach(function (district) {
                    districtDropdown.innerHTML += 
                        `<option value="${district.id}">${district.name}</option>`;
                });
            });
    } else {
        districtDropdown.innerHTML = '<option value="">Select District</option>';
    }
});
</script>
@endsection
