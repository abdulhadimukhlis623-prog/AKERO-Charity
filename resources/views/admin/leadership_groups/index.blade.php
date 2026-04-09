@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

<div class="d-flex justify-content-between mb-3">
    <h4><i class="fas fa-users"></i> Leadership Groups</h4>
    <button class="btn btn-primary" id="addBtn">
        <i class="fas fa-plus"></i> Add Group
    </button>
</div>

<div class="card">
<div class="card-body table-responsive">

<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody id="groupTable">
@foreach($groups as $g)
<tr id="row-{{ $g->id }}">

<td>{{ $loop->iteration }}</td>

<td class="group-name">{{ $g->name }}</td>

<td>
<div class="form-check form-switch">
<input class="form-check-input"
       type="checkbox"
       onchange="changeStatus({{ $g->id }})"
       {{ $g->status ? 'checked' : '' }}>
</div>
</td>

<td>
<button class="btn btn-warning btn-sm editBtn"
        data-id="{{ $g->id }}">
<i class="fas fa-edit"></i>
</button>

<button class="btn btn-danger btn-sm"
        onclick="deleteGroup({{ $g->id }})">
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
<div class="modal fade" id="groupModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5 id="modalTitle">Add Group</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<form id="groupForm">
<input type="hidden" id="group_id">

<input type="text" id="name" class="form-control" placeholder="Group Name">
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

    const modal = new bootstrap.Modal(document.getElementById('groupModal'));

    // ✅ OPEN ADD
    document.getElementById('addBtn').onclick = () => {
        document.getElementById('groupForm').reset();
        document.getElementById('group_id').value = '';
        document.getElementById('modalTitle').innerText = 'Add Group';
        modal.show();
    };

    // ✅ SAVE
    document.getElementById('saveBtn').onclick = () => {

        let id = document.getElementById('group_id').value;
        let name = document.getElementById('name').value.trim();

        if (name === '') return showError("Name is required");
        if (name.length < 3) return showError("Minimum 3 characters required");

        let formData = new FormData();
        formData.append('name', name);

        if (id) formData.append('_method', 'PUT');

        let url = id ? `/leadership-groups/${id}` : `/leadership-groups`;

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
        });
    };

    // ✅ EDIT
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', function () {

            let id = this.dataset.id;

            fetch(`/leadership-groups/${id}/edit`)
            .then(res => res.json())
            .then(data => {

                document.getElementById('group_id').value = data.id;
                document.getElementById('name').value = data.name;
                document.getElementById('modalTitle').innerText = 'Edit Group';

                modal.show();
            });
        });
    });

});

// ✅ DELETE
function deleteGroup(id) {
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (result.isConfirmed) {

            fetch(`/leadership-groups/${id}`, {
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

// ✅ STATUS
function changeStatus(id) {
    fetch(`/leadership-groups/status/${id}`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    })
    .then(res => res.json())
    .then(data => showSuccess(data.message));
}

// ✅ ALERTS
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