@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Leadership Groups</h1>
                <p class="page-subtitle">Manage your organization's leadership groups and departments</p>
            </div>
            <button type="button" class="btn-add" id="addBtn">
                <i class="fas fa-plus-circle"></i>
                <span>Add Group</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $groups->count() }}</h3>
                    <p>Total Groups</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $groups->where('status', 1)->count() }}</h3>
                    <p>Active Groups</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon bg-secondary">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $groups->where('status', 0)->count() }}</h3>
                    <p>Inactive Groups</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Groups Table -->
    <div class="data-card">
        <div class="data-card-header">
            <div class="header-left">
                <i class="fas fa-list-ul"></i>
                <h5>All Leadership Groups</h5>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search groups...">
                </div>
            </div>
        </div>
        <div class="data-card-body">
            <div class="table-responsive">
                <table class="modern-table" id="groupsTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="50%">Group Name</th>
                            <th width="15%">Status</th>
                            <th width="15%">Created Date</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="groupTable">
                        @foreach($groups as $index => $g)
                        <tr id="row-{{ $g->id }}" data-name="{{ strtolower($g->name) }}">
                            <td data-label="#">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td data-label="Group Name" class="group-name">{{ $g->name }}</td>
                            <td data-label="Status">
                                <div class="status-toggle">
                                    <label class="toggle-switch">
                                        <input type="checkbox" onchange="changeStatus({{ $g->id }})" {{ $g->status ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <span class="status-text {{ $g->status ? 'active' : 'inactive' }}">
                                        {{ $g->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </td>
                            <td data-label="Created Date">
                                <div class="created-info">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ $g->created_at ? $g->created_at->format('M d, Y') : 'N/A' }}
                                </div>
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <button class="action-btn edit" onclick="editGroup({{ $g->id }})" title="Edit Group">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteGroup({{ $g->id }})" title="Delete Group">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-users-slash"></i>
                    <h5>No groups found</h5>
                    <p>Try adjusting your search or click "Add Group" to create one</p>
                </div>
            </div>
        </div>
        <div class="data-card-footer">
            <div class="table-info" id="tableInfo">
                <i class="fas fa-database"></i> Total: {{ $groups->count() }} groups
            </div>
        </div>
    </div>

</div>

<!-- Group Modal -->
<div class="modal fade" id="groupModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-users"></i> Add New Group
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="groupForm">
                    @csrf
                    <input type="hidden" id="group_id">
                    
                    <div class="form-group">
                        <label class="form-label">Group Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" class="form-control" placeholder="Enter group name (e.g., Executive Board)">
                        <small class="form-hint">Minimum 3 characters required</small>
                        <div class="invalid-feedback" id="name_error"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-save" id="saveBtn">
                    <i class="fas fa-save"></i> Save Group
                </button>
            </div>
        </div>
    </div>
</div>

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
.stat-icon.bg-secondary { background: linear-gradient(135deg, #6c757d, #5a6268); }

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
}

.data-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 25px;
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
    font-size: 1.2rem;
    color: #0d6efd;
}

.header-left h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.search-box {
    position: relative;
}

.search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.8rem;
}

.search-box input {
    padding: 8px 12px 8px 35px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    width: 220px;
    background: white;
}

.search-box input:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.data-card-body {
    padding: 0;
}

.data-card-footer {
    padding: 12px 20px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
}

.table-info {
    font-size: 0.75rem;
    color: #64748b;
}

.table-info i {
    margin-right: 5px;
}

/* Modern Table */
.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table thead th {
    padding: 15px 20px;
    font-size: 0.75rem;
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

.modern-table tbody tr:hover {
    background: #f8fafc;
}

/* Group Name */
.group-name {
    font-weight: 600;
    color: #0f172a;
}

/* Status Toggle */
.status-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
}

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

.status-text {
    font-size: 0.7rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 50px;
}

.status-text.active {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-text.inactive {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.created-info {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
}

.created-info i {
    color: #0d6efd;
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

.action-btn.edit {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.action-btn.edit:hover {
    background: #ffc107;
    color: white;
    transform: translateY(-2px);
}

.action-btn.delete {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.action-btn.delete:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

/* No Results */
.no-results {
    text-align: center;
    padding: 50px 20px;
    display: none;
}

.no-results i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.no-results h5 {
    color: #475569;
    margin-bottom: 8px;
}

.no-results p {
    color: #94a3b8;
}

/* Modal */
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
    font-size: 1.2rem;
    color: white;
}

.modal-header .modal-title i {
    margin-right: 8px;
    color: #ffc107;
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

/* Form Elements */
.form-group {
    margin-bottom: 20px;
}

.form-label {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 8px;
    color: #0f172a;
    display: block;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.form-control.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    font-size: 0.7rem;
    color: #dc3545;
    margin-top: 5px;
    display: block;
}

.form-hint {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 5px;
    display: block;
}

/* Buttons */
.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 500;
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
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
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
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .btn-add {
        padding: 8px 18px;
        font-size: 0.85rem;
    }
    
    .data-card-header {
        flex-direction: column;
        align-items: stretch;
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
        padding: 10px 0;
        border: none;
    }
    
    .modern-table tbody td:before {
        content: attr(data-label);
        font-weight: 600;
        color: #0f172a;
        font-size: 0.7rem;
        margin-right: 15px;
        min-width: 100px;
    }
    
    .action-buttons {
        justify-content: flex-end;
    }
    
    .status-toggle {
        justify-content: flex-end;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .stat-card {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon {
        margin: 0 auto;
    }
    
    .modal-body {
        padding: 20px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Global modal variable
let groupModal;

document.addEventListener("DOMContentLoaded", function () {
    // Initialize modal
    groupModal = new bootstrap.Modal(document.getElementById('groupModal'));
    
    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('#groupsTable thead th');
    const tableRows = document.querySelectorAll('#groupsTable tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText.trim();
                cell.setAttribute('data-label', headerText);
            }
        });
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const groupTable = document.getElementById('groupTable');
    const noResults = document.getElementById('noResults');
    const tableInfo = document.getElementById('tableInfo');
    let totalGroups = {{ $groups->count() }};
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('#groupTable tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const name = row.querySelector('.group-name')?.innerText.toLowerCase() || '';
            if (searchTerm === '' || name.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            groupTable.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            groupTable.style.display = '';
        }
        
        if (tableInfo) {
            if (searchTerm) {
                tableInfo.innerHTML = `<i class="fas fa-search"></i> Showing ${visibleCount} of ${totalGroups} groups`;
            } else {
                tableInfo.innerHTML = `<i class="fas fa-database"></i> Total: ${totalGroups} groups`;
            }
        }
    }
    
    if (searchInput) {
        searchInput.addEventListener('keyup', filterTable);
    }
    
    // OPEN ADD MODAL
    document.getElementById('addBtn').onclick = () => {
        document.getElementById('groupForm').reset();
        document.getElementById('group_id').value = '';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-users"></i> Add New Group';
        clearErrors();
        groupModal.show();
    };
    
    // SAVE GROUP (ADD + UPDATE)
    document.getElementById('saveBtn').onclick = () => {
        let id = document.getElementById('group_id').value;
        let name = document.getElementById('name').value.trim();
        
        clearErrors();
        
        if (name === '') {
            showFieldError('name', 'Group name is required');
            return;
        }
        if (name.length < 3) {
            showFieldError('name', 'Minimum 3 characters required');
            return;
        }
        
        let formData = new FormData();
        formData.append('name', name);
        formData.append('_token', '{{ csrf_token() }}');
        
        if (id) {
            formData.append('_method', 'PUT');
        }
        
        let url = id ? `/leadership-groups/${id}` : `/leadership-groups`;
        
        const saveBtn = document.getElementById('saveBtn');
        const originalText = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
        
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            
            if (data.success) {
                groupModal.hide();
                showSuccess(data.message);
                setTimeout(() => location.reload(), 800);
            } else {
                showError(data.message || 'Something went wrong');
            }
        })
        .catch(error => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            console.error('Error:', error);
            showError('Network error. Please try again.');
        });
    };
});

// EDIT GROUP FUNCTION - FIXED
function editGroup(id) {
    console.log('Edit function called for ID:', id);
    
    // Clear any previous errors
    clearErrors();
    
    // Show loading indicator on the button
    const editBtn = document.querySelector(`.action-btn.edit[onclick="editGroup(${id})"]`);
    if (editBtn) {
        editBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        editBtn.disabled = true;
    }
    
    // Show loading in modal
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    
    fetch(`/leadership-groups/${id}/edit`)
    .then(res => res.json())
    .then(data => {
        console.log('Edit data received:', data);
        
        if (editBtn) {
            editBtn.innerHTML = '<i class="fas fa-edit"></i>';
            editBtn.disabled = false;
        }
        
        if (data) {
            document.getElementById('group_id').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Group';
            
            // Show the modal
            groupModal.show();
        } else {
            showError('Failed to load group data');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (editBtn) {
            editBtn.innerHTML = '<i class="fas fa-edit"></i>';
            editBtn.disabled = false;
        }
        showError('Failed to load group data. Please try again.');
    });
}

// Helper Functions
function showFieldError(field, message) {
    const input = document.getElementById(field);
    const errorDiv = document.getElementById(`${field}_error`);
    if (input) input.classList.add('is-invalid');
    if (errorDiv) {
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
    }
}

function clearErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
        el.style.display = 'none';
    });
}

// DELETE GROUP
function deleteGroup(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch(`/leadership-groups/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    showSuccess(data.message);
                    document.getElementById('row-' + id).remove();
                    
                    // Update table info
                    const tableInfo = document.getElementById('tableInfo');
                    const totalRows = document.querySelectorAll('#groupTable tr').length;
                    if (tableInfo) {
                        tableInfo.innerHTML = `<i class="fas fa-database"></i> Total: ${totalRows} groups`;
                    }
                } else {
                    showError(data.message || 'Failed to delete');
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Error:', error);
                showError('Network error. Please try again.');
            });
        }
    });
}

// CHANGE STATUS
function changeStatus(id) {
    Swal.fire({
        title: 'Updating status...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`/leadership-groups/status/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        Swal.close();
        if (data.success) {
            showSuccess(data.message);
            setTimeout(() => location.reload(), 800);
        } else {
            showError(data.message || 'Something went wrong');
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        showError('Network error. Please try again.');
    });
}

// ALERTS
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