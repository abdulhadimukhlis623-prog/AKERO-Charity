@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

<div class="d-flex justify-content-between mb-3">
    <h4><i class="fas fa-list"></i> Categories</h4>
    <button class="btn btn-primary" id="addBtn">
        <i class="fas fa-plus"></i> Add Category
    </button>
</div>

<div class="card">
<div class="card-body table-responsive">

<table class="table table-bordered" id="example">
<thead>
<tr>
<th>#</th>
<th>Image</th>
<th>Name</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody id="categoryTable">
@foreach($categories as $c)
<tr id="row-{{ $c->id }}">

<td>{{ $loop->iteration }}</td>

<td>
@if($c->image)
<img src="{{ asset('storage/'.$c->image) }}" width="50">
@else <span class="text-muted">No Image</span> @endif
</td>

<td class="cat-name">{{ $c->name }}</td>

<td>
<div class="form-check form-switch">
<input class="form-check-input"
type="checkbox"
onchange="changeStatus({{ $c->id }})"
{{ $c->status ? 'checked' : '' }}>
</div>
</td>

<td>
<a href="{{ route('categories.show',$c->id) }}"
class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>

<button class="btn btn-warning btn-sm editBtn"
data-id="{{ $c->id }}">
<i class="fas fa-edit"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="deleteCategory({{ $c->id }})">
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
<div class="modal fade" id="categoryModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5 id="modalTitle">Add Category</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<form id="categoryForm">

<input type="hidden" id="category_id">

<input type="text" id="name" class="form-control mb-2" placeholder="Name">

<textarea id="description" class="form-control mb-2" placeholder="Description"></textarea>

<input type="file" id="image" class="form-control">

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

    const modal = new bootstrap.Modal(document.getElementById('categoryModal'));

    const addBtn = document.getElementById('addBtn');
    const saveBtn = document.getElementById('saveBtn');

    // OPEN ADD
    addBtn.onclick = () => {
        document.getElementById('categoryForm').reset();
        document.getElementById('category_id').value = '';
        document.getElementById('modalTitle').innerText = 'Add Category';
        modal.show();
    };

    // SAVE (ADD + EDIT)
 // SAVE (ADD + EDIT)
saveBtn.onclick = () => {

    let id   = document.getElementById('category_id').value;
    let name = document.getElementById('name').value.trim();
    let desc = document.getElementById('description').value.trim();
    let image = document.getElementById('image').files[0];

    if (name === '') return showError("Category name is required");
    if (name.length < 3) return showError("Minimum 3 characters required");

    let duplicate = false;
    document.querySelectorAll('#categoryTable tr').forEach(row => {
        let existing = row.querySelector('.cat-name').innerText.toLowerCase();
        let rowId = row.id.replace('row-','');

        if (existing === name.toLowerCase() && rowId != id) {
            duplicate = true;
        }
    });

    if (duplicate) return showError("Category already exists");

    let formData = new FormData();
    formData.append('name', name);
    formData.append('description', desc);

    if (image) formData.append('image', image);

    // ✅ FIX UPDATE
    if (id) {
        formData.append('_method', 'PUT');
    }

    let url = id ? `/categories/${id}` : `/categories`;

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            modal.hide();
            showSuccess(data.message);
            setTimeout(() => location.reload(), 800);
        } else {
            showError(data.message);
        }
    })
    .catch(() => showError("Server Error"));
};

    // EDIT FIXED
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', function () {

            let id = this.dataset.id;

            fetch(`/categories/${id}/edit`)
            .then(res => res.json())
            .then(data => {

                document.getElementById('category_id').value = data.id;
                document.getElementById('name').value = data.name ?? '';
                document.getElementById('description').value = data.description ?? '';

                document.getElementById('modalTitle').innerText = 'Edit Category';

                modal.show();
            });
        });
    });

});

// DELETE
function deleteCategory(id) {
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (result.isConfirmed) {

            fetch(`/categories/${id}`, {
                method: 'DELETE',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
            })
            .then(res => res.json())
            .then(data => {
                showSuccess(data.message);
                document.getElementById('row-' + id).remove();
            });
        }
    });
}

// STATUS (SWITCH STYLE SAME AS PROVINCE)
function changeStatus(id) {
    fetch(`/categories/status/${id}`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    })
    .then(res => res.json())
    .then(data => showSuccess(data.message));
}

// SWEET ALERT SAME STYLE
function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: message,
        timer: 1500,
        showConfirmButton: false
    });
}

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: message
    });
}
</script>

@endsection