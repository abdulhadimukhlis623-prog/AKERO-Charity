@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between mb-3">
        <h4>Provinces</h4>
        <button class="btn btn-primary" id="addBtn">
            Add Province
        </button>
    </div>

    {{-- Alert --}}
    <div id="alert-box"></div>

    {{-- Table --}}
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered" id="example">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="provinceTable">
                    @foreach($provinces as $province)
                    <tr id="row-{{ $province->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $province->name }}</td>
                        <td>{{ $province->code }}</td>

                        {{-- SWITCH BUTTON --}}
                        <td>
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       onchange="changeStatus({{ $province->id }})"
                                       {{ $province->status ? 'checked' : '' }}>
                            </div>
                        </td>

                        <td>
                            <button class="btn btn-warning btn-sm editBtn"
                                data-id="{{ $province->id }}">Edit</button>

                            <button class="btn btn-danger btn-sm"
                                onclick="deleteProvince({{ $province->id }})">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="provinceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 id="modalTitle">Add Province</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="provinceForm">
                    @csrf
                    <input type="hidden" id="province_id">

                    <div class="mb-2">
                        <input type="text" id="name" class="form-control" placeholder="Name">
                    </div>

                    <div>
                        <input type="text" id="code" class="form-control" placeholder="Code">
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

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = new bootstrap.Modal(document.getElementById('provinceModal'));

    // OPEN ADD
    document.getElementById('addBtn').addEventListener('click', function () {
        document.getElementById('provinceForm').reset();
        document.getElementById('province_id').value = '';
        document.getElementById('modalTitle').innerText = 'Add Province';
        modal.show();
    });

    // SAVE
    document.getElementById('saveBtn').addEventListener('click', function () {

        let id = document.getElementById('province_id').value;
        let url = id ? `/provinces/${id}` : `/provinces`;

        fetch(url, {
            method: id ? 'PUT' : 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                name: document.getElementById('name').value,
                code: document.getElementById('code').value
            })
        })
        .then(res => res.json())
        .then(data => {
            showAlert(data.message, 'success');
            modal.hide();
            location.reload();
        });
    });

    // EDIT BUTTON
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', function () {
            let id = this.getAttribute('data-id');

            fetch(`/provinces/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('province_id').value = data.id;
                document.getElementById('name').value = data.name;
                document.getElementById('code').value = data.code;

                document.getElementById('modalTitle').innerText = 'Edit Province';
                modal.show();
            });
        });
    });

});

// DELETE
function deleteProvince(id) {
    if (!confirm('Delete this province?')) return;

    fetch(`/provinces/${id}`, {
        method: 'DELETE',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    })
    .then(res => res.json())
    .then(data => {
        showAlert(data.message, 'danger');
        document.getElementById('row-' + id).remove();
    });
}

// STATUS SWITCH
function changeStatus(id) {
    fetch(`/provinces/status/${id}`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    })
    .then(res => res.json())
    .then(data => {
        showAlert(data.message, 'info');
    });
}

// ALERT
function showAlert(message, type = 'success') {
    document.getElementById('alert-box').innerHTML =
        `<div class="alert alert-${type} alert-dismissible fade show">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = new bootstrap.Modal(document.getElementById('provinceModal'));

    // OPEN ADD
    document.getElementById('addBtn').addEventListener('click', function () {
        document.getElementById('provinceForm').reset();
        document.getElementById('province_id').value = '';
        document.getElementById('modalTitle').innerText = 'Add Province';
        modal.show();
    });

    // SAVE (ADD + UPDATE)
    document.getElementById('saveBtn').addEventListener('click', function () {

        let id   = document.getElementById('province_id').value;
        let name = document.getElementById('name').value.trim();
        let code = document.getElementById('code').value.trim();

        // 🔴 VALIDATION
        if (name === '') {
            return showError("Province name is required");
        }

        if (name.length < 3) {
            return showError("Province name must be at least 3 characters");
        }

        // Code validation
        if (code !== '') {
            let codeRegex = /^[A-Z]{2,5}$/;
            if (!codeRegex.test(code)) {
                return showError("Code must be 2-5 uppercase letters (Example: KBL)");
            }
        }

        // 🔴 DUPLICATE CHECK (Frontend)
        let rows = document.querySelectorAll('#provinceTable tr');
        let duplicate = false;

        rows.forEach(row => {
            let existingName = row.children[1].innerText.trim().toLowerCase();
            let rowId = row.getAttribute('id').replace('row-', '');

            if (existingName === name.toLowerCase() && rowId != id) {
                duplicate = true;
            }
        });

        if (duplicate) {
            return showError("This province already exists!");
        }

        // ✅ SEND REQUEST
        let url = id ? `/provinces/${id}` : `/provinces`;

        fetch(url, {
            method: id ? 'PUT' : 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ name, code })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                modal.hide();
                showSuccess(data.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                showError("Something went wrong");
            }
        })
        .catch(() => showError("Server error"));
    });

    // EDIT
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', function () {

            let id = this.getAttribute('data-id');

            fetch(`/provinces/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('province_id').value = data.id;
                document.getElementById('name').value = data.name;
                document.getElementById('code').value = data.code;

                document.getElementById('modalTitle').innerText = 'Edit Province';
                modal.show();
            });
        });
    });

});

// DELETE
function deleteProvince(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't delete this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (result.isConfirmed) {

            fetch(`/provinces/${id}`, {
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

// STATUS
function changeStatus(id) {
    fetch(`/provinces/status/${id}`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    })
    .then(res => res.json())
    .then(data => showSuccess(data.message));
}

// ✅ SWEET ALERT FUNCTIONS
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