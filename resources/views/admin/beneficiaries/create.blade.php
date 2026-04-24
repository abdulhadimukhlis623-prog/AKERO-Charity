{{-- resources/views/admin/beneficiaries/create.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">Add New Beneficiary</h4>
        </div>
        <div class="card-body">
            <form id="beneficiaryForm" action="{{ route('beneficiaries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    {{-- Left Column --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" required>
                            <small class="text-danger error-full_name"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Father Name *</label>
                            <input type="text" name="father_name" class="form-control" required>
                            <small class="text-danger error-father_name"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Date of Birth *</label>
                            <input type="date" name="date_of_birth" class="form-control" required>
                            <small class="text-danger error-date_of_birth"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Gender *</label>
                            <select name="gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            <small class="text-danger error-gender"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Tazkira Number *</label>
                            <input type="text" name="tazkira_number" class="form-control" required>
                            <small class="text-danger error-tazkira_number"></small>
                        </div>
                    </div>
                    
                    {{-- Right Column --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Province *</label>
                            <select name="province_id" id="province_id" class="form-select" required>
                                <option value="">Select Province</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-danger error-province_id"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">District *</label>
                            <select name="district_id" id="district_id" class="form-select" required disabled>
                                <option value="">First select province</option>
                            </select>
                            <small class="text-danger error-district_id"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Village</label>
                            <select name="village_id" id="village_id" class="form-select" disabled>
                                <option value="">First select district</option>
                            </select>
                            <small class="text-danger error-village_id"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone_number" class="form-control">
                            <small class="text-danger error-phone_number"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <small class="text-danger error-photo"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Registered By *</label>
                            <select name="registered_by" class="form-select" required>
                                <option value="">Select Staff</option>
                                @foreach($staff as $staffMember)
                                    <option value="{{ $staffMember->id }}">
                                        {{ $staffMember->first_name }} {{ $staffMember->last_name }} - {{ $staffMember->position }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-danger error-registered_by"></small>
                        </div>
                    </div>
                </div>
                
                <div class="mt-3">
                    <button type="submit" class="btn btn-success">Save Beneficiary</button>
                    <a href="{{ route('beneficiaries.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Dynamic districts and villages
document.getElementById('province_id').addEventListener('change', function() {
    let provinceId = this.value;
    let districtSelect = document.getElementById('district_id');
    let villageSelect = document.getElementById('village_id');
    
    if (provinceId) {
        fetch(`/admin/get-districts/${provinceId}`)
            .then(res => res.json())
            .then(data => {
                districtSelect.innerHTML = '<option value="">Select District</option>';
                data.forEach(district => {
                    districtSelect.innerHTML += `<option value="${district.id}">${district.name}</option>`;
                });
                districtSelect.disabled = false;
                villageSelect.innerHTML = '<option value="">First select district</option>';
                villageSelect.disabled = true;
            });
    } else {
        districtSelect.disabled = true;
        villageSelect.disabled = true;
    }
});

document.getElementById('district_id').addEventListener('change', function() {
    let districtId = this.value;
    let villageSelect = document.getElementById('village_id');
    
    if (districtId) {
        fetch(`/admin/get-villages/${districtId}`)
            .then(res => res.json())
            .then(data => {
                villageSelect.innerHTML = '<option value="">Select Village</option>';
                data.forEach(village => {
                    villageSelect.innerHTML += `<option value="${village.id}">${village.name}</option>`;
                });
                villageSelect.disabled = false;
            });
    } else {
        villageSelect.disabled = true;
    }
});

// Form submission
document.getElementById('beneficiaryForm').addEventListener('submit', function(e) {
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
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                timer: 1500,
                showConfirmButton: false
            });
            setTimeout(() => {
                window.location.href = '{{ route("beneficiaries.index") }}';
            }, 1500);
        } else {
            if (data.errors) {
                document.querySelectorAll('[class^="error-"]').forEach(el => el.textContent = '');
                for (let [key, messages] of Object.entries(data.errors)) {
                    let errorEl = document.querySelector(`.error-${key}`);
                    if (errorEl) errorEl.textContent = messages[0];
                }
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        }
    })
    .catch(err => {
        Swal.fire('Error', 'Server error', 'error');
    });
});
</script>
@endsection