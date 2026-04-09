@extends('admin.dashboard')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Add New Staff</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.staff.store') }}" 
              method="POST" 
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <!-- Province -->
                <div class="col-md-6 mb-3">
                    <label>Province *</label>
                    <select name="province_id" id="province" 
                            class="form-control" required>
                        <option value="">Select Province</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}"
                                {{ old('province_id') == $province->id ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('province_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- District -->
                <div class="col-md-6 mb-3">
                    <label>District *</label>
                    <select name="district_id" id="district" 
                            class="form-control" required>
                        <option value="">Select District</option>
                    </select>
                    @error('district_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label>First Name *</label>
                    <input type="text" name="first_name" 
                           class="form-control"
                           value="{{ old('first_name') }}" required>
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" 
                           class="form-control"
                           value="{{ old('last_name') }}" required>
                </div>

                <!-- Position -->
                <div class="col-md-6 mb-3">
                    <label>Position *</label>
                    <input type="text" name="position" 
                           class="form-control"
                           value="{{ old('position') }}" required>
                </div>

                <!-- Salary -->
                <div class="col-md-6 mb-3">
                    <label>Salary</label>
                    <input type="number" step="0.01" name="salary"
                           class="form-control"
                           value="{{ old('salary') }}">
                </div>

                <!-- Phone -->
                <div class="col-md-6 mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="{{ old('phone') }}">
                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email') }}">
                </div>

                <!-- Hire Date -->
                <div class="col-md-6 mb-3">
                    <label>Hire Date</label>
                    <input type="date" name="hire_date"
                           class="form-control"
                           value="{{ old('hire_date') }}">
                </div>

                <!-- Status -->
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <!-- Photo -->
                <div class="col-md-6 mb-3">
                    <label>Photo</label>
                    <input type="file" name="photo"
                           class="form-control"
                           accept="image/*"
                           onchange="previewImage(event)">
                </div>

                <div class="col-md-6 mb-3">
                    <img id="preview" width="100"/>
                </div>

            </div>

            <button type="submit" class="btn btn-success">
                Save Staff
            </button>

            <a href="{{ route('admin.staff.index') }}" 
               class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>
</div>
<script>
document.getElementById('province').addEventListener('change', function () {

    let provinceId = this.value;
    let district = document.getElementById('district');

    district.innerHTML = '<option>Loading...</option>';

    fetch('/admin/get-districts/' + provinceId)
        .then(response => response.json())
        .then(data => {

            district.innerHTML = '<option value="">Select District</option>';

            data.forEach(function(item){
                district.innerHTML += 
                    `<option value="${item.id}">
                        ${item.name}
                    </option>`;
            });
        });
});

function previewImage(event) {
    let reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection
