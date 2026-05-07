{{-- resources/views/admin/projects/create.blade.php --}}

@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Create New Project</h1>
                <p class="page-subtitle">Add a new project to your organization's portfolio</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Projects</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" id="projectForm">
            @csrf

            <!-- Step 1: Project Basic Info -->
            <div id="step1" class="form-step active">
                <div class="form-card-header">
                    <div class="step-indicator">
                        <div class="step-number">1</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step-title">
                        <h3>Project Information</h3>
                        <p>Basic details about your project</p>
                    </div>
                    <button type="button" class="btn-next-step" id="nextToStep2">Next: Add Beneficiaries & Staff <i class="fas fa-arrow-right"></i></button>
                </div>

                <div class="form-card-body">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <!-- Project Title -->
                            <div class="form-group">
                                <label class="form-label">Project Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Enter project title">
                                <div class="error-message" data-field="title"></div>
                            </div>

                            <!-- Sector & Donor Row -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Sector <span class="text-danger">*</span></label>
                                        <select name="category_id" class="form-control">
                                            <option value="">Select Sector</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="error-message" data-field="category_id"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Donor <span class="text-danger">*</span></label>
                                        <select name="donor_id" class="form-control">
                                            <option value="">Select Donor</option>
                                            @foreach($donors as $donor)
                                                <option value="{{ $donor->id }}">{{ $donor->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="error-message" data-field="donor_id"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Short Description -->
                            <div class="form-group">
                                <label class="form-label">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="3" placeholder="Brief description of the project">{{ old('short_description') }}</textarea>
                            </div>

                            <!-- Full Description -->
                            <div class="form-group">
                                <label class="form-label">Full Description <span class="text-danger">*</span></label>
                                <textarea name="full_description" class="form-control" rows="5" placeholder="Detailed description of the project">{{ old('full_description') }}</textarea>
                                <div class="error-message" data-field="full_description"></div>
                            </div>

                            <!-- Project Details -->
                            <div class="form-group">
                                <label class="form-label">Project Details</label>
                                <textarea name="details_text" class="form-control" rows="6" placeholder="Additional project details, implementation strategy, etc.">{{ old('details_text') }}</textarea>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Start Date -->
                            <div class="form-group">
                                <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                                <div class="error-message" data-field="start_date"></div>
                            </div>

                            <!-- End Date -->
                            <div class="form-group">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                                <div class="error-message" data-field="end_date"></div>
                            </div>

                            <!-- Beneficiaries Limit -->
                            <div class="form-group" id="beneficiariesLimitGroup">
                                <label class="form-label">Total Beneficiaries Limit <span class="text-danger">*</span></label>
                                <input type="number" name="beneficiaries_limit" id="beneficiaries_limit" class="form-control" min="1" value="{{ old('beneficiaries_limit', 100) }}">
                                <small class="form-hint">Maximum number of beneficiaries for this project</small>
                                <div class="error-message" data-field="beneficiaries_limit"></div>
                            </div>

                            <!-- Beneficiary Selection Type -->
                            <div class="form-group">
                                <label class="form-label">Beneficiary Selection Method <span class="text-danger">*</span></label>
                                <div class="selection-type-group">
                                    <label class="selection-option">
                                        <input type="radio" name="beneficiary_selection_type" id="selection_type_list" value="list" class="form-check-input" checked>
                                        <div class="selection-option-content">
                                            <i class="fas fa-list-ul"></i>
                                            <div>
                                                <strong>Select from List</strong>
                                                <small>Select beneficiaries individually from the list</small>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="selection-option">
                                        <input type="radio" name="beneficiary_selection_type" id="selection_type_number" value="number" class="form-check-input">
                                        <div class="selection-option-content">
                                            <i class="fas fa-hashtag"></i>
                                            <div>
                                                <strong>Number Only</strong>
                                                <small>Only enter the total number of beneficiaries</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="error-message" data-field="beneficiary_selection_type"></div>
                            </div>

                            <!-- Expected Beneficiary Count (visible only when 'number' is selected) -->
                            <div class="form-group" id="expectedCountField" style="display: none;">
                                <label class="form-label">Expected Beneficiary Count <span class="text-danger">*</span></label>
                                <input type="number" name="expected_beneficiary_count" id="expected_beneficiary_count" class="form-control" min="1" value="{{ old('expected_beneficiary_count') }}">
                                <small class="form-hint">Enter the total number of beneficiaries for this project</small>
                                <div class="error-message" data-field="expected_beneficiary_count"></div>
                            </div>

                            <!-- Project Image -->
                            <div class="form-group">
                                <label class="form-label">Project Image</label>
                                <div class="file-upload-area">
                                    <input type="file" name="image" id="project_image" class="file-input" accept="image/jpeg,image/jpg,image/png">
                                    <label for="project_image" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                    <small class="form-hint">Max 2MB (JPG, JPEG, PNG)</small>
                                </div>
                                <div id="imagePreview" class="image-preview-container"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Implementation Provinces -->
                    <div class="form-group mt-3">
                        <label class="form-label">Implementation Provinces <span class="text-danger">*</span></label>
                        <div class="error-message" data-field="provinces"></div>
                        <div class="provinces-grid">
                            @foreach($provinces as $province)
                                <label class="province-checkbox">
                                    <input type="checkbox" name="provinces[]" value="{{ $province->id }}" class="province-checkbox-input">
                                    <span>{{ $province->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Beneficiaries & Staff Assignment -->
            <div id="step2" class="form-step" style="display: none;">
                <div class="form-card-header">
                    <div class="step-indicator">
                        <div class="step-number">2</div>
                        <div class="step-line step-complete"></div>
                    </div>
                    <div class="step-title">
                        <h3 id="step2Title">Beneficiaries & Staff Assignment</h3>
                        <p id="step2Subtitle">Select beneficiaries and assign staff members</p>
                    </div>
                    <div class="step-actions">
                        <button type="button" class="btn-outline-step" id="backToStep1"><i class="fas fa-arrow-left"></i> Back</button>
                        <button type="submit" class="btn-submit-step" id="submitBtn"><i class="fas fa-save"></i> Save Project</button>
                    </div>
                </div>

                <div class="form-card-body">
                    <!-- Limit Progress Bar -->
                    <div class="limit-alert" id="limitAlert">
                        <div class="limit-info">
                            <span><i class="fas fa-info-circle"></i> Beneficiary Limit: <strong id="limitValue">0</strong></span>
                            <span>Added: <strong id="addedCount">0</strong></span>
                            <span>Remaining: <strong id="remainingCount">0</strong></span>
                        </div>
                        <div class="progress-bar-custom">
                            <div id="limitProgress" class="progress-fill" style="width: 0%"></div>
                        </div>
                    </div>

                    <!-- Selection Type Message -->
                    <div class="alert-info" id="selectionTypeMessage" style="display: none;">
                        <i class="fas fa-info-circle"></i>
                        <span id="selectionTypeMessageText"></span>
                    </div>

                    <div class="two-columns">
                        <!-- Beneficiaries Section -->
                        <div class="column" id="beneficiariesSection">
                            <div class="section-card">
                                <div class="section-card-header">
                                    <i class="fas fa-users"></i>
                                    <h5>Beneficiaries List</h5>
                                    <span class="badge" id="selectedBeneficiariesCount">0</span>
                                </div>
                                <div class="section-card-body">
                                    <div class="search-wrapper">
                                        <i class="fas fa-search"></i>
                                        <input type="text" id="searchBeneficiaries" class="search-input" placeholder="Search beneficiaries...">
                                    </div>
                                    <div class="table-wrapper">
                                        <table class="compact-table">
                                            <thead>
                                                <tr>
                                                    <th width="40"><input type="checkbox" id="checkAllBeneficiaries"></th>
                                                    <th>Name</th>
                                                    <th>Tazkira</th>
                                                    <th>Location</th>
                                                </tr>
                                            </thead>
                                            <tbody id="beneficiariesTableBody">
                                                @foreach($beneficiaries as $beneficiary)
                                                <tr class="beneficiary-row" data-id="{{ $beneficiary->id }}">
                                                    <td><input type="checkbox" class="beneficiary-checkbox" value="{{ $beneficiary->id }}"></td>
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

                        <!-- Staff Section -->
                        <div class="column" id="staffSection">
                            <div class="section-card">
                                <div class="section-card-header">
                                    <i class="fas fa-user-tie"></i>
                                    <h5>Staff Members</h5>
                                    <span class="badge" id="selectedStaffCount">0</span>
                                </div>
                                <div class="section-card-body">
                                    <div class="search-wrapper">
                                        <i class="fas fa-search"></i>
                                        <input type="text" id="searchStaff" class="search-input" placeholder="Search staff...">
                                    </div>
                                    <div class="table-wrapper">
                                        <table class="compact-table">
                                            <thead>
                                                <tr>
                                                    <th width="40"><input type="checkbox" id="checkAllStaff"></th>
                                                    <th>Name</th>
                                                    <th>Position</th>
                                                    <th>Contact</th>
                                                </tr>
                                            </thead>
                                            <tbody id="staffTableBody">
                                                @foreach($staffMembers as $staff)
                                                <tr class="staff-row" data-id="{{ $staff->id }}">
                                                    <td><input type="checkbox" class="staff-checkbox" value="{{ $staff->id }}"></td>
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

                    <!-- Action Buttons -->
                    <div class="action-buttons-group" id="actionButtons">
                        <button type="button" class="btn-outline-primary" id="syncAssignmentsBtn">
                            <i class="fas fa-sync-alt"></i> Sync with Selected
                        </button>
                        <button type="button" class="btn-primary" id="bulkAssignBtn">
                            <i class="fas fa-plus-circle"></i> Add Selected (Keep Existing)
                        </button>
                    </div>
                    <p class="help-text" id="actionButtonsHelp">
                        <strong>Sync:</strong> Replace all assignments with currently selected<br>
                        <strong>Add:</strong> Add new assignments without removing existing ones
                    </p>

                    <!-- Number Selection Message -->
                    <div class="number-selection-message" id="numberSelectionMessage" style="display: none;">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <h5>Number-Only Selection Mode</h5>
                            <p>You have selected to enter the total number of beneficiaries only. 
                            Please assign staff members from the list above. The beneficiary count will be recorded as 
                            <strong id="expectedCountDisplay">0</strong> total beneficiaries.</p>
                        </div>
                    </div>

                    <!-- Hidden inputs -->
                    <input type="hidden" name="beneficiary_selection_type" id="hiddenSelectionType" value="list">
                    <input type="hidden" name="expected_beneficiary_count" id="hiddenExpectedCount" value="">

                    <!-- Assigned Beneficiaries List -->
                    <div class="assigned-list" id="assignedListSection">
                        <div class="assigned-list-header">
                            <h6><i class="fas fa-list-check"></i> Assigned Beneficiaries (<span id="assignedCount">0</span> / <span id="assignedLimit">0</span>)</h6>
                            <div class="assigned-list-actions">
                                <div class="search-mini">
                                    <i class="fas fa-search"></i>
                                    <input type="text" id="searchAssigned" placeholder="Search...">
                                </div>
                                <button type="button" class="btn-danger-small" id="clearAllAssignments">Clear All</button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="assignment-table">
                                <thead>
                                    <tr>
                                        <th width="40">#</th>
                                        <th>Beneficiary Details</th>
                                        <th>Assigned Staff</th>
                                        <th>Assistance Type</th>
                                        <th>Notes</th>
                                        <th width="80">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="assignedListBody">
                                    <tr><td colspan="6" class="empty-state-text">No beneficiaries assigned yet. Use the buttons above to add.5</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </form>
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

.btn-back {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #475569;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-back:hover {
    background: #e2e8f0;
    transform: translateX(-3px);
    color: #0f172a;
}

/* Form Card */
.form-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-step {
    animation: fadeIn 0.3s ease;
}

.form-card-header {
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    padding: 25px 30px;
    border-bottom: 1px solid #eef2f6;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.step-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
}

.step-number {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
}

.step-line {
    width: 40px;
    height: 2px;
    background: #e2e8f0;
    border-radius: 2px;
}

.step-line.step-complete {
    background: #0d6efd;
}

.step-title {
    flex: 1;
}

.step-title h3 {
    font-size: 1.3rem;
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.step-title p {
    color: #64748b;
    margin: 0;
    font-size: 0.8rem;
}

.btn-next-step {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-next-step:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.step-actions {
    display: flex;
    gap: 12px;
}

.btn-outline-step {
    background: transparent;
    border: 1px solid #e2e8f0;
    padding: 10px 20px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 500;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-outline-step:hover {
    background: #f8fafc;
    transform: translateX(-2px);
}

.btn-submit-step {
    background: linear-gradient(135deg, #198754, #157347);
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-submit-step:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(25, 135, 84, 0.3);
}

.form-card-body {
    padding: 30px;
}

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
    background: white;
}

.form-control:focus {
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

.error-message {
    font-size: 0.7rem;
    color: #dc3545;
    margin-top: 5px;
}

/* Selection Type */
.selection-type-group {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.selection-option {
    flex: 1;
    cursor: pointer;
}

.selection-option input {
    display: none;
}

.selection-option-content {
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    padding: 15px;
    display: flex;
    gap: 12px;
    align-items: center;
    transition: all 0.3s ease;
}

.selection-option-content i {
    font-size: 1.5rem;
    color: #94a3b8;
}

.selection-option-content strong {
    display: block;
    font-size: 0.9rem;
    color: #0f172a;
}

.selection-option-content small {
    font-size: 0.7rem;
    color: #64748b;
}

.selection-option input:checked + .selection-option-content {
    border-color: #0d6efd;
    background: rgba(13, 110, 253, 0.05);
}

.selection-option input:checked + .selection-option-content i {
    color: #0d6efd;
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
    gap: 8px;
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
    color: #0d6efd;
}

.image-preview-container {
    margin-top: 10px;
}

/* Provinces Grid */
.provinces-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
    max-height: 250px;
    overflow-y: auto;
    padding: 10px;
    background: #f8fafc;
    border-radius: 16px;
    border: 1px solid #eef2f6;
}

.province-checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: white;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.province-checkbox:hover {
    background: #eef2ff;
}

.province-checkbox input {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.province-checkbox span {
    font-size: 0.85rem;
    color: #0f172a;
}

/* Two Columns */
.two-columns {
    display: flex;
    gap: 25px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.column {
    flex: 1;
    min-width: 280px;
}

/* Section Card */
.section-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.section-card-header {
    background: #f8fafc;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.section-card-header i {
    color: #0d6efd;
    font-size: 1.1rem;
}

.section-card-header h5 {
    font-weight: 600;
    margin: 0;
    color: #0f172a;
    font-size: 0.95rem;
    flex: 1;
}

.section-card-header .badge {
    background: #0d6efd;
    color: white;
    padding: 2px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
}

.section-card-body {
    padding: 15px;
}

/* Search Wrapper */
.search-wrapper {
    position: relative;
    margin-bottom: 15px;
}

.search-wrapper i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.8rem;
}

.search-input {
    width: 100%;
    padding: 8px 12px 8px 35px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.8rem;
    background: white;
}

.search-input:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

/* Table Wrapper */
.table-wrapper {
    max-height: 350px;
    overflow-y: auto;
}

.compact-table {
    width: 100%;
    border-collapse: collapse;
}

.compact-table th {
    padding: 10px;
    font-size: 0.7rem;
    font-weight: 600;
    color: #64748b;
    background: #f8fafc;
    text-align: left;
    border-bottom: 1px solid #eef2f6;
}

.compact-table td {
    padding: 10px;
    font-size: 0.75rem;
    color: #334155;
    border-bottom: 1px solid #eef2f6;
}

.compact-table tr:hover {
    background: #f8fafc;
}

/* Limit Alert */
.limit-alert {
    background: #f8fafc;
    border-radius: 16px;
    padding: 15px 20px;
    margin-bottom: 25px;
    border: 1px solid #eef2f6;
}

.limit-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 10px;
}

.limit-info span {
    font-size: 0.8rem;
    color: #475569;
}

.limit-info strong {
    color: #0d6efd;
}

.progress-bar-custom {
    height: 6px;
    background: #e2e8f0;
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #0d6efd, #0099ff);
    border-radius: 3px;
    transition: width 0.3s ease;
}

/* Alert Info */
.alert-info {
    background: #eef2ff;
    border-radius: 16px;
    padding: 15px;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
}

.alert-info i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.alert-info span {
    font-size: 0.85rem;
    color: #475569;
}

/* Action Buttons */
.action-buttons-group {
    display: flex;
    gap: 12px;
    justify-content: center;
    margin: 20px 0 10px;
    flex-wrap: wrap;
}

.btn-primary {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.btn-outline-primary {
    background: transparent;
    border: 1px solid #0d6efd;
    padding: 10px 24px;
    border-radius: 50px;
    color: #0d6efd;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-outline-primary:hover {
    background: #0d6efd;
    color: white;
    transform: translateY(-2px);
}

.help-text {
    font-size: 0.7rem;
    color: #64748b;
    text-align: center;
    margin-bottom: 20px;
}

/* Number Selection Message */
.number-selection-message {
    background: #fef3c7;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    gap: 15px;
    align-items: center;
    margin: 20px 0;
}

.number-selection-message i {
    font-size: 2rem;
    color: #f59e0b;
}

.number-selection-message h5 {
    font-weight: 700;
    margin: 0 0 5px;
    color: #78350f;
}

.number-selection-message p {
    margin: 0;
    font-size: 0.85rem;
    color: #78350f;
}

/* Assigned List */
.assigned-list {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eef2f6;
}

.assigned-list-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
}

.assigned-list-header h6 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.assigned-list-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.search-mini {
    position: relative;
}

.search-mini i {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.7rem;
}

.search-mini input {
    padding: 6px 12px 6px 30px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.75rem;
    width: 180px;
    background: white;
}

.btn-danger-small {
    background: rgba(220, 53, 69, 0.1);
    border: none;
    padding: 6px 14px;
    border-radius: 50px;
    color: #dc3545;
    font-weight: 500;
    font-size: 0.7rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-danger-small:hover {
    background: #dc3545;
    color: white;
}

/* Assignment Table */
.assignment-table {
    width: 100%;
    border-collapse: collapse;
}

.assignment-table th {
    padding: 12px;
    font-size: 0.7rem;
    font-weight: 600;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #eef2f6;
    text-align: left;
}

.assignment-table td {
    padding: 12px;
    font-size: 0.75rem;
    color: #334155;
    border-bottom: 1px solid #eef2f6;
    vertical-align: middle;
}

.empty-state-text {
    text-align: center;
    padding: 40px;
    color: #94a3b8;
}

/* Table Success Row */
.table-success {
    background-color: #d1e7dd !important;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .form-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .step-indicator {
        justify-content: center;
    }
    
    .step-actions {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .form-card-body {
        padding: 20px;
    }
    
    .two-columns {
        flex-direction: column;
    }
    
    .provinces-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    }
    
    .assigned-list-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .limit-info {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .selection-type-group {
        flex-direction: column;
    }
    
    .action-buttons-group {
        flex-direction: column;
    }
    
    .action-buttons-group button {
        width: 100%;
        justify-content: center;
    }
    
    .step-actions {
        flex-direction: column;
    }
    
    .btn-outline-step, .btn-submit-step {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .assigned-list-actions {
        width: 100%;
        flex-direction: column;
    }
    
    .search-mini {
        width: 100%;
    }
    
    .search-mini input {
        width: 100%;
    }
    
    .btn-danger-small {
        width: 100%;
    }
}
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ========== GLOBAL VARIABLES ==========
let assignmentsMap = new Map();
let beneficiariesLimit = 100;
let selectionType = 'list'; // 'list' or 'number'
let expectedCount = 0;

// ========== BENEFICIARY SELECTION TYPE HANDLER ==========
document.querySelectorAll('input[name="beneficiary_selection_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        selectionType = this.value;
        
        if (selectionType === 'number') {
            document.getElementById('expectedCountField').style.display = 'block';
            document.getElementById('nextToStep2').innerHTML = 'Next: Assign Staff Only →';
            // Hide the beneficiaries limit field
            const limitField = document.getElementById('beneficiariesLimitGroup');
            if (limitField) limitField.style.display = 'none';
            
            // Get the current value from the expected count input - NO MODIFICATION
            const expectedInput = document.getElementById('expected_beneficiary_count');
            if (expectedInput && expectedInput.value) {
                // Store as number but don't modify the displayed value
                expectedCount = Number(expectedInput.value);
                console.log('Selection type changed to number, expectedCount =', expectedCount);
            }
        } else {
            document.getElementById('expectedCountField').style.display = 'none';
            document.getElementById('nextToStep2').innerHTML = 'Next: Add Beneficiaries →';
            // Show the beneficiaries limit field
            const limitField = document.getElementById('beneficiariesLimitGroup');
            if (limitField) limitField.style.display = 'block';
        }
    });
});

// CRITICAL FIX: Simple input handler - NO AUTO-CORRECTION
const expectedCountInput = document.getElementById('expected_beneficiary_count');
if (expectedCountInput) {
    // Remove any existing event listeners by replacing the element
    const newInput = expectedCountInput.cloneNode(true);
    expectedCountInput.parentNode.replaceChild(newInput, expectedCountInput);
    
    // Add new event listeners to the fresh input
    newInput.addEventListener('input', function() {
        // JUST READ THE VALUE - DON'T MODIFY IT
        let rawValue = this.value;
        
        if (rawValue === '' || rawValue === null) {
            expectedCount = 0;
        } else {
            // Convert to number for storage but keep display as is
            expectedCount = Number(rawValue);
            if (isNaN(expectedCount)) {
                expectedCount = 0;
            }
        }
        console.log('Expected count updated to:', expectedCount, 'Raw value:', rawValue);
        
        // Update display if in number mode on step 2
        const expectedCountDisplay = document.getElementById('expectedCountDisplay');
        if (expectedCountDisplay && selectionType === 'number') {
            expectedCountDisplay.innerText = expectedCount;
        }
    });
    
    // CRITICAL: Do NOT modify the value on blur - just read it
    newInput.addEventListener('blur', function() {
        // Only read the value, don't change it
        let rawValue = this.value;
        if (rawValue !== '' && rawValue !== null) {
            // Just update the stored count without changing the input value
            const numValue = Number(rawValue);
            if (!isNaN(numValue)) {
                expectedCount = numValue;
            }
        }
        console.log('Expected count on blur:', expectedCount, 'Raw value:', rawValue);
    });
    
    // Prevent any automatic formatters
    newInput.addEventListener('keydown', function(e) {
        // Allow normal typing - don't interfere
        return true;
    });
}

// Trigger on page load
if (document.querySelector('input[name="beneficiary_selection_type"]:checked')) {
    const checked = document.querySelector('input[name="beneficiary_selection_type"]:checked');
    selectionType = checked.value;
    if (selectionType === 'number') {
        document.getElementById('expectedCountField').style.display = 'block';
        document.getElementById('nextToStep2').innerHTML = 'Next: Assign Staff Only →';
        const limitField = document.getElementById('beneficiariesLimitGroup');
        if (limitField) limitField.style.display = 'none';
        // Set initial expected count - NO MODIFICATION
        const expectedInput = document.getElementById('expected_beneficiary_count');
        if (expectedInput && expectedInput.value) {
            expectedCount = Number(expectedInput.value);
            if (isNaN(expectedCount)) expectedCount = 0;
            console.log('Initial expectedCount =', expectedCount);
        }
    } else {
        document.getElementById('expectedCountField').style.display = 'none';
        const limitField = document.getElementById('beneficiariesLimitGroup');
        if (limitField) limitField.style.display = 'block';
    }
}

// ========== UPDATE CHECKBOX STATES BASED ON ASSIGNMENTS ==========
function updateCheckboxStates() {
    // Update beneficiary checkboxes
    document.querySelectorAll('.beneficiary-row').forEach(row => {
        const beneficiaryId = row.dataset.id;
        const isAssigned = assignmentsMap.has(beneficiaryId);
        const checkbox = row.querySelector('.beneficiary-checkbox');
        if (checkbox) checkbox.checked = isAssigned;
        if (isAssigned) row.classList.add('table-success');
        else row.classList.remove('table-success');
    });
    
    // Update staff checkboxes: checked if staff is assigned to ANY beneficiary
    const allAssignedStaffIds = new Set();
    for (const assignment of assignmentsMap.values()) {
        assignment.staff.forEach(staff => allAssignedStaffIds.add(Number(staff.id)));
    }
    document.querySelectorAll('.staff-row').forEach(row => {
        const staffId = Number(row.dataset.id);
        const isAssigned = allAssignedStaffIds.has(staffId);
        const checkbox = row.querySelector('.staff-checkbox');
        if (checkbox) checkbox.checked = isAssigned;
        if (isAssigned) row.classList.add('table-success');
        else row.classList.remove('table-success');
    });
    
    updateSelectedCounts();
    
    // For number mode, also update staff selection
    if (selectionType === 'number') {
        updateNumberModeStaffSelection();
    }
}

// ========== UPDATE UI BASED ON SELECTION TYPE ==========
function updateUIForSelectionType() {
    const isListMode = (selectionType === 'list');
    
    // Show/hide beneficiaries section
    const beneficiariesSection = document.getElementById('beneficiariesSection');
    if (beneficiariesSection) {
        beneficiariesSection.style.display = isListMode ? 'block' : 'none';
    }
    
    // Adjust staff section width
    const staffSection = document.getElementById('staffSection');
    if (staffSection) {
        if (isListMode) {
            staffSection.classList.remove('col-md-12');
            staffSection.classList.add('col-md-6');
            // Show limit alert for list mode
            const limitAlert = document.getElementById('limitAlert');
            if (limitAlert) limitAlert.style.display = 'block';
        } else {
            staffSection.classList.remove('col-md-6');
            staffSection.classList.add('col-md-12');
            // Hide limit alert for number mode
            const limitAlert = document.getElementById('limitAlert');
            if (limitAlert) limitAlert.style.display = 'none';
        }
    }
    
    // Show/hide action buttons
    const actionButtons = document.getElementById('actionButtons');
    const actionButtonsHelp = document.getElementById('actionButtonsHelp');
    if (actionButtons) actionButtons.style.display = isListMode ? 'flex' : 'none';
    if (actionButtonsHelp) actionButtonsHelp.style.display = isListMode ? 'block' : 'none';
    
    // Show/hide assigned list section
    const assignedListSection = document.getElementById('assignedListSection');
    if (assignedListSection) assignedListSection.style.display = isListMode ? 'block' : 'none';
    
    // Show/hide number selection message
    const numberSelectionMessage = document.getElementById('numberSelectionMessage');
    if (numberSelectionMessage) numberSelectionMessage.style.display = isListMode ? 'none' : 'flex';
    
    // Update step title
    const step2Title = document.getElementById('step2Title');
    const step2Subtitle = document.getElementById('step2Subtitle');
    const selectionTypeMessageText = document.getElementById('selectionTypeMessageText');
    if (step2Title) {
        if (isListMode) {
            step2Title.innerHTML = 'Beneficiaries & Staff Assignment';
            if (step2Subtitle) step2Subtitle.innerHTML = 'Select beneficiaries and assign staff members';
            if (selectionTypeMessageText) selectionTypeMessageText.innerHTML = 'You are in "Select from List" mode. Please select beneficiaries from the list below.';
        } else {
            step2Title.innerHTML = 'Staff Assignment Only';
            if (step2Subtitle) step2Subtitle.innerHTML = 'Enter the total number of beneficiaries and assign staff members';
            if (selectionTypeMessageText) selectionTypeMessageText.innerHTML = 'You are in "Number-Only" mode. Only staff assignment is required. The beneficiary count will be recorded as ' + expectedCount + '.';
        }
    }
    
    // Update expected count display in number mode message - USE EXACT VALUE
    const expectedCountDisplay = document.getElementById('expectedCountDisplay');
    if (expectedCountDisplay && selectionType === 'number') {
        expectedCountDisplay.innerText = expectedCount;
    }
    
    // Update selection type message visibility
    const selectionTypeMessage = document.getElementById('selectionTypeMessage');
    if (selectionTypeMessage) selectionTypeMessage.style.display = 'block';
}

// ========== HANDLE STAFF SELECTION FOR NUMBER MODE ==========
function updateNumberModeStaffSelection() {
    const selectedStaff = document.querySelectorAll('.staff-checkbox:checked');
    const selectedStaffCount = selectedStaff.length;
    
    // Create or update hidden input for selected staff IDs
    let staffIdsInput = document.getElementById('selected_staff_ids_hidden');
    if (!staffIdsInput) {
        staffIdsInput = document.createElement('input');
        staffIdsInput.type = 'hidden';
        staffIdsInput.name = 'selected_staff_ids';
        staffIdsInput.id = 'selected_staff_ids_hidden';
        const projectForm = document.getElementById('projectForm');
        if (projectForm) projectForm.appendChild(staffIdsInput);
    }
    
    const staffIds = Array.from(selectedStaff).map(cb => {
        const row = cb.closest('.staff-row');
        return row.dataset.id;
    });
    
    staffIdsInput.value = staffIds.join(',');
    
    // Update UI to show selected staff count
    const staffCountDisplay = document.getElementById('selectedStaffCount');
    if (staffCountDisplay) {
        staffCountDisplay.innerText = selectedStaffCount;
    }
    
    // Show feedback for number mode
    if (selectionType === 'number') {
        const numberMessageDiv = document.getElementById('numberSelectionMessage');
        if (numberMessageDiv) {
            // Remove existing feedback message if any
            const existingFeedback = document.getElementById('staffSelectionFeedback');
            if (existingFeedback) existingFeedback.remove();
            
            if (selectedStaffCount > 0) {
                const selectedStaffNames = Array.from(selectedStaff).map(cb => {
                    const row = cb.closest('.staff-row');
                    return row.querySelector('td:nth-child(2) strong').innerText;
                }).join(', ');
                
                const feedback = document.createElement('div');
                feedback.id = 'staffSelectionFeedback';
                feedback.className = 'alert alert-success mt-2';
                feedback.innerHTML = `<i class="fas fa-check-circle"></i> <strong>${selectedStaffCount}</strong> staff member(s) selected: ${selectedStaffNames}`;
                numberMessageDiv.parentNode.insertBefore(feedback, numberMessageDiv.nextSibling);
            } else {
                const feedback = document.createElement('div');
                feedback.id = 'staffSelectionFeedback';
                feedback.className = 'alert alert-warning mt-2';
                feedback.innerHTML = `<i class="fas fa-exclamation-triangle"></i> No staff members selected. Please select at least one staff member.`;
                numberMessageDiv.parentNode.insertBefore(feedback, numberMessageDiv.nextSibling);
            }
        }
    }
}

// ========== STEP NAVIGATION ==========
const nextToStep2Btn = document.getElementById('nextToStep2');
if (nextToStep2Btn) {
    nextToStep2Btn.addEventListener('click', function() {
        let missingFields = [];
        const requiredFields = ['title', 'category_id', 'donor_id', 'full_description', 'start_date'];
        requiredFields.forEach(field => {
            const input = document.querySelector(`[name="${field}"]`);
            if (input && !input.value) missingFields.push(field.replace('_', ' '));
        });
        
        const limitInput = document.getElementById('beneficiaries_limit');
        if (limitInput && (!limitInput.value || limitInput.value < 1) && selectionType === 'list') {
            missingFields.push('beneficiaries limit');
        }
        
        // Check selection type
        const selectionTypeRadio = document.querySelector('input[name="beneficiary_selection_type"]:checked');
        if (!selectionTypeRadio) {
            missingFields.push('beneficiary selection method');
        } else {
            selectionType = selectionTypeRadio.value;
            if (selectionType === 'number') {
                const expectedInput = document.getElementById('expected_beneficiary_count');
                if (!expectedInput.value || expectedInput.value < 1) {
                    missingFields.push('expected beneficiary count');
                } else {
                    // CRITICAL FIX: Just read the value, don't modify it
                    const rawValue = expectedInput.value;
                    expectedCount = Number(rawValue);
                    if (isNaN(expectedCount) || expectedCount < 1) {
                        expectedCount = 0;
                        missingFields.push('expected beneficiary count (invalid number)');
                    } else {
                        // DO NOT modify the input value - leave exactly as user typed
                        console.log('Step 1 to 2 - Expected count saved EXACTLY as:', expectedCount, 'Raw was:', rawValue);
                    }
                }
            }
        }
        
        const provincesChecked = document.querySelectorAll('input[name="provinces[]"]:checked').length;
        if (provincesChecked === 0) missingFields.push('provinces');
        
        if (missingFields.length > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Incomplete Information',
                text: `Missing: ${missingFields.join(', ')}. Please fill all required fields.`,
                confirmButtonText: 'OK'
            });
        } else {
            goToStep2();
        }
    });
}

function goToStep2() {
    const limitInput = document.getElementById('beneficiaries_limit');
    if (limitInput && limitInput.value && selectionType === 'list') {
        beneficiariesLimit = Number(limitInput.value);
        document.getElementById('limitValue').innerText = beneficiariesLimit;
        document.getElementById('assignedLimit').innerText = beneficiariesLimit;
        updateLimitDisplay();
    }
    
    // Set hidden fields
    const hiddenSelectionType = document.getElementById('hiddenSelectionType');
    const hiddenExpectedCount = document.getElementById('hiddenExpectedCount');
    if (hiddenSelectionType) hiddenSelectionType.value = selectionType;
    if (selectionType === 'number') {
        // CRITICAL FIX: Use the exact stored expectedCount value
        if (hiddenExpectedCount) hiddenExpectedCount.value = expectedCount;
        const expectedCountDisplay = document.getElementById('expectedCountDisplay');
        if (expectedCountDisplay) {
            expectedCountDisplay.innerText = expectedCount;
        }
        
        // Also update the display in the number selection message
        const numberMessageDisplay = document.getElementById('expectedCountDisplay');
        if (numberMessageDisplay) {
            numberMessageDisplay.innerText = expectedCount;
        }
        
        console.log('Step 2 loaded - Expected count is EXACTLY:', expectedCount);
        
        // Initialize staff selection for number mode
        updateNumberModeStaffSelection();
    }
    
    updateUIForSelectionType();
    
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    if (step1) step1.style.display = 'none';
    if (step2) step2.style.display = 'block';
    updateCheckboxStates();
}

const backToStep1Btn = document.getElementById('backToStep1');
if (backToStep1Btn) {
    backToStep1Btn.addEventListener('click', function() {
        // When going back to step 1, preserve the expected count value
        if (selectionType === 'number') {
            const expectedInput = document.getElementById('expected_beneficiary_count');
            if (expectedInput && expectedCount > 0) {
                // Keep the exact value - don't change it
                expectedInput.value = expectedCount;
                console.log('Back to step 1 - Restoring exact expected count:', expectedCount);
            }
        }
        
        const step2 = document.getElementById('step2');
        const step1 = document.getElementById('step1');
        if (step2) step2.style.display = 'none';
        if (step1) step1.style.display = 'block';
    });
}

// ========== UPDATE LIMIT DISPLAY ==========
function updateLimitDisplay() {
    const added = assignmentsMap.size;
    const remaining = beneficiariesLimit - added;
    const percentage = (added / beneficiariesLimit) * 100;
    
    const addedCount = document.getElementById('addedCount');
    const remainingCount = document.getElementById('remainingCount');
    const assignedCount = document.getElementById('assignedCount');
    const limitProgress = document.getElementById('limitProgress');
    
    if (addedCount) addedCount.innerText = added;
    if (remainingCount) remainingCount.innerText = remaining;
    if (assignedCount) assignedCount.innerText = added;
    if (limitProgress) limitProgress.style.width = percentage + '%';
    
    if (limitProgress) {
        if (percentage >= 90) {
            limitProgress.className = 'progress-fill bg-warning';
        } else if (percentage >= 100) {
            limitProgress.className = 'progress-fill bg-danger';
        } else {
            limitProgress.className = 'progress-fill bg-success';
        }
    }
    
    if (remaining <= 10 && remaining > 0 && selectionType === 'list') {
        Swal.fire({ icon: 'warning', title: 'Limit Warning', text: `Only ${remaining} slots remaining!`, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
    } else if (remaining === 0 && selectionType === 'list' && added > 0) {
        Swal.fire({ icon: 'error', title: 'Limit Reached', text: 'Beneficiary limit has been reached!', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
    }
}

// ========== SELECTION COUNTS ==========
function updateSelectedCounts() {
    const selectedBeneficiariesCount = document.getElementById('selectedBeneficiariesCount');
    const selectedStaffCount = document.getElementById('selectedStaffCount');
    if (selectedBeneficiariesCount) {
        selectedBeneficiariesCount.innerText = document.querySelectorAll('.beneficiary-checkbox:checked').length;
    }
    if (selectedStaffCount) {
        selectedStaffCount.innerText = document.querySelectorAll('.staff-checkbox:checked').length;
    }
}

// Checkbox events
const checkAllBeneficiaries = document.getElementById('checkAllBeneficiaries');
if (checkAllBeneficiaries) {
    checkAllBeneficiaries.addEventListener('change', function() {
        document.querySelectorAll('.beneficiary-checkbox').forEach(cb => cb.checked = this.checked);
        updateSelectedCounts();
    });
}

const checkAllStaff = document.getElementById('checkAllStaff');
if (checkAllStaff) {
    checkAllStaff.addEventListener('change', function() {
        document.querySelectorAll('.staff-checkbox').forEach(cb => cb.checked = this.checked);
        updateSelectedCounts();
        if (selectionType === 'number') {
            updateNumberModeStaffSelection();
        }
    });
}

document.querySelectorAll('.beneficiary-checkbox').forEach(cb => cb.addEventListener('change', updateSelectedCounts));
document.querySelectorAll('.staff-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        updateSelectedCounts();
        if (selectionType === 'number') {
            updateNumberModeStaffSelection();
        }
    });
});

// ========== SYNC FUNCTION (Replace all) ==========
const syncAssignmentsBtn = document.getElementById('syncAssignmentsBtn');
if (syncAssignmentsBtn) {
    syncAssignmentsBtn.addEventListener('click', function() {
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
                const staffList = Array.from(selectedStaff).map(cb => {
                    const row = cb.closest('.staff-row');
                    return { id: row.dataset.id, name: row.querySelector('td:nth-child(2) strong').innerText };
                });
                const newMap = new Map();
                selectedBeneficiaries.forEach(cb => {
                    const row = cb.closest('.beneficiary-row');
                    const beneficiaryId = row.dataset.id;
                    newMap.set(beneficiaryId, {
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
                assignmentsMap = newMap;
                updateAssignedListTable();
                updateLimitDisplay();
                updateCheckboxStates();
                Swal.fire('Synced', `Assignments replaced with ${selectedBeneficiaries.length} beneficiaries`, 'success');
            }
        });
    });
}

// ========== ADD FUNCTION WITH DUPLICATE CHECK AND NOTIFICATION ==========
const bulkAssignBtn = document.getElementById('bulkAssignBtn');
if (bulkAssignBtn) {
    bulkAssignBtn.addEventListener('click', function() {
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
        
        // Check for duplicate beneficiaries BEFORE proceeding
        let duplicateBeneficiaries = [];
        let newBeneficiariesList = [];
        
        selectedBeneficiaries.forEach(cb => {
            const row = cb.closest('.beneficiary-row');
            const id = row.dataset.id;
            const name = row.querySelector('td:nth-child(2) strong').innerText;
            const fatherName = row.querySelector('td:nth-child(2) small').innerText.replace('Father: ', '');
            
            if (assignmentsMap.has(id)) {
                duplicateBeneficiaries.push({name: name, father: fatherName});
            } else {
                newBeneficiariesList.push({id: id, name: name, father: fatherName, row: row});
            }
        });
        
        // Show warning for duplicates with SweetAlert
        if (duplicateBeneficiaries.length > 0) {
            let duplicateList = duplicateBeneficiaries.map(b => 
                `<strong>${escapeHtml(b.name)}</strong> (Father: ${escapeHtml(b.father)})`
            ).join('<br>');
            
            Swal.fire({
                icon: 'warning',
                title: 'Duplicate Beneficiaries Found!',
                html: `The following beneficiaries are already in the list and cannot be added again:<br><br>
                       ${duplicateList}<br><br>
                       Please unselect them and try again.`,
                confirmButtonText: 'OK',
                confirmButtonColor: '#d33'
            });
            return;
        }
        
        // Check limit
        if (assignmentsMap.size + newBeneficiariesList.length > beneficiariesLimit) {
            Swal.fire({
                icon: 'error',
                title: 'Limit Reached!',
                html: `Cannot add ${newBeneficiariesList.length} beneficiaries.<br>
                       Only <strong>${beneficiariesLimit - assignmentsMap.size}</strong> slots remaining.`,
                confirmButtonText: 'OK'
            });
            return;
        }
        
        Swal.fire({
            title: 'Add Beneficiaries',
            html: `<div class="text-start">
                <p>Adding <strong>${newBeneficiariesList.length}</strong> new beneficiary(ies).</p>
                <div class="mb-3"><label>Assistance Type (Optional)</label><input type="text" id="bulkAssistanceType" class="form-control"></div>
                <div class="mb-3"><label>Notes (Optional)</label><textarea id="bulkNotes" class="form-control" rows="2"></textarea></div>
            </div>`,
            showCancelButton: true,
            confirmButtonText: 'Add Beneficiaries',
            preConfirm: () => ({
                assistance_type: document.getElementById('bulkAssistanceType')?.value || '',
                notes: document.getElementById('bulkNotes')?.value || ''
            })
        }).then((result) => {
            if (result.isConfirmed) {
                const staffList = Array.from(selectedStaff).map(cb => {
                    const row = cb.closest('.staff-row');
                    return { id: row.dataset.id, name: row.querySelector('td:nth-child(2) strong').innerText };
                });
                
                newBeneficiariesList.forEach(ben => {
                    assignmentsMap.set(ben.id, {
                        id: null,
                        beneficiary_id: ben.id,
                        beneficiary_name: ben.name,
                        beneficiary_father: ben.father,
                        beneficiary_tazkira: ben.row.querySelector('td:nth-child(3)').innerText,
                        beneficiary_location: ben.row.querySelector('td:nth-child(4)').innerText,
                        staff: [...staffList],
                        assistance_type: result.value.assistance_type,
                        notes: result.value.notes
                    });
                });
                
                updateAssignedListTable();
                updateLimitDisplay();
                updateCheckboxStates();
                
                // Show success notification
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    html: `${newBeneficiariesList.length} beneficiary(ies) added successfully.<br>
                           Total assigned: ${assignmentsMap.size} / ${beneficiariesLimit}`,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    });
}

// ========== UPDATE ASSIGNED LIST TABLE ==========
function updateAssignedListTable() {
    const tbody = document.getElementById('assignedListBody');
    const assignments = Array.from(assignmentsMap.values());
    
    if (!tbody) return;
    
    if (assignments.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="empty-state-text">No beneficiaries assigned yet.点</td></tr>';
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
        row.insertCell(5).innerHTML = `<button type="button" class="btn btn-sm btn-outline-primary edit-assignment" data-id="${item.beneficiary_id}"><i class="fas fa-pencil-alt"></i></button> <button type="button" class="btn btn-sm btn-outline-danger remove-assignment" data-id="${item.beneficiary_id}"><i class="fas fa-trash"></i></button>`;
    });
    
    // Remove assignment
    document.querySelectorAll('.remove-assignment').forEach(btn => {
        btn.addEventListener('click', function() {
            const beneficiaryId = this.dataset.id;
            assignmentsMap.delete(beneficiaryId);
            updateAssignedListTable();
            updateLimitDisplay();
            updateCheckboxStates();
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
                    updateCheckboxStates();
                    Swal.fire('Updated', 'Assignment updated', 'success');
                }
            });
        });
    });
    updateHiddenInputs();
}

// ========== CLEAR ALL ==========
const clearAllAssignments = document.getElementById('clearAllAssignments');
if (clearAllAssignments) {
    clearAllAssignments.addEventListener('click', function() {
        if (assignmentsMap.size === 0) return;
        Swal.fire({
            title: 'Clear All?',
            text: `Remove all ${assignmentsMap.size} assignments?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, clear all'
        }).then((result) => {
            if (result.isConfirmed) {
                assignmentsMap.clear();
                updateAssignedListTable();
                updateLimitDisplay();
                updateCheckboxStates();
                Swal.fire('Cleared', 'All assignments removed', 'success');
            }
        });
    });
}

// ========== SEARCH ==========
const searchBeneficiaries = document.getElementById('searchBeneficiaries');
if (searchBeneficiaries) {
    searchBeneficiaries.addEventListener('input', function() {
        const search = this.value.toLowerCase();
        document.querySelectorAll('.beneficiary-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(search) ? '' : 'none';
        });
    });
}

const searchStaff = document.getElementById('searchStaff');
if (searchStaff) {
    searchStaff.addEventListener('input', function() {
        const search = this.value.toLowerCase();
        document.querySelectorAll('.staff-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(search) ? '' : 'none';
        });
    });
}

const searchAssigned = document.getElementById('searchAssigned');
if (searchAssigned) {
    searchAssigned.addEventListener('input', function() {
        const search = this.value.toLowerCase();
        document.querySelectorAll('#assignedListBody tr').forEach(row => {
            if (row.cells && row.cells[1]) {
                row.style.display = row.cells[1].textContent.toLowerCase().includes(search) ? '' : 'none';
            }
        });
    });
}

// ========== UPDATE HIDDEN INPUTS ==========
function updateHiddenInputs() {
    // Remove existing hidden inputs
    document.querySelectorAll('input[name^="beneficiary_assignments"]').forEach(el => el.remove());
    
    const assignments = Array.from(assignmentsMap.values());
    const projectForm = document.getElementById('projectForm');
    if (!projectForm) return;
    
    assignments.forEach((item, index) => {
        const prefix = `beneficiary_assignments[${index}]`;
        
        const beneficiaryInput = document.createElement('input');
        beneficiaryInput.type = 'hidden';
        beneficiaryInput.name = `${prefix}[beneficiary_id]`;
        beneficiaryInput.value = item.beneficiary_id;
        projectForm.appendChild(beneficiaryInput);
        
        const staffInput = document.createElement('input');
        staffInput.type = 'hidden';
        staffInput.name = `${prefix}[assigned_staff_ids]`;
        staffInput.value = item.staff.map(s => s.id).join(',');
        projectForm.appendChild(staffInput);
        
        const assistanceInput = document.createElement('input');
        assistanceInput.type = 'hidden';
        assistanceInput.name = `${prefix}[assistance_type]`;
        assistanceInput.value = item.assistance_type || '';
        projectForm.appendChild(assistanceInput);
        
        const notesInput = document.createElement('input');
        notesInput.type = 'hidden';
        notesInput.name = `${prefix}[notes]`;
        notesInput.value = item.notes || '';
        projectForm.appendChild(notesInput);
    });
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ========== FORM SUBMISSION ==========
const projectForm = document.getElementById('projectForm');
if (projectForm) {
    projectForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // For number mode, ensure staff IDs are included
        if (selectionType === 'number') {
            const selectedStaff = document.querySelectorAll('.staff-checkbox:checked');
            if (selectedStaff.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Staff Selected',
                    text: 'Please select at least one staff member for this project.',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // CRITICAL FIX: Get the exact value from the input field - NO MODIFICATION
            const expectedInput = document.getElementById('expected_beneficiary_count');
            if (expectedInput && expectedInput.value) {
                // Use Number() which handles large numbers correctly
                const rawValue = expectedInput.value;
                expectedCount = Number(rawValue);
                if (isNaN(expectedCount)) {
                    expectedCount = 0;
                }
                console.log('Final expected count before submit (from input):', expectedCount, 'Raw input was:', rawValue);
            } else {
                console.log('Using stored expected count:', expectedCount);
            }
            
            // Ensure hidden input exists and has values
            let staffIdsInput = document.getElementById('selected_staff_ids_hidden');
            if (!staffIdsInput) {
                staffIdsInput = document.createElement('input');
                staffIdsInput.type = 'hidden';
                staffIdsInput.name = 'selected_staff_ids';
                staffIdsInput.id = 'selected_staff_ids_hidden';
                projectForm.appendChild(staffIdsInput);
            }
            
            const staffIds = Array.from(selectedStaff).map(cb => {
                const row = cb.closest('.staff-row');
                return row.dataset.id;
            });
            staffIdsInput.value = staffIds.join(',');
        }
        
        document.querySelectorAll('.error-message').forEach(el => el.innerHTML = '');
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn ? submitBtn.innerHTML : 'Saving...';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        }
        
        // Add selection type to form data
        let formData = new FormData(this);
        formData.append('beneficiary_selection_type', selectionType);
        
        if (selectionType === 'list') {
            formData.append('beneficiaries_limit', beneficiariesLimit);
        } else {
            // CRITICAL FIX: Send the exact expected count as number
            formData.append('expected_beneficiary_count', expectedCount);
            // Remove beneficiaries_limit from form data for number selection
            formData.delete('beneficiaries_limit');
            
            // Add selected staff IDs
            const staffIdsInput = document.getElementById('selected_staff_ids_hidden');
            if (staffIdsInput && staffIdsInput.value) {
                formData.append('selected_staff_ids', staffIdsInput.value);
            }
        }
        
        try {
            const response = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                await Swal.fire({ icon: 'success', title: 'Success!', text: data.message, timer: 1500, showConfirmButton: false });
                window.location.href = "{{ route('projects.index') }}";
            } else {
                if (data.errors) {
                    for (const [field, messages] of Object.entries(data.errors)) {
                        const errorElement = document.querySelector(`.error-message[data-field="${field}"]`);
                        if (errorElement) errorElement.innerHTML = messages.join('<br>');
                    }
                    Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Please check the form for errors' });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'An error occurred' });
                }
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Network error. Please try again.' });
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }
    });
}

// Initialize limit display
const beneficiariesLimitInput = document.getElementById('beneficiaries_limit');
if (beneficiariesLimitInput) {
    beneficiariesLimitInput.addEventListener('change', function() {
        if (selectionType === 'list') {
            beneficiariesLimit = Number(this.value) || 100;
            updateLimitDisplay();
        }
    });
}

// Initial update for any existing assignments (for edit page compatibility)
document.addEventListener('DOMContentLoaded', function() {
    updateSelectedCounts();
});
</script>
@endsection