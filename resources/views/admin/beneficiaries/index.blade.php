@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">
    <style>
        .beneficiary-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .beneficiary-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .modal-content {
            border-radius: 20px;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-radius: 20px 20px 0 0;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40,167,69,0.1);
        }
        
        .btn-custom {
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-custom-primary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
        }
        
        .btn-custom-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.4);
            color: white;
        }
        
        .photo-preview {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            object-fit: cover;
            margin-top: 10px;
        }
        
        .detail-item {
            padding: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        .detail-label {
            font-weight: 600;
            color: #28a745;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .detail-value {
            font-size: 16px;
            margin-top: 5px;
            color: #333;
        }
        
        .table-custom {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table-custom thead {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .action-btn {
            padding: 5px 10px;
            margin: 0 3px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .action-btn:hover {
            transform: scale(1.05);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        .is-invalid {
            border-color: #dc3545 !important;
        }
        
        .invalid-feedback {
            display: none;
            font-size: 12px;
            color: #dc3545;
            margin-top: 5px;
        }
        
        .search-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .search-container {
            position: relative;
            width: 100%;
        }
        
        .search-container .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #28a745;
            z-index: 1;
        }
        
        .search-container input {
            padding-left: 45px;
            border-radius: 50px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
            height: 45px;
        }
        
        .search-container input:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40,167,69,0.1);
        }
        
        .filter-select {
            border-radius: 50px;
            border: 2px solid #e0e0e0;
            padding: 8px 20px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            height: 45px;
        }
        
        .filter-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40,167,69,0.1);
        }
        
        .search-stats {
            font-size: 14px;
            color: #666;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
        }
        
        .no-results {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        
        .no-results i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .highlight {
            background-color: #fff3cd;
            padding: 0 2px;
            border-radius: 3px;
            font-weight: 600;
        }
        
        .add-btn-wrapper {
            text-align: right;
        }
        
        @media (max-width: 768px) {
            .add-btn-wrapper {
                text-align: left;
                margin-top: 15px;
            }
        }
        
        .project-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin: 2px;
        }
        
        .project-badge-ongoing {
            background: #d4edda;
            color: #155724;
        }
        
        .project-badge-completed {
            background: #cce5ff;
            color: #004085;
        }
        
        .project-badge-pending {
            background: #fff3cd;
            color: #856404;
        }
    </style>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0" style="color: #28a745;">
                <i class="fas fa-hand-holding-heart me-2"></i>Beneficiary Management
            </h2>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-section">
        <div class="row align-items-center">
            <div class="col-md-5 mb-3 mb-md-0">
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           id="searchInput" 
                           class="form-control" 
                           placeholder="Search by name, father name, tazkira, phone..."
                           autocomplete="off">
                </div>
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
                <select id="statusFilter" class="filter-select form-select">
                    <option value="all">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="col-md-4 add-btn-wrapper">
                <button type="button" class="btn btn-custom btn-custom-primary w-100 w-md-auto" onclick="openCreateModal()">
                    <i class="fas fa-user-plus me-2"></i>Add New Beneficiary
                </button>
            </div>
        </div>
        <div class="search-stats" id="searchStats">
            <i class="fas fa-users me-1"></i> Total: {{ $beneficiaries->count() }} beneficiaries
        </div>
    </div>

    <!-- Beneficiary Table -->
    <div class="card shadow-sm beneficiary-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0" id="beneficiaryTable">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 8%">Photo</th>
                            <th style="width: 15%">Full Name</th>
                            <th style="width: 12%">Father Name</th>
                            <th style="width: 10%">Tazkira #</th>
                            <th style="width: 15%">Location</th>
                            <th style="width: 10%">Phone</th>
                            <th style="width: 10%">Registered By</th>
                            <th style="width: 8%">Status</th>
                            <th style="width: 12%">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="beneficiaryTableBody">
                        @foreach($beneficiaries as $index => $item)
                        <tr id="beneficiary-row-{{ $item->id }}" class="fade-in" data-status="{{ $item->status }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($item->photo)
                                    <img src="{{ asset('storage/'.$item->photo) }}" 
                                         class="beneficiary-avatar">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded-circle" style="width: 50px; height: 50px;">
                                        <i class="fas fa-user text-secondary fa-2x"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="beneficiary-name">
                                <strong>{{ $item->full_name }}</strong>
                                <br>
                                <small class="text-muted">{{ $item->date_of_birth ? \Carbon\Carbon::parse($item->date_of_birth)->age . ' yrs' : 'N/A' }}</small>
                               </td>
                            <td class="beneficiary-father">{{ $item->father_name }}</td>
                            <td class="beneficiary-tazkira">{{ $item->tazkira_number }}</td>
                            <td>
                                {{ $item->province->name ?? 'N/A' }}<br>
                                <small>{{ $item->district->name ?? 'N/A' }}</small>
                                @if($item->village)
                                    <br><small class="text-muted">{{ $item->village->name }}</small>
                                @endif
                            </td>
                            <td class="beneficiary-phone">{{ $item->phone_number ?? '-' }}</td>
                            <td>{{ $item->registeredBy->first_name ?? '-' }} {{ $item->registeredBy->last_name ?? '' }}</td>
                            <td>
                                <span class="status-badge {{ $item->status ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm action-btn" onclick="viewBeneficiary({{ $item->id }})" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning btn-sm action-btn" onclick="editBeneficiary({{ $item->id }})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm action-btn" onclick="deleteBeneficiary({{ $item->id }})" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                             </td>
                         </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-user-slash"></i>
                    <h4>No beneficiaries found</h4>
                    <p>Try adjusting your search or filter criteria</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="beneficiaryModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus me-2"></i>Add New Beneficiary
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="beneficiaryForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="beneficiary_id" id="beneficiary_id">
                    <input type="hidden" name="_method" id="method" value="POST">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" id="full_name" class="form-control" required>
                            <div class="invalid-feedback" id="full_name_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Father Name <span class="text-danger">*</span></label>
                            <input type="text" name="father_name" id="father_name" class="form-control" required>
                            <div class="invalid-feedback" id="father_name_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" required>
                            <div class="invalid-feedback" id="date_of_birth_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender <span class="text-danger">*</span></label>
                            <select name="gender" id="gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            <div class="invalid-feedback" id="gender_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tazkira Number <span class="text-danger">*</span></label>
                            <input type="text" name="tazkira_number" id="tazkira_number" class="form-control" required>
                            <div class="invalid-feedback" id="tazkira_number_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone_number" id="phone_number" class="form-control">
                            <div class="invalid-feedback" id="phone_number_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Province <span class="text-danger">*</span></label>
                            <select name="province_id" id="province_id" class="form-select" required>
                                <option value="">Select Province</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="province_id_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">District <span class="text-danger">*</span></label>
                            <select name="district_id" id="district_id" class="form-select" required>
                                <option value="">Select District</option>
                            </select>
                            <div class="invalid-feedback" id="district_id_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Village</label>
                            <select name="village_id" id="village_id" class="form-select">
                                <option value="">Select Village</option>
                            </select>
                            <div class="invalid-feedback" id="village_id_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Registered By <span class="text-danger">*</span></label>
                            <select name="registered_by" id="registered_by" class="form-select" required>
                                <option value="">Select Staff</option>
                                @foreach($staff as $staffMember)
                                    <option value="{{ $staffMember->id }}">
                                        {{ $staffMember->first_name }} {{ $staffMember->last_name }} - {{ $staffMember->position }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="registered_by_error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" id="photo" class="form-control" accept="image/*" onchange="previewPhoto(this)">
                            <div class="invalid-feedback" id="photo_error"></div>
                            <div id="photoPreview" class="mt-2"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-custom btn-custom-primary" onclick="saveBeneficiary()">
                    <i class="fas fa-save me-2"></i>Save Beneficiary
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user me-2"></i>Beneficiary Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewDetails">
                <!-- Details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Initialize modals when document is ready
document.addEventListener('DOMContentLoaded', function() {
    window.beneficiaryModal = new bootstrap.Modal(document.getElementById('beneficiaryModal'));
    window.viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    
    // Province change event
    document.getElementById('province_id').addEventListener('change', function() {
        let provinceId = this.value;
        let districtSelect = document.getElementById('district_id');
        let villageSelect = document.getElementById('village_id');
        
        if (provinceId) {
            districtSelect.innerHTML = '<option value="">Loading...</option>';
            
            fetch(`/admin/beneficiaries/get-districts/${provinceId}`)
                .then(response => response.json())
                .then(data => {
                    districtSelect.innerHTML = '<option value="">Select District</option>';
                    data.forEach(district => {
                        districtSelect.innerHTML += `<option value="${district.id}">${district.name}</option>`;
                    });
                    districtSelect.disabled = false;
                    villageSelect.innerHTML = '<option value="">Select Village</option>';
                    villageSelect.disabled = true;
                })
                .catch(error => {
                    console.error('Error loading districts:', error);
                    districtSelect.innerHTML = '<option value="">Error loading districts</option>';
                });
        } else {
            districtSelect.innerHTML = '<option value="">Select District</option>';
            districtSelect.disabled = true;
            villageSelect.innerHTML = '<option value="">Select Village</option>';
            villageSelect.disabled = true;
        }
    });
    
    // District change event
    document.getElementById('district_id').addEventListener('change', function() {
        let districtId = this.value;
        let villageSelect = document.getElementById('village_id');
        
        if (districtId) {
            villageSelect.innerHTML = '<option value="">Loading...</option>';
            
            fetch(`/admin/beneficiaries/get-villages/${districtId}`)
                .then(response => response.json())
                .then(data => {
                    villageSelect.innerHTML = '<option value="">Select Village</option>';
                    data.forEach(village => {
                        villageSelect.innerHTML += `<option value="${village.id}">${village.name}</option>`;
                    });
                    villageSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error loading villages:', error);
                    villageSelect.innerHTML = '<option value="">Error loading villages</option>';
                });
        } else {
            villageSelect.innerHTML = '<option value="">Select Village</option>';
            villageSelect.disabled = true;
        }
    });
    
    // Initialize search and filter
    initializeSearchAndFilter();
});

// Search and Filter Functions
function initializeSearchAndFilter() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            filterTable();
        });
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            filterTable();
        });
    }
}

function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const tableRows = document.querySelectorAll('#beneficiaryTableBody tr');
    let visibleCount = 0;
    let searchTerms = searchTerm.split(' ').filter(term => term.length > 0);
    
    tableRows.forEach(row => {
        let showRow = true;
        
        const nameCell = row.querySelector('.beneficiary-name');
        const fatherCell = row.querySelector('.beneficiary-father');
        const tazkiraCell = row.querySelector('.beneficiary-tazkira');
        const phoneCell = row.querySelector('.beneficiary-phone');
        const locationCell = row.cells[5];
        
        let rowText = '';
        if (nameCell) rowText += nameCell.textContent.toLowerCase() + ' ';
        if (fatherCell) rowText += fatherCell.textContent.toLowerCase() + ' ';
        if (tazkiraCell) rowText += tazkiraCell.textContent.toLowerCase() + ' ';
        if (phoneCell) rowText += phoneCell.textContent.toLowerCase() + ' ';
        if (locationCell) rowText += locationCell.textContent.toLowerCase() + ' ';
        
        if (searchTerm.length > 0) {
            let allTermsFound = true;
            for (let term of searchTerms) {
                if (!rowText.includes(term)) {
                    allTermsFound = false;
                    break;
                }
            }
            showRow = allTermsFound;
        }
        
        if (showRow && statusFilter !== 'all') {
            const rowStatus = row.getAttribute('data-status');
            if (rowStatus !== statusFilter) {
                showRow = false;
            }
        }
        
        if (showRow && searchTerm.length > 0) {
            highlightText(row, searchTerms);
        } else {
            removeHighlight(row);
        }
        
        if (showRow) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    const totalRows = tableRows.length;
    const statsDiv = document.getElementById('searchStats');
    const noResultsDiv = document.getElementById('noResults');
    const table = document.getElementById('beneficiaryTable');
    
    if (visibleCount === 0) {
        if (noResultsDiv) noResultsDiv.style.display = 'block';
        if (table) table.style.display = 'none';
    } else {
        if (noResultsDiv) noResultsDiv.style.display = 'none';
        if (table) table.style.display = '';
    }
    
    if (statsDiv) {
        if (searchTerm.length > 0 || statusFilter !== 'all') {
            statsDiv.innerHTML = `<i class="fas fa-filter me-1"></i> Showing ${visibleCount} of ${totalRows} beneficiaries`;
        } else {
            statsDiv.innerHTML = `<i class="fas fa-users me-1"></i> Total: ${totalRows} beneficiaries`;
        }
    }
}

function highlightText(row, searchTerms) {
    const textElements = row.querySelectorAll('.beneficiary-name, .beneficiary-father, .beneficiary-tazkira, .beneficiary-phone, td:nth-child(6)');
    
    textElements.forEach(element => {
        if (!element) return;
        
        let originalText = element.getAttribute('data-original-text');
        if (!originalText) {
            originalText = element.innerHTML;
            element.setAttribute('data-original-text', originalText);
        }
        
        let highlightedText = originalText;
        for (let term of searchTerms) {
            const regex = new RegExp(`(${term})`, 'gi');
            highlightedText = highlightedText.replace(regex, '<span class="highlight">$1</span>');
        }
        
        element.innerHTML = highlightedText;
    });
}

function removeHighlight(row) {
    const textElements = row.querySelectorAll('.beneficiary-name, .beneficiary-father, .beneficiary-tazkira, .beneficiary-phone, td:nth-child(6)');
    
    textElements.forEach(element => {
        const originalText = element.getAttribute('data-original-text');
        if (originalText) {
            element.innerHTML = originalText;
            element.removeAttribute('data-original-text');
        }
    });
}

// Photo preview
function previewPhoto(input) {
    let preview = document.getElementById('photoPreview');
    preview.innerHTML = '';
    
    if (input.files && input.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="photo-preview" alt="Preview">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Open create modal
function openCreateModal() {
    document.getElementById('beneficiaryForm').reset();
    document.getElementById('beneficiary_id').value = '';
    document.getElementById('method').value = 'POST';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Add New Beneficiary';
    document.getElementById('photoPreview').innerHTML = '';
    document.getElementById('district_id').innerHTML = '<option value="">Select District</option>';
    document.getElementById('village_id').innerHTML = '<option value="">Select Village</option>';
    clearErrors();
    window.beneficiaryModal.show();
}

// Edit beneficiary
function editBeneficiary(id) {
    clearErrors();
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Beneficiary';
    document.getElementById('beneficiary_id').value = id;
    document.getElementById('method').value = 'PUT';
    
    fetch(`/admin/beneficiaries/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let beneficiary = data.beneficiary;
                document.getElementById('full_name').value = beneficiary.full_name;
                document.getElementById('father_name').value = beneficiary.father_name;
                document.getElementById('date_of_birth').value = beneficiary.date_of_birth;
                document.getElementById('gender').value = beneficiary.gender;
                document.getElementById('tazkira_number').value = beneficiary.tazkira_number;
                document.getElementById('phone_number').value = beneficiary.phone_number;
                document.getElementById('province_id').value = beneficiary.province_id;
                document.getElementById('registered_by').value = beneficiary.registered_by;
                document.getElementById('status').value = beneficiary.status;
                
                // Trigger province change to load districts
                const event = new Event('change');
                document.getElementById('province_id').dispatchEvent(event);
                
                // Wait for districts to load then set values
                setTimeout(() => {
                    document.getElementById('district_id').value = beneficiary.district_id;
                    // Trigger district change to load villages
                    document.getElementById('district_id').dispatchEvent(event);
                    
                    setTimeout(() => {
                        if (beneficiary.village_id) {
                            document.getElementById('village_id').value = beneficiary.village_id;
                        }
                    }, 300);
                }, 300);
                
                if (beneficiary.photo) {
                    document.getElementById('photoPreview').innerHTML = `
                        <img src="/storage/${beneficiary.photo}" class="photo-preview" alt="Current Photo">
                        <small class="text-muted d-block">Current photo</small>
                    `;
                } else {
                    document.getElementById('photoPreview').innerHTML = '';
                }
                
                window.beneficiaryModal.show();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load beneficiary data',
                    timer: 3000
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load beneficiary data',
                timer: 3000
            });
        });
}

// View beneficiary
function viewBeneficiary(id) {
    fetch(`/admin/beneficiaries/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let beneficiary = data.beneficiary;
                let projectsHtml = '';
                
                if (beneficiary.projects && beneficiary.projects.length > 0) {
                    projectsHtml = '<div class="mt-4"><h6 class="fw-bold mb-3">Related Projects</h6><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Project</th><th>Assistance Type</th><th>Assigned Date</th><th>Status</th></tr></thead><tbody>';
                    beneficiary.projects.forEach(project => {
                        projectsHtml += `<tr>
                            <td>${escapeHtml(project.title)}</td>
                            <td><span class="badge bg-info">${escapeHtml(project.pivot.assistance_type)}</span></td>
                            <td>${project.pivot.assigned_date}</td>
                            <td><span class="project-badge project-badge-${project.status}">${escapeHtml(project.status)}</span></td>
                        </tr>`;
                    });
                    projectsHtml += '</tbody></table></div></div>';
                } else {
                    projectsHtml = '<div class="mt-4"><p class="text-muted">No projects assigned yet.</p></div>';
                }
                
                document.getElementById('viewDetails').innerHTML = `
                    <div class="text-center mb-4">
                        ${beneficiary.photo ? 
                            `<img src="/storage/${beneficiary.photo}" class="rounded-circle shadow" width="120" height="120" style="object-fit: cover;">` :
                            `<div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-4x text-secondary"></i>
                            </div>`
                        }
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Full Name</div>
                                <div class="detail-value"><strong>${escapeHtml(beneficiary.full_name)}</strong></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Father Name</div>
                                <div class="detail-value">${escapeHtml(beneficiary.father_name)}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Date of Birth</div>
                                <div class="detail-value">${beneficiary.date_of_birth} (Age: ${calculateAge(beneficiary.date_of_birth)} years)</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Gender</div>
                                <div class="detail-value">${escapeHtml(beneficiary.gender)}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Tazkira Number</div>
                                <div class="detail-value">${escapeHtml(beneficiary.tazkira_number)}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Phone Number</div>
                                <div class="detail-value">${escapeHtml(beneficiary.phone_number || '-')}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Location</div>
                                <div class="detail-value">
                                    ${escapeHtml(beneficiary.province?.name || 'N/A')}<br>
                                    ${escapeHtml(beneficiary.district?.name || 'N/A')}
                                    ${beneficiary.village ? `<br>${escapeHtml(beneficiary.village.name)}` : ''}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Registered By</div>
                                <div class="detail-value">${escapeHtml(beneficiary.registered_by?.first_name || '-')} ${escapeHtml(beneficiary.registered_by?.last_name || '')}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Status</div>
                                <div class="detail-value">
                                    <span class="status-badge ${beneficiary.status ? 'bg-success' : 'bg-secondary'}">
                                        ${beneficiary.status ? 'Active' : 'Inactive'}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    ${projectsHtml}
                `;
                window.viewModal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load beneficiary details',
                timer: 3000
            });
        });
}

function calculateAge(dateOfBirth) {
    const today = new Date();
    const birthDate = new Date(dateOfBirth);
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
}

// Save beneficiary
function saveBeneficiary() {
    let form = document.getElementById('beneficiaryForm');
    let formData = new FormData(form);
    let beneficiaryId = document.getElementById('beneficiary_id').value;
    let method = document.getElementById('method').value;
    
    if (method === 'PUT') {
        formData.append('_method', 'PUT');
    }
    
    let url = beneficiaryId ? `/admin/beneficiaries/${beneficiaryId}` : '/admin/beneficiaries';
    
    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
            window.beneficiaryModal.hide();
            setTimeout(() => location.reload(), 1500);
        } else if (data.errors) {
            displayErrors(data.errors);
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please check the form for errors',
                timer: 3000
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Something went wrong!',
            timer: 3000
        });
    });
}

// Delete beneficiary
function deleteBeneficiary(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/beneficiaries/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire(
                        'Deleted!',
                        data.message,
                        'success'
                    );
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire('Error!', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete beneficiary',
                    timer: 3000
                });
            });
        }
    });
}

// Display validation errors
function displayErrors(errors) {
    clearErrors();
    for (let field in errors) {
        let errorDiv = document.getElementById(`${field}_error`);
        let input = document.getElementById(field);
        if (errorDiv) {
            errorDiv.textContent = errors[field][0];
            errorDiv.style.display = 'block';
        }
        if (input) {
            input.classList.add('is-invalid');
        }
    }
}

// Clear validation errors
function clearErrors() {
    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
        el.style.display = 'none';
    });
    document.querySelectorAll('.form-control, .form-select').forEach(el => {
        el.classList.remove('is-invalid');
    });
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
@endsection