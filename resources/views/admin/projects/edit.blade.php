@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-3 px-md-4">

    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h4 class="mb-0 fw-bold text-primary">Edit Project</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" id="projectForm">
                    
                        @csrf
                        @method('PUT')

                        {{-- STEP 1: Project Basic Info (هماغه) --}}
                        <div id="step1">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-primary">Step 1: Project Information</h5>
                                <button type="button" class="btn btn-primary" id="nextToStep2">Next: Manage Beneficiaries →</button>
                            </div>
                            <hr>
                            <!-- د پاتې سټیپ 1 فیلډونه دلته راځي - هماغه ډول پاتې دي -->
                            <div class="row g-4">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Project Title *</label>
                                        <input type="text" name="title" class="form-control" value="{{ old('title', $project->title) }}">
                                        <div class="error-message text-danger small mt-1" data-field="title"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Sector *</label>
                                        <select name="category_id" class="form-select">
                                            <option value="">Select Sector</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ ($project->category_id == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="error-message text-danger small mt-1" data-field="category_id"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Donor *</label>
                                        <select name="donor_id" class="form-select">
                                            <option value="">Select Donor</option>
                                            @foreach($donors as $donor)
                                                <option value="{{ $donor->id }}" {{ ($project->donor_id == $donor->id) ? 'selected' : '' }}>{{ $donor->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="error-message text-danger small mt-1" data-field="donor_id"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Short Description</label>
                                        <textarea name="short_description" class="form-control" rows="3">{{ old('short_description', $project->short_description) }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Full Description *</label>
                                        <textarea name="full_description" class="form-control" rows="5">{{ old('full_description', $project->full_description) }}</textarea>
                                        <div class="error-message text-danger small mt-1" data-field="full_description"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Project Details</label>
                                        <textarea name="details_text" class="form-control" rows="6">{{ old('details_text', $project->details_text) }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Start Date *</label>
                                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $project->start_date) }}">
                                        <div class="error-message text-danger small mt-1" data-field="start_date"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">End Date</label>
                                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $project->end_date) }}">
                                        <div class="error-message text-danger small mt-1" data-field="end_date"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Total Beneficiaries Limit *</label>
                                        <input type="number" name="beneficiaries_limit" id="beneficiaries_limit" class="form-control" min="1" value="{{ old('beneficiaries_limit', $project->beneficiaries_limit ?? 100) }}">
                                        <small class="text-muted">Maximum number of beneficiaries for this project</small>
                                        <div class="error-message text-danger small mt-1" data-field="beneficiaries_limit"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Project Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png">
                                        <small class="text-muted">Max 2MB (JPG, JPEG, PNG)</small>
                                        @if($project->image)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/'.$project->image) }}" class="img-fluid rounded" width="120">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="form-label fw-bold mb-2">Implementation Provinces *</label>
                                <div class="error-message text-danger small mb-2" data-field="provinces"></div>
                                <div class="row g-2">
                                    @foreach($provinces as $province)
                                        <div class="col-lg-3 col-md-4 col-sm-6">
                                            <div class="form-check border rounded p-2">
                                                <input type="checkbox" name="provinces[]" value="{{ $province->id }}" class="form-check-input province-checkbox" id="province{{ $province->id }}" {{ $project->provinces->contains($province->id) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="province{{ $province->id }}">{{ $province->name }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- STEP 2: Beneficiaries & Staff Assignment --}}
                        <div id="step2" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-primary">Step 2: Beneficiaries & Staff Assignment</h5>
                                <div>
                                    <button type="button" class="btn btn-outline-secondary me-2" id="backToStep1">← Back to Project Info</button>
                                    <button type="submit" class="btn btn-success" id="submitBtn">Update Project</button>
                                </div>
                            </div>
                            <hr>

                            {{-- Limit Progress Bar --}}
                            <div class="alert alert-info mb-3" id="limitAlert">
                                <div class="d-flex justify-content-between">
                                    <span><i class="bi bi-info-circle"></i> Beneficiary Limit: <strong id="limitValue">0</strong></span>
                                    <span>Added: <strong id="addedCount">0</strong></span>
                                    <span>Remaining: <strong id="remainingCount">0</strong></span>
                                </div>
                                <div class="progress mt-2" style="height: 10px;">
                                    <div id="limitProgress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                </div>
                            </div>

                            <div class="row">
                                {{-- Beneficiaries Table --}}
                                <div class="col-md-6">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <strong><i class="bi bi-person"></i> Beneficiaries List</strong>
                                            <span class="badge bg-primary float-end" id="selectedBeneficiariesCount">0</span>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="p-2 border-bottom">
                                                <input type="text" id="searchBeneficiaries" class="form-control form-control-sm" placeholder="Search beneficiaries...">
                                            </div>
                                            <div style="max-height: 400px; overflow-y: auto;">
                                                <table class="table table-sm table-hover mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th width="40"><input type="checkbox" id="checkAllBeneficiaries"></th>
                                                            <th>Name</th>
                                                            <th>Tazkira</th>
                                                            <th>Location</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="beneficiariesTableBody">
                                                        @foreach($beneficiaries as $beneficiary)
                                                        @php
                                                            $isAssigned = $project->beneficiaryAssignments->contains('beneficiary_id', $beneficiary->id);
                                                        @endphp
                                                        <tr class="beneficiary-row {{ $isAssigned ? 'table-success' : '' }}" data-id="{{ $beneficiary->id }}">
                                                            <td><input type="checkbox" class="beneficiary-checkbox" value="{{ $beneficiary->id }}" {{ $isAssigned ? 'checked' : '' }}></td>
                                                            <td><strong>{{ $beneficiary->full_name }}</strong><br><small class="text-muted">Father: {{ $beneficiary->father_name }}</small></td>
                                                            <td>{{ $beneficiary->tazkira_number }}</td>
                                                            <td>{{ $beneficiary->province->name ?? '' }}<br><small>{{ $beneficiary->district->name ?? '' }}</small></td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Staff Table --}}
                                <div class="col-md-6">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <strong><i class="bi bi-person-badge"></i> Staff Members List</strong>
                                            <span class="badge bg-primary float-end" id="selectedStaffCount">0</span>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="p-2 border-bottom">
                                                <input type="text" id="searchStaff" class="form-control form-control-sm" placeholder="Search staff...">
                                            </div>
                                            <div style="max-height: 400px; overflow-y: auto;">
                                                <table class="table table-sm table-hover mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th width="40"><input type="checkbox" id="checkAllStaff"></th>
                                                            <th>Name</th>
                                                            <th>Position</th>
                                                            <th>Contact</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="staffTableBody">
                                                        @foreach($staffMembers as $staff)
                                                        @php
                                                            // وګورئ چې آیا دا کارمند دمخه کوم بینیفیشري ته اساین شوی دی
                                                            $isAssigned = $project->beneficiaryAssignments->contains('assigned_staff_id', $staff->id);
                                                        @endphp
                                                        <tr class="staff-row {{ $isAssigned ? 'table-success' : '' }}" data-id="{{ $staff->id }}">
                                                            <td><input type="checkbox" class="staff-checkbox" value="{{ $staff->id }}" {{ $isAssigned ? 'checked' : '' }}></td>
                                                            <td><strong>{{ $staff->first_name }} {{ $staff->last_name }}</strong></td>
                                                            <td>{{ $staff->position }}</td>
                                                            <td>@if($staff->phone) {{ $staff->phone }} @endif</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Sync Button (Replace with selected) --}}
                            <div class="mt-3 text-center">
                                <button type="button" class="btn btn-primary" id="syncAssignmentsBtn">
                                    <i class="bi bi-arrow-repeat"></i> Sync with Selected
                                </button>
                                <button type="button" class="btn btn-success" id="bulkAssignBtn">
                                    <i class="bi bi-plus-circle"></i> Add Selected Beneficiaries (Keep Existing)
                                </button>
                            </div>
                            <p class="text-muted small text-center mt-2">
                                <strong>Sync:</strong> Replace all assignments with currently selected beneficiaries and staff.<br>
                                <strong>Add:</strong> Add new assignments without removing existing ones.
                            </p>

                            {{-- Assigned Beneficiaries List --}}
                            <div class="mt-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold">
                                        <i class="bi bi-list-check"></i> Assigned Beneficiaries (<span id="assignedCount">0</span> / <span id="assignedLimit">0</span>)
                                    </h6>
                                    <div>
                                        <input type="text" id="searchAssigned" class="form-control form-control-sm" placeholder="Search assigned beneficiaries..." style="width: 250px; display: inline-block;">
                                        <button type="button" class="btn btn-sm btn-danger ms-2" id="clearAllAssignments">Clear All</button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="assignedListTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="50">#</th>
                                                <th>Beneficiary Details</th>
                                                <th>Assigned Staff</th>
                                                <th>Assistance Type</th>
                                                <th>Notes</th>
                                                <th width="80">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="assignedListBody">
                                            <tr><td colspan="6" class="text-center text-muted py-3">Loading existing assignments...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ========== STORE ASSIGNMENTS FROM EXISTING DATA ==========
let assignmentsMap = new Map();
let beneficiariesLimit = {{ $project->beneficiaries_limit ?? 100 }};

@if($project->beneficiaryAssignments)
    @foreach($project->beneficiaryAssignments as $assignment)
        @php
            $beneficiaryId = $assignment->beneficiary_id;
        @endphp
        if (!assignmentsMap.has('{{ $beneficiaryId }}')) {
            assignmentsMap.set('{{ $beneficiaryId }}', {
                id: {{ $assignment->id }},
                beneficiary_id: {{ $assignment->beneficiary_id }},
                beneficiary_name: "{{ addslashes($assignment->beneficiary->full_name) }}",
                beneficiary_father: "{{ addslashes($assignment->beneficiary->father_name) }}",
                beneficiary_tazkira: "{{ addslashes($assignment->beneficiary->tazkira_number) }}",
                beneficiary_location: "{{ addslashes($assignment->beneficiary->province->name ?? '') }}",
                staff: [],
                assistance_type: "{{ addslashes($assignment->assistance_type) }}",
                notes: "{{ addslashes($assignment->notes) }}"
            });
        }
        @if($assignment->assignedStaff)
        assignmentsMap.get('{{ $beneficiaryId }}').staff.push({
            id: {{ $assignment->assigned_staff_id }},
            name: "{{ addslashes($assignment->assignedStaff->first_name . ' ' . $assignment->assignedStaff->last_name) }}"
        });
        @endif
    @endforeach
@endif

// ========== STEP NAVIGATION (هماغه) ==========
document.getElementById('nextToStep2').addEventListener('click', function() {
    let isValid = true;
    const requiredFields = ['title', 'category_id', 'donor_id', 'full_description', 'start_date'];
    requiredFields.forEach(field => {
        const input = document.querySelector(`[name="${field}"]`);
        if (input && !input.value) {
            isValid = false;
            const errorDiv = document.querySelector(`.error-message[data-field="${field}"]`);
            if (errorDiv) errorDiv.innerHTML = 'This field is required';
        }
    });
    
    const limitInput = document.getElementById('beneficiaries_limit');
    if (limitInput && (!limitInput.value || limitInput.value < 1)) {
        isValid = false;
        document.querySelector(`.error-message[data-field="beneficiaries_limit"]`).innerHTML = 'Please enter a valid limit';
    }
    
    const provincesChecked = document.querySelectorAll('input[name="provinces[]"]:checked').length;
    if (provincesChecked === 0) {
        isValid = false;
        document.querySelector(`.error-message[data-field="provinces"]`).innerHTML = 'Please select at least one province';
    }
    
    if (isValid) {
        beneficiariesLimit = parseInt(limitInput.value);
        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'block';
        updateLimitDisplay();
        updateAssignedListTable();
    } else {
        Swal.fire('Validation Error', 'Please fill all required fields', 'error');
    }
});

document.getElementById('backToStep1').addEventListener('click', function() {
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step1').style.display = 'block';
});

// ========== UPDATE LIMIT DISPLAY ==========
function updateLimitDisplay() {
    const added = assignmentsMap.size;
    const remaining = beneficiariesLimit - added;
    const percentage = (added / beneficiariesLimit) * 100;
    
    document.getElementById('limitValue').innerText = beneficiariesLimit;
    document.getElementById('addedCount').innerText = added;
    document.getElementById('remainingCount').innerText = remaining;
    document.getElementById('assignedCount').innerText = added;
    document.getElementById('assignedLimit').innerText = beneficiariesLimit;
    document.getElementById('limitProgress').style.width = percentage + '%';
    
    if (percentage >= 90) {
        document.getElementById('limitProgress').className = 'progress-bar bg-warning';
    } else if (percentage >= 100) {
        document.getElementById('limitProgress').className = 'progress-bar bg-danger';
    } else {
        document.getElementById('limitProgress').className = 'progress-bar bg-success';
    }
    
    if (remaining <= 10 && remaining > 0) {
        Swal.fire({ icon: 'warning', title: 'Limit Warning', text: `Only ${remaining} slots remaining!`, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
    } else if (remaining === 0) {
        Swal.fire({ icon: 'error', title: 'Limit Reached', text: 'Beneficiary limit has been reached!', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
    }
}

// ========== UPDATE SELECTED COUNTS ==========
function updateSelectedCounts() {
    document.getElementById('selectedBeneficiariesCount').innerText = document.querySelectorAll('.beneficiary-checkbox:checked').length;
    document.getElementById('selectedStaffCount').innerText = document.querySelectorAll('.staff-checkbox:checked').length;
}

// Checkbox events
document.getElementById('checkAllBeneficiaries').addEventListener('change', function() {
    document.querySelectorAll('.beneficiary-checkbox').forEach(cb => cb.checked = this.checked);
    updateSelectedCounts();
});

document.getElementById('checkAllStaff').addEventListener('change', function() {
    document.querySelectorAll('.staff-checkbox').forEach(cb => cb.checked = this.checked);
    updateSelectedCounts();
});

document.querySelectorAll('.beneficiary-checkbox').forEach(cb => cb.addEventListener('change', () => updateSelectedCounts()));
document.querySelectorAll('.staff-checkbox').forEach(cb => cb.addEventListener('change', () => updateSelectedCounts()));

// ========== SYNC FUNCTION (Replace all assignments with selected beneficiaries + staff) ==========
document.getElementById('syncAssignmentsBtn').addEventListener('click', function() {
    const selectedBeneficiaries = document.querySelectorAll('.beneficiary-checkbox:checked');
    const selectedStaff = document.querySelectorAll('.staff-checkbox:checked');
    
    if (selectedBeneficiaries.length === 0) {
        Swal.fire('Warning', 'Please select at least one beneficiary', 'warning');
        return;
    }
    
    if (selectedStaff.length === 0) {
        Swal.fire('Warning', 'Please select at least one staff member', 'warning');
        return;
    }
    
    if (selectedBeneficiaries.length > beneficiariesLimit) {
        Swal.fire('Limit Error', `Cannot select more than ${beneficiariesLimit} beneficiaries`, 'error');
        return;
    }
    
    Swal.fire({
        title: 'Sync Assignments',
        text: `This will replace all current assignments with ${selectedBeneficiaries.length} beneficiaries and ${selectedStaff.length} staff members. Continue?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Sync',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Clear existing assignments
            assignmentsMap.clear();
            
            // Get staff list
            const staffList = Array.from(selectedStaff).map(cb => {
                const row = cb.closest('.staff-row');
                return { id: row.dataset.id, name: row.querySelector('td:nth-child(2) strong').innerText };
            });
            
            // Add each selected beneficiary with all selected staff
            selectedBeneficiaries.forEach(cb => {
                const row = cb.closest('.beneficiary-row');
                const beneficiaryId = row.dataset.id;
                
                assignmentsMap.set(beneficiaryId, {
                    id: null,
                    beneficiary_id: beneficiaryId,
                    beneficiary_name: row.querySelector('td:nth-child(2) strong').innerText,
                    beneficiary_father: row.querySelector('td:nth-child(2) small').innerText.replace('Father: ', ''),
                    beneficiary_tazkira: row.querySelector('td:nth-child(3)').innerText,
                    beneficiary_location: row.querySelector('td:nth-child(4)').innerText,
                    staff: [...staffList],
                    assistance_type: '',
                    notes: ''
                });
            });
            
            updateAssignedListTable();
            updateLimitDisplay();
            Swal.fire('Synced', `Assignments replaced with ${selectedBeneficiaries.length} beneficiaries`, 'success');
        }
    });
});

// ========== ADD FUNCTION (Keep existing, add new) ==========
document.getElementById('bulkAssignBtn').addEventListener('click', function() {
    const selectedBeneficiaries = document.querySelectorAll('.beneficiary-checkbox:checked');
    const selectedStaff = document.querySelectorAll('.staff-checkbox:checked');
    
    if (selectedBeneficiaries.length === 0) {
        Swal.fire('Warning', 'Please select at least one beneficiary', 'warning');
        return;
    }
    
    if (selectedStaff.length === 0) {
        Swal.fire('Warning', 'Please select at least one staff member', 'warning');
        return;
    }
    
    const currentCount = assignmentsMap.size;
    let newBeneficiariesCount = 0;
    selectedBeneficiaries.forEach(cb => {
        const id = cb.closest('.beneficiary-row').dataset.id;
        if (!assignmentsMap.has(id)) newBeneficiariesCount++;
    });
    
    if (currentCount + newBeneficiariesCount > beneficiariesLimit) {
        Swal.fire('Limit Reached', `Cannot add ${newBeneficiariesCount} beneficiaries. Only ${beneficiariesLimit - currentCount} slots remaining.`, 'error');
        return;
    }
    
    Swal.fire({
        title: 'Add Beneficiaries',
        html: `<div class="text-start">
            <p>Adding <strong>${selectedBeneficiaries.length}</strong> beneficiary(ies).</p>
            <div class="mb-3"><label>Assistance Type (Optional)</label><input type="text" id="bulkAssistanceType" class="form-control"></div>
            <div class="mb-3"><label>Notes (Optional)</label><textarea id="bulkNotes" class="form-control" rows="2"></textarea></div>
        </div>`,
        showCancelButton: true,
        confirmButtonText: 'Add Beneficiaries',
        preConfirm: () => ({ assistance_type: document.getElementById('bulkAssistanceType').value, notes: document.getElementById('bulkNotes').value })
    }).then((result) => {
        if (result.isConfirmed) {
            const staffList = Array.from(selectedStaff).map(cb => {
                const row = cb.closest('.staff-row');
                return { id: row.dataset.id, name: row.querySelector('td:nth-child(2) strong').innerText };
            });
            
            selectedBeneficiaries.forEach(cb => {
                const row = cb.closest('.beneficiary-row');
                const beneficiaryId = row.dataset.id;
                
                if (assignmentsMap.has(beneficiaryId)) {
                    // Merge staff
                    const existing = assignmentsMap.get(beneficiaryId);
                    staffList.forEach(staff => {
                        if (!existing.staff.some(s => s.id === staff.id)) {
                            existing.staff.push(staff);
                        }
                    });
                    if (result.value.assistance_type) existing.assistance_type = result.value.assistance_type;
                    if (result.value.notes) existing.notes = result.value.notes;
                } else {
                    assignmentsMap.set(beneficiaryId, {
                        id: null,
                        beneficiary_id: beneficiaryId,
                        beneficiary_name: row.querySelector('td:nth-child(2) strong').innerText,
                        beneficiary_father: row.querySelector('td:nth-child(2) small').innerText.replace('Father: ', ''),
                        beneficiary_tazkira: row.querySelector('td:nth-child(3)').innerText,
                        beneficiary_location: row.querySelector('td:nth-child(4)').innerText,
                        staff: [...staffList],
                        assistance_type: result.value.assistance_type,
                        notes: result.value.notes
                    });
                }
            });
            
            updateAssignedListTable();
            updateLimitDisplay();
            Swal.fire('Success', `${selectedBeneficiaries.length} beneficiary(ies) processed`, 'success');
        }
    });
});

// ========== UPDATE ASSIGNED LIST TABLE ==========
function updateAssignedListTable() {
    const tbody = document.getElementById('assignedListBody');
    const assignments = Array.from(assignmentsMap.values());
    
    if (assignments.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">No beneficiaries assigned yet.</td></tr>';
        updateHiddenInputs();
        return;
    }
    
    tbody.innerHTML = '';
    assignments.forEach((item, index) => {
        const row = tbody.insertRow();
        const staffNames = item.staff.map(s => s.name).join(', ');
        
        row.insertCell(0).innerHTML = index + 1;
        row.insertCell(1).innerHTML = `<strong>${escapeHtml(item.beneficiary_name)}</strong><br><small>Father: ${escapeHtml(item.beneficiary_father)} | Tazkira: ${escapeHtml(item.beneficiary_tazkira)}</small>`;
        row.insertCell(2).innerHTML = staffNames ? `<strong>${escapeHtml(staffNames)}</strong>` : '<span class="text-muted">Not assigned</span>';
        row.insertCell(3).innerHTML = escapeHtml(item.assistance_type) || '-';
        row.insertCell(4).innerHTML = escapeHtml(item.notes) || '-';
        row.insertCell(5).innerHTML = `<button type="button" class="btn btn-sm btn-outline-primary edit-assignment" data-id="${item.beneficiary_id}"><i class="bi bi-pencil"></i></button> <button type="button" class="btn btn-sm btn-outline-danger remove-assignment" data-id="${item.beneficiary_id}"><i class="bi bi-trash"></i></button>`;
    });
    
    // Remove assignment
    document.querySelectorAll('.remove-assignment').forEach(btn => {
        btn.addEventListener('click', function() {
            const beneficiaryId = this.dataset.id;
            assignmentsMap.delete(beneficiaryId);
            updateAssignedListTable();
            updateLimitDisplay();
            Swal.fire('Removed', 'Beneficiary removed', 'success');
        });
    });
    
    // Edit assignment
    document.querySelectorAll('.edit-assignment').forEach(btn => {
        btn.addEventListener('click', function() {
            const item = assignmentsMap.get(this.dataset.id);
            const staffOptions = Array.from(document.querySelectorAll('.staff-row')).map(r => ({ id: r.dataset.id, name: r.querySelector('td:nth-child(2) strong').innerText }));
            const currentStaffIds = item.staff.map(s => s.id);
            
            Swal.fire({
                title: `Edit: ${item.beneficiary_name}`,
                html: `<div class="text-start">
                    <div class="mb-3"><label>Assigned Staff</label><select id="editStaffSelect" class="form-select" multiple style="height: 150px;">
                        ${staffOptions.map(s => `<option value="${s.id}" ${currentStaffIds.includes(s.id) ? 'selected' : ''}>${s.name}</option>`).join('')}
                    </select><small>Hold Ctrl/Cmd to select multiple</small></div>
                    <div class="mb-3"><label>Assistance Type</label><input type="text" id="editAssistanceType" class="form-control" value="${escapeHtml(item.assistance_type || '')}"></div>
                    <div class="mb-3"><label>Notes</label><textarea id="editNotes" class="form-control" rows="2">${escapeHtml(item.notes || '')}</textarea></div>
                </div>`,
                showCancelButton: true,
                confirmButtonText: 'Save',
                preConfirm: () => ({
                    staff: Array.from(document.getElementById('editStaffSelect').selectedOptions).map(opt => ({ id: opt.value, name: opt.text })),
                    assistance_type: document.getElementById('editAssistanceType').value,
                    notes: document.getElementById('editNotes').value
                })
            }).then((result) => {
                if (result.isConfirmed) {
                    item.staff = result.value.staff;
                    item.assistance_type = result.value.assistance_type;
                    item.notes = result.value.notes;
                    assignmentsMap.set(item.beneficiary_id, item);
                    updateAssignedListTable();
                    Swal.fire('Updated', 'Assignment updated', 'success');
                }
            });
        });
    });
    
    updateHiddenInputs();
}

// ========== CLEAR ALL ==========
document.getElementById('clearAllAssignments').addEventListener('click', function() {
    if (assignmentsMap.size === 0) return;
    Swal.fire({ title: 'Clear All?', text: `Remove all ${assignmentsMap.size} assignments?`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Yes' })
        .then((result) => { if (result.isConfirmed) { assignmentsMap.clear(); updateAssignedListTable(); updateLimitDisplay(); Swal.fire('Cleared', 'All assignments removed', 'success'); } });
});

// ========== SEARCH ==========
document.getElementById('searchBeneficiaries').addEventListener('input', function() {
    const search = this.value.toLowerCase();
    document.querySelectorAll('.beneficiary-row').forEach(row => row.style.display = row.textContent.toLowerCase().includes(search) ? '' : 'none');
});
document.getElementById('searchStaff').addEventListener('input', function() {
    const search = this.value.toLowerCase();
    document.querySelectorAll('.staff-row').forEach(row => row.style.display = row.textContent.toLowerCase().includes(search) ? '' : 'none');
});
document.getElementById('searchAssigned').addEventListener('input', function() {
    const search = this.value.toLowerCase();
    document.querySelectorAll('#assignedListBody tr').forEach(row => {
        if (row.cells && row.cells[1]) row.style.display = row.cells[1].textContent.toLowerCase().includes(search) ? '' : 'none';
    });
});

// ========== UPDATE HIDDEN INPUTS ==========
function updateHiddenInputs() {
    document.querySelectorAll('input[name^="beneficiary_assignments"]').forEach(el => el.remove());
    const assignments = Array.from(assignmentsMap.values());
    assignments.forEach((item, index) => {
        const prefix = `beneficiary_assignments[${index}]`;
        
        if (item.id) {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `${prefix}[id]`;
            idInput.value = item.id;
            document.getElementById('projectForm').appendChild(idInput);
        }
        
        const beneficiaryInput = document.createElement('input');
        beneficiaryInput.type = 'hidden';
        beneficiaryInput.name = `${prefix}[beneficiary_id]`;
        beneficiaryInput.value = item.beneficiary_id;
        document.getElementById('projectForm').appendChild(beneficiaryInput);
        
        const staffInput = document.createElement('input');
        staffInput.type = 'hidden';
        staffInput.name = `${prefix}[assigned_staff_ids]`;
        staffInput.value = item.staff.map(s => s.id).join(',');
        document.getElementById('projectForm').appendChild(staffInput);
        
        const assistanceInput = document.createElement('input');
        assistanceInput.type = 'hidden';
        assistanceInput.name = `${prefix}[assistance_type]`;
        assistanceInput.value = item.assistance_type || '';
        document.getElementById('projectForm').appendChild(assistanceInput);
        
        const notesInput = document.createElement('input');
        notesInput.type = 'hidden';
        notesInput.name = `${prefix}[notes]`;
        notesInput.value = item.notes || '';
        document.getElementById('projectForm').appendChild(notesInput);
    });
}

function escapeHtml(text) { if (!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }

// ========== FORM SUBMISSION ==========
document.getElementById('projectForm').addEventListener('submit', async function(e){
    e.preventDefault();
    document.querySelectorAll('.error-message').forEach(el => el.innerHTML = '');
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Updating...';
    let formData = new FormData(this);
    formData.append('beneficiaries_limit', beneficiariesLimit);
    try {
        const response = await fetch(this.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value, 'Accept': 'application/json' }, body: formData });
        const data = await response.json();
        if(data.success){
            await Swal.fire({ icon: 'success', title: 'Success!', text: data.message, timer: 1500, showConfirmButton: false });
            window.location.href = "{{ route('projects.index') }}";
        } else {
            if(data.errors){
                for (const [field, messages] of Object.entries(data.errors)) {
                    const errorElement = document.querySelector(`.error-message[data-field="${field}"]`);
                    if(errorElement) errorElement.innerHTML = messages.join('<br>');
                }
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Please check the form for errors' });
            } else { Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'An error occurred' }); }
        }
    } catch (error) { Swal.fire({ icon: 'error', title: 'Error', text: 'Network error. Please try again.' }); }
    finally { submitBtn.disabled = false; submitBtn.innerHTML = originalText; }
});

// Initialize
document.getElementById('beneficiaries_limit').addEventListener('change', function() { beneficiariesLimit = parseInt(this.value) || 100; updateLimitDisplay(); });
updateLimitDisplay();
updateSelectedCounts();
</script>

<style>
.error-message { font-size: 0.875rem; }
.beneficiary-row:hover, .staff-row:hover { background-color: #f8f9fa; }
.table-success { background-color: #d1e7dd !important; }
#assignedListTable td { vertical-align: middle; }
.progress { border-radius: 5px; }
</style>
@endsection