@extends('admin.dashboard')

@section('content')
<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Leadership</h4>
    <a href="{{ route('leaders.create') }}" class="btn btn-primary">
        + Add Leader
    </a>
</div>

<div class="card shadow-sm">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle" id="example">

<thead class="table-light">
<tr>
<th width="80">Image</th>
<th>Name</th>
<th>Position</th>
<th>Group</th>
<th>Status</th>
<th width="220">Action</th>
</tr>
</thead>

<tbody>
@foreach($leaders as $leader)
<tr id="row-{{ $leader->id }}">

<td class="text-center">
@if($leader->image)
<img src="{{ asset('uploads/leaders/'.$leader->image) }}"
     class="rounded-circle border"
     width="55"
     height="55"
     style="object-fit: cover;">
@endif
</td>

<td class="fw-bold">{{ $leader->name }}</td>
<td>{{ $leader->position }}</td>
<td>{{ $leader->group->name ?? '-' }}</td>

<td>
<div class="form-check form-switch">
<input class="form-check-input"
       type="checkbox"
       onchange="changeStatus({{ $leader->id }})"
       {{ $leader->status ? 'checked':'' }}>
</div>
</td>

<td>
 <a href="{{ route('leaders.show', $leader->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    View
                                </a>
<a href="{{ route('leaders.edit', $leader->id) }}"
   class="btn btn-sm btn-warning">
Edit
</a>

<button class="btn btn-sm btn-danger"
        onclick="deleteLeader({{ $leader->id }})">
Delete
</button>

</td>

</tr>
@endforeach
</tbody>

</table>
</div>

</div>
</div>

</div>


<script>

function deleteLeader(id){
Swal.fire({
title:'Are you sure?',
icon:'warning',
showCancelButton:true,
confirmButtonText:'Yes, delete it!'
}).then(result=>{

if(result.isConfirmed){

fetch(`/leaders/${id}`,{
method:'DELETE',
headers:{
    'X-CSRF-TOKEN':'{{ csrf_token() }}',
    'Accept':'application/json'
}
})
.then(res => res.json())
.then(data => {

Swal.fire({
    icon:'success',
    title:'Deleted!',
    text:data.message,
    timer:1500,
    showConfirmButton:false
});

// remove row
document.getElementById('row-'+id).remove();

});

}

});
}

// STATUS
function changeStatus(id){
fetch(`/leaders/status/${id}`,{
method:'POST',
headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}
})
.then(res=>res.json())
.then(data=>{
Swal.fire({
icon:'success',
title:'Success',
text:data.message,
timer:1500,
showConfirmButton:false
});
});
}

</script>

@endsection