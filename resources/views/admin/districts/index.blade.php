@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between mb-3">
        <h4>Districts</h4>
        <button class="btn btn-primary" id="addBtn">
            Add District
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
                        <th>Image</th>
                        <th>Province</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="districtTable">
                    @foreach($districts as $district)
                    <tr id="row-{{ $district->id }}">
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($district->image)
                                <img src="{{ asset('storage/'.$district->image) }}"
                                     width="50" height="50"
                                     style="object-fit:cover;">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td>{{ $district->province->name ?? '-' }}</td>

                        <td>{{ $district->name }}</td>

                        {{-- SAME SWITCH --}}
                        <td>
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       onchange="changeStatus({{ $district->id }})"
                                       {{ $district->status ? 'checked' : '' }}>
                            </div>
                        </td>

                        <td>
                            <button class="btn btn-warning btn-sm editBtn"
                                data-id="{{ $district->id }}">Edit</button>

                            <button class="btn btn-danger btn-sm"
                                onclick="deleteDistrict({{ $district->id }})">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="districtModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 id="modalTitle">Add District</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="districtForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="district_id">

                    {{-- Province --}}
                    <div class="mb-2">
                        <select id="province_id" class="form-control">
                            <option value="">Select Province</option>
                            @foreach($provinces as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Name --}}
                    <div class="mb-2">
                        <input type="text" id="name" class="form-control" placeholder="District Name">
                    </div>

                    {{-- Image --}}
                    <div>
                        <input type="file" id="image" class="form-control">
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

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = new bootstrap.Modal(document.getElementById('districtModal'));

    // OPEN ADD
    document.getElementById('addBtn').addEventListener('click', function () {
        document.getElementById('districtForm').reset();
        document.getElementById('district_id').value = '';
        document.getElementById('modalTitle').innerText = 'Add District';
        modal.show();
    });

    // SAVE (ADD + UPDATE)
    document.getElementById('saveBtn').addEventListener('click', function () {

        let id        = document.getElementById('district_id').value;
        let province  = document.getElementById('province_id').value;
        let name      = document.getElementById('name').value.trim();
        let image     = document.getElementById('image').files[0];

        // VALIDATION
        if (!province) return showError("Province is required");
        if (name === '') return showError("District name is required");
        if (name.length < 3) return showError("Name must be at least 3 characters");

        // DUPLICATE CHECK
        let duplicate = false;
        document.querySelectorAll('#districtTable tr').forEach(row => {
            let existing = row.children[3].innerText.toLowerCase();
            let rowId = row.id.replace('row-','');

            if (existing === name.toLowerCase() && rowId != id) {
                duplicate = true;
            }
        });

        if (duplicate) return showError("District already exists");

        // FORM DATA
        let formData = new FormData();
        formData.append('province_id', province);
        formData.append('name', name);
        if (image) formData.append('image', image);

        let url = id ? `/districts/${id}` : `/districts`;

        fetch(url, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                modal.hide();
                showSuccess(data.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                showError("Error occurred");
            }
        })
        .catch(() => showError("Server error"));
    });

    // EDIT
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', function () {

            let id = this.dataset.id;

            fetch(`/districts/${id}/edit`)
            .then(res => res.json())
            .then(data => {

                document.getElementById('district_id').value = data.id;
                document.getElementById('province_id').value = data.province_id;
                document.getElementById('name').value = data.name;

                document.getElementById('modalTitle').innerText = 'Edit District';
                modal.show();
            });
        });
    });

});

// DELETE
function deleteDistrict(id) {
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (result.isConfirmed) {

            fetch(`/districts/${id}`, {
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
    fetch(`/districts/status/${id}`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    })
    .then(res => res.json())
    .then(data => showSuccess(data.message));
}

// SWEET ALERT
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