@extends('admin.dashboard')

@section('content')
<div class="container-fluid">

<h4 class="mb-4">Edit Beneficiary</h4>

<form method="POST" action="{{ route('beneficiaries.update',$beneficiary->id) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row">

{{-- LEFT SIDE --}}
<div class="col-md-6">

<div class="mb-3">
<label>Full Name *</label>
<input type="text" name="full_name" value="{{ old('full_name',$beneficiary->full_name) }}" class="form-control">
</div>

<div class="mb-3">
<label>Father Name</label>
<input type="text" name="father_name" value="{{ old('father_name',$beneficiary->father_name) }}" class="form-control">
</div>

<div class="mb-3">
<label>Tazkira Number *</label>
<input type="text" name="tazkira_number" value="{{ old('tazkira_number',$beneficiary->tazkira_number) }}" class="form-control">
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" value="{{ old('phone',$beneficiary->phone) }}" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option value="1" {{ $beneficiary->status == 1 ? 'selected' : '' }}>Active</option>
<option value="0" {{ $beneficiary->status == 0 ? 'selected' : '' }}>Inactive</option>
</select>
</div>

</div>

{{-- RIGHT SIDE --}}
<div class="col-md-6">

<div class="mb-3">
<label>Province *</label>
<select name="province_id" id="province" class="form-control">
<option value="">Select</option>
@foreach($provinces as $p)
<option value="{{ $p->id }}" {{ $beneficiary->province_id == $p->id ? 'selected' : '' }}>
{{ $p->name }}
</option>
@endforeach
</select>
</div>

<div class="mb-3">
<label>District *</label>
<select name="district_id" id="district" class="form-control">
<option value="{{ $beneficiary->district_id }}">
{{ $beneficiary->district->name ?? '' }}
</option>
</select>
</div>

<div class="mb-3">
<label>Village</label>
<select name="village_id" id="village" class="form-control">
@if($beneficiary->village)
<option value="{{ $beneficiary->village_id }}">
{{ $beneficiary->village->name }}
</option>
@endif
</select>
</div>

<div class="mb-3">
<label>Photo</label>
<input type="file" name="photo" class="form-control">

@if($beneficiary->photo)
<img src="{{ asset('storage/'.$beneficiary->photo) }}" 
     class="mt-2 rounded" width="120">
@endif
</div>

</div>

</div>

<button class="btn btn-primary mt-3">Update Beneficiary</button>

</form>

</div>

{{-- 🔥 AJAX --}}
<script>
document.getElementById('province').addEventListener('change', function(){

    fetch(`/get-districts/${this.value}`)
    .then(res => res.json())
    .then(data => {
        let html = '<option value="">Select District</option>';
        data.forEach(d => {
            html += `<option value="${d.id}">${d.name}</option>`;
        });
        document.getElementById('district').innerHTML = html;
        document.getElementById('village').innerHTML = '';
    });
});

document.getElementById('district').addEventListener('change', function(){

    fetch(`/get-villages/${this.value}`)
    .then(res => res.json())
    .then(data => {
        let html = '<option value="">Select Village</option>';
        data.forEach(v => {
            html += `<option value="${v.id}">${v.name}</option>`;
        });
        document.getElementById('village').innerHTML = html;
    });
});
</script>

@endsection