@extends('admin.dashboard')

@section('content')
<div class="container-fluid">

<h4 class="fw-bold mb-4">Edit Leader</h4>

<div class="card shadow-sm">
<div class="card-body">

<form id="editForm"
      action="{{ route('leaders.update',$leader->id) }}"
      method="POST"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row">

<div class="col-md-6 mb-3">
<label>Name</label>
<input type="text" name="name" value="{{ $leader->name }}" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Position</label>
<input type="text" name="position" value="{{ $leader->position }}" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Leadership Group</label>
<select name="leadership_group_id" class="form-control">
@foreach($groups as $group)
<option value="{{ $group->id }}"
{{ $leader->leadership_group_id == $group->id ? 'selected':'' }}>
{{ $group->name }}
</option>
@endforeach
</select>
</div>

<div class="col-md-6 mb-3">
<label>Image</label>
<input type="file" name="image" class="form-control">
@if($leader->image)
<img src="{{ asset('uploads/leaders/'.$leader->image) }}"
     class="img-fluid mt-2"
     style="max-height:150px;">
@endif
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" value="{{ $leader->email }}" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" value="{{ $leader->phone }}" class="form-control">
</div>

<div class="col-12 mb-3">
<label>Biography</label>
<textarea name="biography" rows="6" class="form-control">{{ $leader->biography }}</textarea>
</div>

{{-- hidden status --}}
<div class="col-12 d-none">
<input type="checkbox" name="status" value="1" {{ $leader->status ? 'checked':'' }}>
</div>

</div>

<button class="btn btn-primary">Update Leader</button>

</form>

</div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('editForm').onsubmit = function(e){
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