@extends('admin.dashboard')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Edit Staff</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.staff.update',$staff->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row">

                <!-- Province -->
                <div class="col-md-6 mb-3">
                    <label>Province *</label>
                    <select name="province_id" id="province"
                            class="form-control" required>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}"
                                {{ $staff->province_id == $province->id ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- District -->
                <div class="col-md-6 mb-3">
                    <label>District *</label>
                    <select name="district_id" id="district"
                            class="form-control" required>
                        @foreach($districts as $district)
                            <option value="{{ $district->id }}"
                                {{ $staff->district_id == $district->id ? 'selected' : '' }}>
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label>First Name *</label>
                    <input type="text" name="first_name"
                           class="form-control"
                           value="{{ $staff->first_name }}" required>
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label>Last Name *</label>
                    <input type="text" name="last_name"
                           class="form-control"
                           value="{{ $staff->last_name }}" required>
                </div>

                <!-- Position -->
                <div class="col-md-6 mb-3">
                    <label>Position *</label>
                    <input type="text" name="position"
                           class="form-control"
                           value="{{ $staff->position }}" required>
                </div>

                <!-- Salary -->
                <div class="col-md-6 mb-3">
                    <label>Salary</label>
                    <input type="number" step="0.01" name="salary"
                           class="form-control"
                           value="{{ $staff->salary }}">
                </div>

                <!-- Photo -->
                <div class="col-md-6 mb-3">
                    <label>Photo</label>
                    <input type="file" name="photo"
                           class="form-control"
                           accept="image/*">
                </div>

                <div class="col-md-6 mb-3">
                    @if($staff->photo)
                        <img src="{{ asset('storage/'.$staff->photo) }}"
                             width="100">
                    @endif
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Update Staff
            </button>

        </form>

    </div>
</div>

@endsection
