{{-- resources/views/admin/projects/edit.blade.php --}}

@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Edit Project</h1>
                <p class="page-subtitle">Update project information and assignments</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Projects</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" id="projectForm">
            @csrf
            @method('PUT')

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
                    <button type="button" class="btn-next-step" id="nextToStep2">
                        @if($project->beneficiary_selection_type == 'number')
                            Next: Assign Staff Only <i class="fas fa-arrow-right"></i>
                        @else
                            Next: Manage Beneficiaries <i class="fas fa-arrow-right"></i>
                        @endif
                    </button>
                </div>

                <div class="form-card-body">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="form-group">
                                <label class="form-label">Project Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $project->title) }}">
                                <div class="error-message" data-field="title"></div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Sector <span class="text-danger">*</span></label>
                                        <select name="category_id" class="form-control">
                                            <option value="">Select Sector</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ ($project->category_id == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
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
                                                <option value="{{ $donor->id }}" {{ ($project->donor_id == $donor->id) ? 'selected' : '' }}>{{ $donor->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="error-message" data-field="donor_id"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="3">{{ old('short_description', $project->short_description) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Full Description <span class="text-danger">*</span></label>
                                <textarea name="full_description" class="form-control" rows="5">{{ old('full_description', $project->full_description) }}</textarea>
                                <div class="error-message" data-field="full_description"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Project Details</label>
                                <textarea name="details_text" class="form-control" rows="6">{{ old('details_text', $project->details_text) }}</textarea>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $project->start_date ? $project->start_date->format('Y-m-d') : '') }}">
                                <div class="error-message" data-field="start_date"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $project->end_date ? $project->end_date->format('Y-m-d') : '') }}">
                                <div class="error-message" data-field="end_date"></div>
                            </div>

                            <div class="form-group" id="beneficiariesLimitGroup" style="{{ $project->beneficiary_selection_type == 'list' ? 'display: block;' : 'display: none;' }}">
                                <label class="form-label">Total Beneficiaries Limit <span class="text-danger">*</span></label>
                                <input type="number" name="beneficiaries_limit" id="beneficiaries_limit" class="form-control" min="1" value="{{ old('beneficiaries_limit', $project->beneficiaries_limit ?? 100) }}">
                                <small class="form-hint">Maximum number of beneficiaries for this project</small>
                                <div class="error-message" data-field="beneficiaries_limit"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Beneficiary Selection Method <span class="text-danger">*</span></label>
                                <div class="selection-type-group">
                                    <label class="selection-option">
                                        <input type="radio" name="beneficiary_selection_type" id="selection_type_list" value="list" class="form-check-input" {{ $project->beneficiary_selection_type == 'list' ? 'checked' : '' }}>
                                        <div class="selection-option-content">
                                            <i class="fas fa-list-ul"></i>
                                            <div>
                                                <strong>Select from List</strong>
                                                <small>Select beneficiaries individually from the list</small>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="selection-option">
                                        <input type="radio" name="beneficiary_selection_type" id="selection_type_number" value="number" class="form-check-input" {{ $project->beneficiary_selection_type == 'number' ? 'checked' : '' }}>
                                        <div class="selection-option-content">
                                            <i class="fas fa-hashtag"></i>
                                            <div>
                                                <strong>Enter Number Only</strong>
                                                <small>Only enter the total number of beneficiaries</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="error-message" data-field="beneficiary_selection_type"></div>
                            </div>

                            <div class="form-group" id="expectedCountGroup" style="{{ $project->beneficiary_selection_type == 'number' ? 'display: block;' : 'display: none;' }}">
                                <label class="form-label">Expected Beneficiary Count <span class="text-danger">*</span></label>
                                <input type="number" name="expected_beneficiary_count" id="expected_beneficiary_count" class="form-control" min="1" value="{{ old('expected_beneficiary_count', $project->expected_beneficiary_count) }}">
                                <small class="form-hint">Enter the total number of beneficiaries for this project</small>
                                <div class="error-message" data-field="expected_beneficiary_count"></div>
                            </div>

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
                                @if($project->image)
                                    <div class="current-image mt-2">
                                        <img src="{{ asset('storage/'.$project->image) }}" class="current-image-preview" alt="Current Image">
                                        <small class="text-muted d-block">Current image</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label class="form-label">Implementation Provinces <span class="text-danger">*</span></label>
                        <div class="error-message" data-field="provinces"></div>
                        <div class="provinces-grid">
                            @foreach($provinces as $province)
                                <label class="province-checkbox">
                                    <input type="checkbox" name="provinces[]" value="{{ $province->id }}" class="province-checkbox-input" {{ $project->provinces->contains($province->id) ? 'checked' : '' }}>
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
                        <button type="submit" class="btn-submit-step" id="submitBtn"><i class="fas fa-save"></i> Update Project</button>
                    </div>
                </div>

                <div class="form-card-body">
                    <div class="limit-alert" id="limitAlert">
                        <div class="limit-info">
                            <span><i class="fas fa-info-circle"></i> Beneficiary Limit: <strong id="limitValue">{{ $project->beneficiaries_limit ?? 0 }}</strong></span>
                            <span>Added: <strong id="addedCount">0</strong></span>
                            <span>Remaining: <strong id="remainingCount">0</strong></span>
                        </div>
                        <div class="progress-bar-custom">
                            <div id="limitProgress" class="progress-fill" style="width: 0%"></div>
                        </div>
                    </div>

                    <div class="alert-info" id="selectionTypeMessage" style="display: none;">
                        <i class="fas fa-info-circle"></i>
                        <span id="selectionTypeMessageText"></span>
                    </div>

                    <div class="two-columns">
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

                    <div class="number-selection-message" id="numberSelectionMessage" style="display: none;">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <h5>Number-Only Selection Mode</h5>
                            <p>You have selected to enter the total number of beneficiaries only. 
                            Please assign staff members from the list above. The beneficiary count will be recorded as 
                            <strong id="expectedCountDisplay">{{ $project->expected_beneficiary_count ?? 0 }}</strong> total beneficiaries.</p>
                        </div>
                    </div>

                    <input type="hidden" name="beneficiary_selection_type" id="hiddenSelectionType" value="{{ $project->beneficiary_selection_type }}">
                    <input type="hidden" name="expected_beneficiary_count" id="hiddenExpectedCount" value="{{ $project->expected_beneficiary_count }}">

                    <div class="assigned-list" id="assignedListSection">
                        <div class="assigned-list-header">
                            <h6><i class="fas fa-list-check"></i> Assigned Beneficiaries (<span id="assignedCount">0</span> / <span id="assignedLimit">{{ $project->beneficiaries_limit ?? 0 }}</span>)</h6>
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
                                    <tr><td colspan="6" class="empty-state-text">Loading existing assignments...点</td></tr>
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

.current-image-preview {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
}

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

.table-success {
    background-color: #d1e7dd !important;
}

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

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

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
let beneficiariesLimit = {{ $project->beneficiaries_limit ?? 100 }};
let selectionType = '{{ $project->beneficiary_selection_type ?? 'list' }}';
let expectedCount = {{ $project->expected_beneficiary_count ?? 0 }};
let existingStaffIds = new Set();

// ========== LOAD EXISTING ASSIGNMENTS ==========
@if($project->beneficiary_selection_type == 'list' && $project->beneficiaryAssignments)
    @foreach($project->beneficiaryAssignments as $assignment)
        @if($assignment->beneficiary_id)
            @php
                $beneficiaryId = $assignment->beneficiary_id;
            @endphp
            if (!assignmentsMap.has('{{ $beneficiaryId }}')) {
                assignmentsMap.set('{{ $beneficiaryId }}', {
                    id: {{ $assignment->id ?? 'null' }},
                    beneficiary_id: {{ $assignment->beneficiary_id }},
                    beneficiary_name: "{{ addslashes($assignment->beneficiary->full_name ?? '') }}",
                    beneficiary_father: "{{ addslashes($assignment->beneficiary->father_name ?? '') }}",
                    beneficiary_tazkira: "{{ addslashes($assignment->beneficiary->tazkira_number ?? '') }}",
                    beneficiary_location: "{{ addslashes($assignment->beneficiary->province->name ?? '') }}",
                    staff: [],
                    assistance_type: "{{ addslashes($assignment->assistance_type ?? '') }}",
                    notes: "{{ addslashes($assignment->notes ?? '') }}"
                });
            }
            @if($assignment->assignedStaff)
            assignmentsMap.get('{{ $beneficiaryId }}').staff.push({
                id: {{ $assignment->assigned_staff_id }},
                name: "{{ addslashes($assignment->assignedStaff->first_name . ' ' . $assignment->assignedStaff->last_name) }}"
            });
            @endif
        @endif
    @endforeach
@endif

// ========== LOAD EXISTING STAFF FOR NUMBER MODE ==========
@if($project->beneficiary_selection_type == 'number' && $project->beneficiaryAssignments)
    @foreach($project->beneficiaryAssignments as $assignment)
        @if($assignment->assigned_staff_id)
            existingStaffIds.add({{ $assignment->assigned_staff_id }});
        @endif
    @endforeach
@endif

// ========== FIXED: BENEFICIARY SELECTION TYPE HANDLER ==========
document.querySelectorAll('input[name="beneficiary_selection_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        let newSelectionType = this.value;
        
        if (newSelectionType !== selectionType) {
            if (assignmentsMap.size > 0 || existingStaffIds.size > 0) {
                Swal.fire({
                    title: 'Warning!',
                    text: 'Changing selection type will clear all assignments. Continue?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, clear assignments',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        selectionType = newSelectionType;
                        assignmentsMap.clear();
                        existingStaffIds.clear();
                        updateSelectionTypeUI();
                        updateCheckboxStates();
                        updateAssignedListTable();
                    } else {
                        document.querySelector(`input[name="beneficiary_selection_type"][value="${selectionType}"]`).checked = true;
                    }
                });
            } else {
                selectionType = newSelectionType;
                updateSelectionTypeUI();
            }
        }
    });
});

function updateSelectionTypeUI() {
    const limitField = document.getElementById('beneficiariesLimitGroup');
    const expectedField = document.getElementById('expectedCountGroup');
    const nextButton = document.getElementById('nextToStep2');
    
    if (selectionType === 'number') {
        if (expectedField) expectedField.style.display = 'block';
        if (limitField) limitField.style.display = 'none';
        if (nextButton) nextButton.innerHTML = 'Next: Assign Staff Only <i class="fas fa-arrow-right"></i>';
    } else {
        if (expectedField) expectedField.style.display = 'none';
        if (limitField) limitField.style.display = 'block';
        if (nextButton) nextButton.innerHTML = 'Next: Manage Beneficiaries <i class="fas fa-arrow-right"></i>';
    }
    
    updateUIForSelectionType();
}

// ========== FIXED: EXPECTED COUNT INPUT HANDLER - NO AUTO-CORRECTION ==========
const expectedCountInput = document.getElementById('expected_beneficiary_count');
if (expectedCountInput) {
    // Store original value
    let originalValue = expectedCountInput.value;
    
    expectedCountInput.addEventListener('input', function() {
        // Just read the raw value, don't modify it
        let rawValue = this.value;
        if (rawValue === '' || rawValue === null) {
            expectedCount = 0;
        } else {
            // Use Number() for better large number handling
            let numValue = Number(rawValue);
            if (!isNaN(numValue)) {
                expectedCount = numValue;
            }
        }
        console.log('Expected count updated to:', expectedCount, 'Raw:', rawValue);
        
        // Update display
        const expectedCountDisplay = document.getElementById('expectedCountDisplay');
        if (expectedCountDisplay && selectionType === 'number') {
            expectedCountDisplay.innerText = expectedCount;
        }
    });
    
    // CRITICAL: Do NOT modify the value on blur
    expectedCountInput.addEventListener('blur', function() {
        // Just read the value, don't change the input display
        let rawValue = this.value;
        if (rawValue !== '' && rawValue !== null) {
            let numValue = Number(rawValue);
            if (!isNaN(numValue)) {
                expectedCount = numValue;
            }
        }
        console.log('Expected count on blur:', expectedCount, 'Raw value preserved:', this.value);
    });
}

// ========== UPDATE CHECKBOX STATES ==========
function updateCheckboxStates() {
    if (selectionType === 'list') {
        document.querySelectorAll('.beneficiary-row').forEach(row => {
            const beneficiaryId = row.dataset.id;
            const isAssigned = assignmentsMap.has(beneficiaryId);
            const checkbox = row.querySelector('.beneficiary-checkbox');
            if (checkbox) checkbox.checked = isAssigned;
            if (isAssigned) row.classList.add('table-success');
            else row.classList.remove('table-success');
        });
    }
    
    document.querySelectorAll('.staff-row').forEach(row => {
        const staffId = row.dataset.id;
        let isAssigned = false;
        
        if (selectionType === 'list') {
            const allAssignedStaffIds = new Set();
            for (const assignment of assignmentsMap.values()) {
                assignment.staff.forEach(staff => allAssignedStaffIds.add(staff.id));
            }
            isAssigned = allAssignedStaffIds.has(Number(staffId));
        } else {
            isAssigned = existingStaffIds.has(Number(staffId));
        }
        
        const checkbox = row.querySelector('.staff-checkbox');
        if (checkbox) checkbox.checked = isAssigned;
        if (isAssigned) row.classList.add('table-success');
        else row.classList.remove('table-success');
    });
    
    updateSelectedCounts();
}

// ========== UPDATE UI ==========
function updateUIForSelectionType() {
    const isListMode = (selectionType === 'list');
    
    const beneficiariesSection = document.getElementById('beneficiariesSection');
    if (beneficiariesSection) beneficiariesSection.style.display = isListMode ? 'block' : 'none';
    
    const staffSection = document.getElementById('staffSection');
    if (staffSection) {
        if (isListMode) {
            staffSection.classList.remove('col-md-12');
            staffSection.classList.add('col-md-6');
            const limitAlert = document.getElementById('limitAlert');
            if (limitAlert) limitAlert.style.display = 'block';
        } else {
            staffSection.classList.remove('col-md-6');
            staffSection.classList.add('col-md-12');
            const limitAlert = document.getElementById('limitAlert');
            if (limitAlert) limitAlert.style.display = 'none';
        }
    }
    
    const actionButtons = document.getElementById('actionButtons');
    const actionButtonsHelp = document.getElementById('actionButtonsHelp');
    if (actionButtons) actionButtons.style.display = isListMode ? 'block' : 'none';
    if (actionButtonsHelp) actionButtonsHelp.style.display = isListMode ? 'block' : 'none';
    
    const assignedListSection = document.getElementById('assignedListSection');
    if (assignedListSection) assignedListSection.style.display = isListMode ? 'block' : 'none';
    
    const numberSelectionMessage = document.getElementById('numberSelectionMessage');
    if (numberSelectionMessage) numberSelectionMessage.style.display = isListMode ? 'none' : 'block';
    
    const step2Title = document.getElementById('step2Title');
    const selectionTypeMessageText = document.getElementById('selectionTypeMessageText');
    if (step2Title) {
        if (isListMode) {
            step2Title.innerHTML = 'Step 2: Beneficiaries & Staff Assignment';
            if (selectionTypeMessageText) selectionTypeMessageText.innerHTML = 'You are in "Select from List" mode. Please select beneficiaries from the list below.';
        } else {
            step2Title.innerHTML = 'Step 2: Staff Assignment Only';
            if (selectionTypeMessageText) selectionTypeMessageText.innerHTML = 'You are in "Number-Only" mode. Only staff assignment is required. The beneficiary count will be recorded as ' + expectedCount + '.';
        }
    }
    
    const selectionTypeMessage = document.getElementById('selectionTypeMessage');
    if (selectionTypeMessage) selectionTypeMessage.style.display = 'block';
}

// ========== HANDLE STAFF SELECTION FOR NUMBER MODE ==========
function updateNumberModeStaffSelection() {
    const selectedStaff = document.querySelectorAll('.staff-checkbox:checked');
    existingStaffIds.clear();
    selectedStaff.forEach(cb => {
        const staffId = Number(cb.closest('.staff-row').dataset.id);
        existingStaffIds.add(staffId);
    });
    
    let staffIdsInput = document.getElementById('selected_staff_ids_hidden');
    if (!staffIdsInput) {
        staffIdsInput = document.createElement('input');
        staffIdsInput.type = 'hidden';
        staffIdsInput.name = 'selected_staff_ids';
        staffIdsInput.id = 'selected_staff_ids_hidden';
        document.getElementById('projectForm').appendChild(staffIdsInput);
    }
    staffIdsInput.value = Array.from(existingStaffIds).join(',');
    
    const staffCountDisplay = document.getElementById('selectedStaffCount');
    if (staffCountDisplay) staffCountDisplay.innerText = selectedStaff.length;
    
    if (selectionType === 'number') {
        const numberMessageDiv = document.getElementById('numberSelectionMessage');
        if (numberMessageDiv) {
            const existingFeedback = document.getElementById('staffSelectionFeedback');
            if (existingFeedback) existingFeedback.remove();
            const feedback = document.createElement('div');
            feedback.id = 'staffSelectionFeedback';
            feedback.className = selectedStaff.length > 0 ? 'alert alert-success mt-2' : 'alert alert-warning mt-2';
            if (selectedStaff.length > 0) {
                const selectedStaffNames = Array.from(selectedStaff).map(cb => {
                    const row = cb.closest('.staff-row');
                    return row.querySelector('td:nth-child(2) strong').innerText;
                }).join(', ');
                feedback.innerHTML = `<i class="fas fa-check-circle"></i> <strong>${selectedStaff.length}</strong> staff member(s) selected: ${selectedStaffNames}`;
            } else {
                feedback.innerHTML = `<i class="fas fa-exclamation-triangle"></i> No staff members selected. Please select at least one staff member.`;
            }
            numberMessageDiv.parentNode.insertBefore(feedback, numberMessageDiv.nextSibling);
        }
    }
}

// ========== REST OF YOUR EXISTING FUNCTIONS ==========
function updateSelectedCounts() {
    const beneficiaryCheckboxes = document.querySelectorAll('.beneficiary-checkbox:checked');
    const staffCheckboxes = document.querySelectorAll('.staff-checkbox:checked');
    const beneficiaryCountSpan = document.getElementById('selectedBeneficiariesCount');
    const staffCountSpan = document.getElementById('selectedStaffCount');
    if (beneficiaryCountSpan) beneficiaryCountSpan.innerText = beneficiaryCheckboxes.length;
    if (staffCountSpan) staffCountSpan.innerText = staffCheckboxes.length;
}

function updateLimitDisplay() {
    const added = assignmentsMap.size;
    const remaining = beneficiariesLimit - added;
    const percentage = (added / beneficiariesLimit) * 100;
    const addedCountSpan = document.getElementById('addedCount');
    const remainingCountSpan = document.getElementById('remainingCount');
    const assignedCountSpan = document.getElementById('assignedCount');
    const limitProgressDiv = document.getElementById('limitProgress');
    
    if (addedCountSpan) addedCountSpan.innerText = added;
    if (remainingCountSpan) remainingCountSpan.innerText = remaining;
    if (assignedCountSpan) assignedCountSpan.innerText = added;
    if (limitProgressDiv) limitProgressDiv.style.width = percentage + '%';
    
    if (limitProgressDiv) {
        if (percentage >= 90) {
            limitProgressDiv.classList.add('bg-warning');
        } else if (percentage >= 100) {
            limitProgressDiv.classList.add('bg-danger');
        } else {
            limitProgressDiv.classList.add('bg-success');
        }
    }
}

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
    
    document.querySelectorAll('.edit-assignment').forEach(btn => {
        btn.addEventListener('click', function() {
            const item = assignmentsMap.get(this.dataset.id);
            const staffOptions = Array.from(document.querySelectorAll('.staff-row')).map(r => ({ id: r.dataset.id, name: r.querySelector('td:nth-child(2) strong').innerText }));
            const currentStaffIds = item.staff.map(s => s.id);
            
            Swal.fire({
                title: `Edit: ${item.beneficiary_name}`,
                html: `<div class="text-start">
                    <div class="mb-3"><label>Assigned Staff</label><select id="editStaffSelect" multiple style="height: 150px; width:100%;">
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

function updateHiddenInputs() {
    document.querySelectorAll('input[name^="beneficiary_assignments"]').forEach(el => el.remove());
    const assignments = Array.from(assignmentsMap.values());
    const projectForm = document.getElementById('projectForm');
    if (!projectForm) return;
    
    assignments.forEach((item, index) => {
        const prefix = `beneficiary_assignments[${index}]`;
        
        if (item.id) {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `${prefix}[id]`;
            idInput.value = item.id;
            projectForm.appendChild(idInput);
        }
        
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

// ========== FIXED: STEP NAVIGATION ==========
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
                    // FIXED: Use Number() with radix 10 for exact value
                    expectedCount = Number(expectedInput.value);
                    if (isNaN(expectedCount)) {
                        expectedCount = 0;
                        missingFields.push('expected beneficiary count (invalid number)');
                    }
                    console.log('Step 1 to 2 - Expected count saved EXACTLY as:', expectedCount);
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
    }
    const limitValueSpan = document.getElementById('limitValue');
    const assignedLimitSpan = document.getElementById('assignedLimit');
    if (limitValueSpan) limitValueSpan.innerText = beneficiariesLimit;
    if (assignedLimitSpan) assignedLimitSpan.innerText = beneficiariesLimit;
    updateLimitDisplay();
    
    const hiddenSelectionType = document.getElementById('hiddenSelectionType');
    if (hiddenSelectionType) hiddenSelectionType.value = selectionType;
    if (selectionType === 'number') {
        const hiddenExpectedCount = document.getElementById('hiddenExpectedCount');
        if (hiddenExpectedCount) hiddenExpectedCount.value = expectedCount;
        const expectedCountDisplay = document.getElementById('expectedCountDisplay');
        if (expectedCountDisplay) expectedCountDisplay.innerText = expectedCount;
        updateNumberModeStaffSelection();
    }
    
    updateUIForSelectionType();
    updateCheckboxStates();
    updateAssignedListTable();
    
    const step1Div = document.getElementById('step1');
    const step2Div = document.getElementById('step2');
    if (step1Div) step1Div.style.display = 'none';
    if (step2Div) step2Div.style.display = 'block';
}

const backToStep1Btn = document.getElementById('backToStep1');
if (backToStep1Btn) {
    backToStep1Btn.addEventListener('click', function() {
        const step2Div = document.getElementById('step2');
        const step1Div = document.getElementById('step1');
        if (step2Div) step2Div.style.display = 'none';
        if (step1Div) step1Div.style.display = 'block';
    });
}

// ========== SYNC FUNCTION ==========
const syncBtn = document.getElementById('syncAssignmentsBtn');
if (syncBtn) {
    syncBtn.addEventListener('click', function() {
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

// ========== ADD FUNCTION ==========
const bulkBtn = document.getElementById('bulkAssignBtn');
if (bulkBtn) {
    bulkBtn.addEventListener('click', function() {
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
        
        if (duplicateBeneficiaries.length > 0) {
            let duplicateList = duplicateBeneficiaries.map(b => `<strong>${escapeHtml(b.name)}</strong> (Father: ${escapeHtml(b.father)})`).join('<br>');
            Swal.fire({
                icon: 'warning',
                title: 'Duplicate Beneficiaries Found!',
                html: `The following beneficiaries are already in the list:<br><br>${duplicateList}<br><br>Please unselect them and try again.`,
                confirmButtonText: 'OK',
                confirmButtonColor: '#d33'
            });
            return;
        }
        
        if (assignmentsMap.size + newBeneficiariesList.length > beneficiariesLimit) {
            Swal.fire({
                icon: 'error',
                title: 'Limit Reached!',
                html: `Cannot add ${newBeneficiariesList.length} beneficiaries.<br>Only <strong>${beneficiariesLimit - assignmentsMap.size}</strong> slots remaining.`,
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
                Swal.fire('Success', `${newBeneficiariesList.length} beneficiary(ies) added successfully`, 'success');
            }
        });
    });
}

// ========== CLEAR ALL ==========
const clearBtn = document.getElementById('clearAllAssignments');
if (clearBtn) {
    clearBtn.addEventListener('click', function() {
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

// ========== SEARCH FUNCTIONS ==========
const searchBeneficiariesInput = document.getElementById('searchBeneficiaries');
if (searchBeneficiariesInput) {
    searchBeneficiariesInput.addEventListener('input', function() {
        const search = this.value.toLowerCase();
        document.querySelectorAll('.beneficiary-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(search) ? '' : 'none';
        });
    });
}

const searchStaffInput = document.getElementById('searchStaff');
if (searchStaffInput) {
    searchStaffInput.addEventListener('input', function() {
        const search = this.value.toLowerCase();
        document.querySelectorAll('.staff-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(search) ? '' : 'none';
        });
    });
}

const searchAssignedInput = document.getElementById('searchAssigned');
if (searchAssignedInput) {
    searchAssignedInput.addEventListener('input', function() {
        const search = this.value.toLowerCase();
        document.querySelectorAll('#assignedListBody tr').forEach(row => {
            if (row.cells && row.cells[1]) {
                row.style.display = row.cells[1].textContent.toLowerCase().includes(search) ? '' : 'none';
            }
        });
    });
}

// ========== CHECKBOX EVENTS ==========
const checkAllBeneficiariesCheckbox = document.getElementById('checkAllBeneficiaries');
if (checkAllBeneficiariesCheckbox) {
    checkAllBeneficiariesCheckbox.addEventListener('change', function() {
        document.querySelectorAll('.beneficiary-checkbox').forEach(cb => cb.checked = this.checked);
        updateSelectedCounts();
    });
}

const checkAllStaffCheckbox = document.getElementById('checkAllStaff');
if (checkAllStaffCheckbox) {
    checkAllStaffCheckbox.addEventListener('change', function() {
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

// ========== FIXED: FORM SUBMISSION ==========
const projectForm = document.getElementById('projectForm');
if (projectForm) {
    projectForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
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
            
            // FIXED: Get the exact value from the input field
            const expectedInput = document.getElementById('expected_beneficiary_count');
            if (expectedInput && expectedInput.value) {
                const rawValue = expectedInput.value;
                expectedCount = Number(rawValue);
                if (isNaN(expectedCount)) {
                    expectedCount = 0;
                }
                console.log('Final expected count before submit (from input):', expectedCount, 'Raw:', rawValue);
            }
            
            let staffIdsInput = document.getElementById('selected_staff_ids_hidden');
            if (!staffIdsInput) {
                staffIdsInput = document.createElement('input');
                staffIdsInput.type = 'hidden';
                staffIdsInput.name = 'selected_staff_ids';
                staffIdsInput.id = 'selected_staff_ids_hidden';
                this.appendChild(staffIdsInput);
            }
            
            const staffIds = Array.from(selectedStaff).map(cb => cb.closest('.staff-row').dataset.id);
            staffIdsInput.value = staffIds.join(',');
        }
        
        document.querySelectorAll('.error-message').forEach(el => el.innerHTML = '');
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn ? submitBtn.innerHTML : 'Updating...';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
        }
        
        let formData = new FormData(this);
        formData.append('beneficiary_selection_type', selectionType);
        
        if (selectionType === 'list') {
            formData.append('beneficiaries_limit', beneficiariesLimit);
        } else {
            // FIXED: Send the exact expected count
            formData.append('expected_beneficiary_count', expectedCount);
            formData.delete('beneficiaries_limit');
            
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

// ========== INITIALIZATION ==========
document.addEventListener('DOMContentLoaded', function() {
    updateSelectedCounts();
    updateCheckboxStates();
    updateAssignedListTable();
    updateLimitDisplay();
    updateSelectionTypeUI();
    
    if (selectionType === 'number') {
        updateNumberModeStaffSelection();
    }
});
</script>
@endsection