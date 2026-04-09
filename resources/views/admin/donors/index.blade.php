@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

<div class="d-flex justify-content-between mb-3">
    <h4><i class="fas fa-hand-holding-heart"></i> Donors</h4>
    <button class="btn btn-primary" id="addBtn">
        <i class="fas fa-plus"></i> Add Donor
    </button>
</div>

<div class="card">
<div class="card-body table-responsive">

<table class="table table-bordered" id="example">
<thead>
<tr>
<th>#</th>
<th>Photo</th>
<th>Name</th>
<th>Category</th>
<th>Province</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody id="donorTable">
@foreach($donors as $d)
<tr id="row-{{ $d->id }}">

<td>{{ $loop->iteration }}</td>

<td>
@if($d->photo)
<img src="{{ asset('storage/'.$d->photo) }}" width="50">
@else <span class="text-muted">No Image</span> @endif
</td>

<td class="donor-name">{{ $d->name }}</td>
<td>{{ $d->category->name ?? '-' }}</td>
<td>{{ $d->province->name ?? '-' }}</td>

<td>
<div class="form-check form-switch">
<input class="form-check-input"
type="checkbox"
onchange="changeStatus({{ $d->id }})"
{{ $d->status ? 'checked' : '' }}>
</div>
</td>

<td>
<a href="{{ route('donors.show',$d->id) }}" class="btn btn-info btn-sm">
<i class="fas fa-eye"></i>
</a>

<button class="btn btn-warning btn-sm editBtn"
data-id="{{ $d->id }}">
<i class="fas fa-edit"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="deleteDonor({{ $d->id }})">
<i class="fas fa-trash"></i>
</button>
</td>

</tr>
@endforeach
</tbody>

</table>
</div>
</div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="donorModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
<h5 id="modalTitle">Add Donor</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<form id="donorForm">

<input type="hidden" id="donor_id">

<div class="row">

<div class="col-md-6 mb-2">
<select id="category_id" class="form-control">
<option value="">Category</option>
@foreach($categories as $c)
<option value="{{ $c->id }}">{{ $c->name }}</option>
@endforeach
</select>
</div>

<div class="col-md-6 mb-2">
<select id="province_id" class="form-control">
<option value="">Province</option>
@foreach($provinces as $p)
<option value="{{ $p->id }}">{{ $p->name }}</option>
@endforeach
</select>
</div>

<div class="col-md-6 mb-2">
<input type="text" id="name" class="form-control" placeholder="Name">
</div>

<div class="col-md-6 mb-2">
<input type="email" id="email" class="form-control" placeholder="Email">
</div>

<div class="col-md-6 mb-2">
<input type="text" id="phone" class="form-control" placeholder="Phone">
</div>

<div class="col-md-6 mb-2">
<input type="text" id="organization" class="form-control" placeholder="Organization">
</div>

<div class="col-md-12 mb-2">
<textarea id="address" class="form-control" placeholder="Address"></textarea>
</div>

<div class="col-md-12 mb-2">
<input type="file" id="photo" class="form-control">
</div>

</div>

</form>
</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<button class="btn btn-success" id="saveBtn">Save</button>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = new bootstrap.Modal(document.getElementById('donorModal'));

    const addBtn = document.getElementById('addBtn');
    const saveBtn = document.getElementById('saveBtn');

    // OPEN MODAL
    addBtn.onclick = () => {
        document.getElementById('donorForm').reset();
        document.getElementById('donor_id').value = '';
        document.getElementById('modalTitle').innerText = 'Add Donor';
        modal.show();
    };

    // SAVE
    saveBtn.onclick = () => {

        let id = document.getElementById('donor_id').value;
        let name = document.getElementById('name').value.trim();

        if(name === '') return showError("Name required");

        // duplicate check
        let duplicate = false;
        document.querySelectorAll('.donor-name').forEach(el => {
            let rowId = el.closest('tr').id.replace('row-','');

            if(el.innerText.toLowerCase() === name.toLowerCase() && rowId != id){
                duplicate = true;
            }
        });

        if(duplicate) return showError("Duplicate donor");

        let fd = new FormData();

        fd.append('category_id', category_id.value);
        fd.append('province_id', province_id.value);
        fd.append('name', name);
        fd.append('email', email.value);
        fd.append('phone', phone.value);
        fd.append('organization', organization.value);
        fd.append('address', address.value);

        if(photo.files[0]) fd.append('photo', photo.files[0]);

        if(id) fd.append('_method','PUT');

        fetch(id ? `/donors/${id}` : `/donors`, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                modal.hide();
                showSuccess(data.message);
                setTimeout(()=>location.reload(),800);
            }else{
                showError(data.message);
            }
        })
        .catch(()=>showError("Server Error"));
    };

    // EDIT
    document.querySelectorAll('.editBtn').forEach(btn=>{
        btn.addEventListener('click', function(){

            let id = this.dataset.id;

            fetch(`/donors/${id}/edit`)
            .then(res=>res.json())
            .then(d=>{

                document.getElementById('donor_id').value = d.id;
                document.getElementById('name').value = d.name ?? '';
                document.getElementById('email').value = d.email ?? '';
                document.getElementById('phone').value = d.phone ?? '';
                document.getElementById('organization').value = d.organization ?? '';
                document.getElementById('address').value = d.address ?? '';
                document.getElementById('category_id').value = d.category_id;
                document.getElementById('province_id').value = d.province_id;

                document.getElementById('modalTitle').innerText = 'Edit Donor';

                modal.show();
            });
        });
    });

});

// DELETE
function deleteDonor(id){
Swal.fire({
    title:'Are you sure?',
    icon:'warning',
    showCancelButton:true,
    confirmButtonText:'Yes, delete it!'
}).then((result)=>{
    if(result.isConfirmed){
        fetch(`/donors/${id}`,{
            method:'DELETE',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}
        })
        .then(res=>res.json())
        .then(data=>{
            showSuccess(data.message);
            document.getElementById('row-'+id).remove();
        });
    }
});
}

// STATUS
function changeStatus(id){
    fetch(`/donors/status/${id}`,{
        method:'POST',
        headers:{
            'X-CSRF-TOKEN':'{{ csrf_token() }}',
            'Accept':'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            showSuccess(data.message);
        }else{
            showError("Something went wrong");
        }
    })
    .catch(() => showError("Server Error"));
}

// ALERTS (SAME STYLE AS CATEGORY)
function showSuccess(message){
Swal.fire({
    icon:'success',
    title:'Success',
    text:message,
    timer:1500,
    showConfirmButton:false
});
}

function showError(message){
Swal.fire({
    icon:'error',
    title:'Error',
    text:message
});
}
</script>

@endsection