@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Categories</h1>
                <p class="page-subtitle">Manage your website categories</p>
            </div>
            <button class="btn-add" id="addBtn">
                <i class="fas fa-plus"></i>
                <span>Add Category</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-list"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $categories->count() }}</h3>
                    <p>Total Categories</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $categories->where('status', 1)->count() }}</h3>
                    <p>Active Categories</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $categories->where('status', 0)->count() }}</h3>
                    <p>Inactive Categories</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-image"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $categories->whereNotNull('image')->count() }}</h3>
                    <p>With Images</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Categories</h5>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="tableSearch" placeholder="Search categories...">
                </div>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="categoriesTable">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th width="70">Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th width="100">Status</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>
                    <tbody id="categoryTable">
                        @foreach($categories as $c)
                        <tr id="row-{{ $c->id }}" class="data-row">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($c->image)
                                    <div class="avatar-image">
                                        <img src="{{ asset('storage/'.$c->image) }}" alt="{{ $c->name }}">
                                    </div>
                                @else
                                    <div class="avatar-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="cat-name">{{ $c->name }}</td>
                            <td class="cat-desc">{{ Str::limit($c->description ?? 'No description', 60) }}</td>
                            <td>
                                <label class="toggle-switch">
                                    <input type="checkbox" onchange="changeStatus({{ $c->id }})" {{ $c->status ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('categories.show', $c->id) }}" class="action-btn view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button class="action-btn edit" data-id="{{ $c->id }}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteCategory({{ $c->id }})" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 id="modalTitle" class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="categoryForm">
                    <input type="hidden" id="category_id">
                    
                    <div class="form-group">
                        <label for="name">Category Name <span class="required">*</span></label>
                        <input type="text" id="name" class="modern-input" placeholder="Enter category name">
                        <small class="form-hint">Minimum 3 characters required</small>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" class="modern-textarea" rows="3" placeholder="Enter category description (optional)"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">Category Image</label>
                        <div class="file-upload-area">
                            <input type="file" id="image" class="file-input" accept="image/*">
                            <label for="image" class="file-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Choose image file</span>
                            </label>
                            <small class="form-hint">JPG, PNG, GIF up to 2MB</small>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-save" id="saveBtn">Save Category</button>
            </div>
        </div>
    </div>
</div>

<!-- Sweet Alert CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

/* Backend Styling */
.backend-header {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
}

.page-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}

.page-subtitle {
    color: #64748b;
    margin: 0;
    font-size: 0.85rem;
}

.btn-add {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    color: white;
}

/* Stat Cards */
.stat-card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

.stat-icon {
    width: 55px;
    height: 55px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon.bg-primary { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
.stat-icon.bg-success { background: linear-gradient(135deg, #198754, #157347); }
.stat-icon.bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800); }
.stat-icon.bg-info { background: linear-gradient(135deg, #0dcaf0, #0aa2c0); }

.stat-info h3 {
    font-size: 1.6rem;
    font-weight: 800;
    margin: 0;
    color: #0f172a;
}

.stat-info p {
    color: #64748b;
    margin: 0;
    font-size: 0.75rem;
}

/* Data Card */
.data-card {
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    margin-top: 5px;
}

.data-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid #eef2f6;
    flex-wrap: wrap;
    gap: 15px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.header-left i {
    font-size: 1.3rem;
    color: #0d6efd;
}

.header-left h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.search-box {
    display: flex;
    align-items: center;
    background: #f8fafc;
    border-radius: 50px;
    padding: 8px 18px;
    gap: 10px;
    border: 1px solid #e2e8f0;
}

.search-box i {
    color: #94a3b8;
}

.search-box input {
    border: none;
    background: transparent;
    outline: none;
    width: 200px;
    font-size: 0.85rem;
}

.data-card-body {
    padding: 0;
}

/* Modern Table */
.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table thead th {
    padding: 15px 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #eef2f6;
}

.modern-table tbody td {
    padding: 15px 20px;
    font-size: 0.85rem;
    color: #334155;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.data-row:hover {
    background: #f8fafc;
}

/* Avatar Image */
.avatar-image {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    overflow: hidden;
    background: #f8fafc;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
}

.avatar-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 1.2rem;
}

/* Toggle Switch */
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 24px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: 0.3s;
    border-radius: 34px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

.toggle-switch input:checked + .toggle-slider {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
}

.toggle-switch input:checked + .toggle-slider:before {
    transform: translateX(26px);
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.action-btn.view {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.action-btn.view:hover {
    background: #0d6efd;
    color: white;
}

.action-btn.edit {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.action-btn.edit:hover {
    background: #ffc107;
    color: white;
}

.action-btn.delete {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.action-btn.delete:hover {
    background: #dc3545;
    color: white;
}

/* Modal Styling */
.custom-modal {
    border: none;
    border-radius: 28px;
    overflow: hidden;
}

.modal-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
    border: none;
    padding: 20px 25px;
}

.modal-header .modal-title {
    font-weight: 700;
    font-size: 1.3rem;
}

.modal-header .btn-close {
    filter: invert(1);
    opacity: 0.8;
}

.modal-body {
    padding: 25px;
}

.modal-footer {
    padding: 15px 25px 25px;
    border: none;
    gap: 12px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    font-size: 0.85rem;
    color: #0f172a;
    margin-bottom: 8px;
    display: block;
}

.required {
    color: #dc3545;
}

.modern-input,
.modern-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.modern-input:focus,
.modern-textarea:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.form-hint {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 5px;
    display: block;
}

/* File Upload */
.file-upload-area {
    position: relative;
}

.file-input {
    position: absolute;
    opacity: 0;
    width: 0.1px;
    height: 0.1px;
}

.file-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 10px 20px;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.85rem;
    color: #475569;
}

.file-label:hover {
    background: #eef2ff;
    border-color: #0d6efd;
}

.file-label i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: 500;
    color: #64748b;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #e2e8f0;
}

.btn-save {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .page-title {
        font-size: 1.4rem;
    }
    
    .stat-card {
        padding: 15px;
    }
    
    .stat-icon {
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
    }
    
    .stat-info h3 {
        font-size: 1.2rem;
    }
    
    .data-card-header {
        padding: 15px 20px;
    }
    
    .search-box input {
        width: 150px;
    }
    
    .modern-table thead th,
    .modern-table tbody td {
        padding: 12px 15px;
    }
    
    .action-buttons {
        gap: 5px;
    }
    
    .action-btn {
        width: 28px;
        height: 28px;
    }
}

@media (max-width: 576px) {
    .backend-header {
        padding: 20px;
    }
    
    .btn-add {
        padding: 8px 18px;
        font-size: 0.85rem;
    }
    
    .stat-card {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon {
        margin: 0 auto;
    }
    
    .search-box {
        width: 100%;
    }
    
    .search-box input {
        width: 100%;
    }
    
    .modern-table thead {
        display: none;
    }
    
    .modern-table tbody tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        padding: 15px;
    }
    
    .modern-table tbody td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 0;
        border: none;
    }
    
    .modern-table tbody td:before {
        content: attr(data-label);
        font-weight: 600;
        color: #0f172a;
        font-size: 0.75rem;
        margin-right: 15px;
        min-width: 100px;
    }
    
    .avatar-image, .avatar-placeholder {
        width: 40px;
        height: 40px;
    }
}
</style>

<!-- Add data-label attributes for responsive table -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#categoriesTable thead th');
    const tableRows = document.querySelectorAll('#categoriesTable tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText;
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    // Table search functionality
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('#categoriesTable tbody tr');
            
            rows.forEach(row => {
                const name = row.querySelector('.cat-name')?.innerText.toLowerCase() || '';
                const desc = row.querySelector('.cat-desc')?.innerText.toLowerCase() || '';
                if (name.includes(value) || desc.includes(value)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>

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

    // EDIT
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
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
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

// STATUS
function changeStatus(id) {
    fetch(`/categories/status/${id}`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    })
    .then(res => res.json())
    .then(data => showSuccess(data.message));
}

function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: message,
        timer: 1500,
        showConfirmButton: false,
        background: 'white',
        customClass: {
            popup: 'rounded-3'
        }
    });
}

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: message,
        confirmButtonColor: '#0d6efd'
    });
}
</script>

@endsection