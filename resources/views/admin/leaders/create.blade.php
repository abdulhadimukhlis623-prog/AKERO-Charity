@extends('admin.dashboard')

@section('content')
<div class="container-fluid">

<h4 class="fw-bold mb-4">Create Leader</h4>

<div class="card shadow-sm">
<div class="card-body">

<form id="leaderForm"
      action="{{ route('leaders.store') }}"
      method="POST"
      enctype="multipart/form-data">
@csrf

<div class="row">

<div class="col-md-6 mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Position</label>
<input type="text" name="position" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Leadership Group</label>
<select name="leadership_group_id" class="form-control">
@foreach($groups as $group)
<option value="{{ $group->id }}">{{ $group->name }}</option>
@endforeach
</select>
</div>

<div class="col-md-6 mb-3">
<label>Image</label>
<input type="file" name="image" class="form-control" onchange="previewImage(event)">
<img id="preview" class="img-fluid mt-2" style="max-height:150px;">
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control">
</div>

<div class="col-12 mb-3">
<label>Biography</label>
<textarea name="biography" rows="6" class="form-control"></textarea>
</div>

{{-- ❌ status kept but ignored --}}
<div class="col-12 mb-3 d-none">
<div class="form-check form-switch">
<input class="form-check-input" type="checkbox" name="status" value="1" checked>
</div>
</div>

</div>

<button class="btn btn-success">Save Leader</button>

</form>

</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('leaderForm').onsubmit = function(e){
e.preventDefault();

let formData = new FormData(this);

fetch(this.action,{
method:'POST',
headers:{
    'X-CSRF-TOKEN':'{{ csrf_token() }}',
    'Accept':'application/json'
},
body:formData
})
.then(res => res.json())
.then(data => {

    if (!data.success) {

        let errors = Object.values(data.errors)
            .flat()
            .map(e => '• ' + e)
            .join('\n');

        Swal.fire({
            icon:'error',
            title:'Validation Error',
            text:errors
        });

        return;
    }

    Swal.fire({
        icon:'success',
        title:'Success',
        text:data.message,
        timer:1500,
        showConfirmButton:false
    });

    setTimeout(()=>{
        window.location = "{{ route('leaders.index') }}"
    },1000);

});
}
</script>

@endsection