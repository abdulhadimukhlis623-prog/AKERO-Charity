@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-edit me-2"></i> Edit Job: {{ $job->title }}
                </h1>
                <p class="page-subtitle">Update job details and manage application settings</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.jobs.show', $job) }}" class="btn-secondary-custom">
                    <i class="fas fa-eye"></i>
                    <span>View Job</span>
                </a>
                <a href="{{ route('admin.jobs.index') }}" class="btn-secondary-custom">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Jobs</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Status Warnings -->
    @if($job->status == 'closed')
        <div class="alert alert-warning-custom mb-4" role="alert">
            <i class="fas fa-lock me-2"></i>
            <strong>This job is currently CLOSED.</strong> To reopen it, change the status to "Published" and ensure the deadline is in the future.
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif
    
    @if($job->application_deadline && $job->application_deadline->isPast())
        <div class="alert alert-danger-custom mb-4" role="alert">
            <i class="fas fa-calendar-times me-2"></i>
            <strong>Deadline has passed!</strong> Please extend the deadline before reopening this job.
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    <!-- Success/Error Alerts -->
    @if(session('success'))
        <div class="alert alert-success-custom mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger-custom mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    <!-- Statistics Summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-mini-card">
                <i class="fas fa-eye"></i>
                <div>
                    <span class="stat-label">Total Views</span>
                    <strong class="stat-value">{{ $job->views_count ?? 0 }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-mini-card">
                <i class="fas fa-users"></i>
                <div>
                    <span class="stat-label">Applications</span>
                    <strong class="stat-value">{{ $job->applications_count ?? 0 }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-mini-card">
                <i class="fas fa-calendar-plus"></i>
                <div>
                    <span class="stat-label">Created</span>
                    <strong class="stat-value">{{ $job->created_at ? $job->created_at->format('M d, Y') : 'N/A' }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-mini-card">
                <i class="fas fa-calendar-edit"></i>
                <div>
                    <span class="stat-label">Updated</span>
                    <strong class="stat-value">{{ $job->updated_at ? $job->updated_at->format('M d, Y') : 'N/A' }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="header-title">
                <h3>Edit Job Information</h3>
                <p>Update the details of this job position</p>
            </div>
            <div class="header-right">
                <span class="required-badge"><i class="fas fa-asterisk"></i> Required fields</span>
            </div>
        </div>
        
        <div class="form-card-body">
            <form action="{{ route('admin.jobs.update', $job) }}" method="POST" id="jobForm">
                @csrf
                @method('PUT')
                
                <div class="row g-5">
                    <!-- LEFT COLUMN - Main Content -->
                    <div class="col-lg-8">
                        <!-- Job Title -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-heading"></i> Job Title <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper">
                                <input type="text" name="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title', $job->title) }}" 
                                       placeholder="e.g., Senior Software Engineer, Marketing Manager"
                                       id="titleInput"
                                       required>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i> Clear, specific title that candidates will search for
                            </div>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Character Counter for Title -->
                        <div class="char-counter" id="titleCounterWrapper">
                            <span id="titleCounter">{{ strlen(old('title', $job->title)) }}</span>/255 characters
                        </div>

                        <!-- Description -->
                        <div class="form-group mt-4">
                            <label class="form-label">
                                <i class="fas fa-align-left"></i> Job Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="8" 
                                      id="descriptionInput"
                                      placeholder="Provide a detailed description of the role, duties, expectations, and work environment..." 
                                      required>{{ old('description', $job->description) }}</textarea>
                            <div class="form-hint">
                                <i class="fas fa-chat-text"></i> Detailed description helps candidates understand the role. Minimum 50 characters.
                            </div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description Character Counter -->
                        <div class="char-counter" id="descCounterWrapper">
                            <span id="descCounter">{{ strlen(old('description', $job->description)) }}</span>/5000 characters
                        </div>

                        <!-- Responsibilities -->
                        <div class="form-group mt-4">
                            <label class="form-label">
                                <i class="fas fa-tasks"></i> Key Responsibilities
                            </label>
                            <textarea name="responsibilities" 
                                      class="form-control @error('responsibilities') is-invalid @enderror" 
                                      rows="5" 
                                      placeholder="• Lead development of new features&#10;• Collaborate with cross-functional teams&#10;• Mentor junior developers">{{ old('responsibilities', $job->responsibilities) }}</textarea>
                            <div class="form-hint">
                                <i class="fas fa-lightbulb"></i> Use bullet points for better readability
                            </div>
                            @error('responsibilities')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Requirements -->
                        <div class="form-group mt-4">
                            <label class="form-label">
                                <i class="fas fa-check-circle"></i> Requirements & Qualifications
                            </label>
                            <textarea name="requirements" 
                                      class="form-control @error('requirements') is-invalid @enderror" 
                                      rows="5" 
                                      placeholder="• Bachelor's degree in Computer Science&#10;• 5+ years of experience in software development&#10;• Strong knowledge of PHP and Laravel">{{ old('requirements', $job->requirements) }}</textarea>
                            <div class="form-hint">
                                <i class="fas fa-graduation-cap"></i> Specify education, experience, and technical skills required
                            </div>
                            @error('requirements')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Benefits -->
                        <div class="form-group mt-4">
                            <label class="form-label">
                                <i class="fas fa-gift"></i> Benefits & Perks
                            </label>
                            <textarea name="benefits" 
                                      class="form-control @error('benefits') is-invalid @enderror" 
                                      rows="4" 
                                      placeholder="• Competitive salary&#10;• Health insurance&#10;• Remote work options&#10;• Professional development budget">{{ old('benefits', $job->benefits) }}</textarea>
                            <div class="form-hint">
                                <i class="fas fa-heart"></i> Highlight what makes this position attractive
                            </div>
                            @error('benefits')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- RIGHT COLUMN - Sidebar Settings -->
                    <div class="col-lg-4">
                        <!-- Job Status Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-sliders-h"></i>
                                <span>Job Settings</span>
                            </div>
                            <div class="info-card-body">
                                <div class="form-group">
                                    <label class="form-label">Job Status <span class="text-danger">*</span></label>
                                    <select name="status" id="statusSelect" class="form-control" required>
                                        <option value="draft" {{ old('status', $job->status) == 'draft' ? 'selected' : '' }}>📝 Draft (Not visible)</option>
                                        <option value="published" {{ old('status', $job->status) == 'published' ? 'selected' : '' }}>✅ Published (Visible)</option>
                                        <option value="closed" {{ old('status', $job->status) == 'closed' ? 'selected' : '' }}>🔒 Closed (Not accepting)</option>
                                    </select>
                                    <div class="form-hint" id="statusHelp">
                                        @if($job->status == 'closed')
                                            <i class="fas fa-exclamation-triangle text-warning"></i> Changing to "Published" will reopen this job
                                        @else
                                            <i class="fas fa-info-circle"></i> Draft jobs are only visible to admins
                                        @endif
                                    </div>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Employment Details Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-briefcase"></i>
                                <span>Employment Details</span>
                            </div>
                            <div class="info-card-body">
                                <div class="form-group">
                                    <label class="form-label">Employment Type <span class="text-danger">*</span></label>
                                    <select name="employment_type" class="form-control @error('employment_type') is-invalid @enderror" required>
                                        <option value="full_time" {{ old('employment_type', $job->employment_type) == 'full_time' ? 'selected' : '' }}>Full Time</option>
                                        <option value="part_time" {{ old('employment_type', $job->employment_type) == 'part_time' ? 'selected' : '' }}>Part Time</option>
                                        <option value="contract" {{ old('employment_type', $job->employment_type) == 'contract' ? 'selected' : '' }}>Contract</option>
                                        <option value="internship" {{ old('employment_type', $job->employment_type) == 'internship' ? 'selected' : '' }}>Internship</option>
                                        <option value="remote" {{ old('employment_type', $job->employment_type) == 'remote' ? 'selected' : '' }}>Remote</option>
                                    </select>
                                    @error('employment_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label class="form-label">Experience Level <span class="text-danger">*</span></label>
                                    <select name="experience_level" class="form-control @error('experience_level') is-invalid @enderror" required>
                                        <option value="entry" {{ old('experience_level', $job->experience_level) == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                        <option value="junior" {{ old('experience_level', $job->experience_level) == 'junior' ? 'selected' : '' }}>Junior</option>
                                        <option value="mid" {{ old('experience_level', $job->experience_level) == 'mid' ? 'selected' : '' }}>Mid Level</option>
                                        <option value="senior" {{ old('experience_level', $job->experience_level) == 'senior' ? 'selected' : '' }}>Senior</option>
                                        <option value="lead" {{ old('experience_level', $job->experience_level) == 'lead' ? 'selected' : '' }}>Lead</option>
                                    </select>
                                    @error('experience_level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label class="form-label">Gender Preference</label>
                                    <select name="gender_preference" class="form-control">
                                        <option value="both" {{ old('gender_preference', $job->gender_preference) == 'both' ? 'selected' : '' }}>Both Male & Female</option>
                                        <option value="male" {{ old('gender_preference', $job->gender_preference) == 'male' ? 'selected' : '' }}>Male Only</option>
                                        <option value="female" {{ old('gender_preference', $job->gender_preference) == 'female' ? 'selected' : '' }}>Female Only</option>
                                    </select>
                                    <div class="form-hint">
                                        <i class="fas fa-venus-mars"></i> Equal opportunity employer recommended
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Location Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Location Details</span>
                            </div>
                            <div class="info-card-body">
                                <div class="form-group">
                                    <label class="form-label">Province</label>
                                    <select name="province_id" id="province" class="form-control">
                                        <option value="">Select Province</option>
                                        @foreach($provinces as $province)
                                            <option value="{{ $province->id }}" 
                                                {{ old('province_id', $job->province_id) == $province->id ? 'selected' : '' }}>
                                                {{ $province->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label class="form-label">District</label>
                                    <select name="district_id" id="district" class="form-control">
                                        <option value="">Select District</option>
                                        @if($districts)
                                            @foreach($districts as $district)
                                                <option value="{{ $district->id }}" 
                                                    {{ old('district_id', $job->district_id) == $district->id ? 'selected' : '' }}>
                                                    {{ $district->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control" 
                                           value="{{ old('address', $job->address) }}"
                                           placeholder="Street address or specific location">
                                    <div class="form-hint">
                                        <i class="fas fa-building"></i> Optional - for on-site positions
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Compensation Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-dollar-sign"></i>
                                <span>Compensation</span>
                            </div>
                            <div class="info-card-body">
                                <div class="form-group">
                                    <label class="form-label">Salary Range</label>
                                    <div class="row g-2">
                                        <div class="col">
                                            <input type="number" name="salary_min" class="form-control" 
                                                   placeholder="Minimum" value="{{ old('salary_min', $job->salary_min) }}">
                                        </div>
                                        <div class="col-auto d-flex align-items-center">—</div>
                                        <div class="col">
                                            <input type="number" name="salary_max" class="form-control" 
                                                   placeholder="Maximum" value="{{ old('salary_max', $job->salary_max) }}">
                                        </div>
                                    </div>
                                    <div class="form-hint">
                                        <i class="fas fa-chart-line"></i> Current: {{ $job->salary_range }}
                                    </div>
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label class="form-label">Currency</label>
                                    <select name="currency" class="form-control">
                                        <option value="USD" {{ old('currency', $job->currency) == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                        <option value="EUR" {{ old('currency', $job->currency) == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                        <option value="GBP" {{ old('currency', $job->currency) == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                                        <option value="CAD" {{ old('currency', $job->currency) == 'CAD' ? 'selected' : '' }}>CAD (C$)</option>
                                        <option value="AUD" {{ old('currency', $job->currency) == 'AUD' ? 'selected' : '' }}>AUD (A$)</option>
                                        <option value="JPY" {{ old('currency', $job->currency) == 'JPY' ? 'selected' : '' }}>JPY (¥)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Vacancy & Deadline Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Vacancy & Timeline</span>
                            </div>
                            <div class="info-card-body">
                                <div class="form-group">
                                    <label class="form-label">Number of Vacancies <span class="text-danger">*</span></label>
                                    <input type="number" name="vacancies" class="form-control @error('vacancies') is-invalid @enderror" 
                                           value="{{ old('vacancies', $job->vacancies) }}" min="1" required>
                                    @error('vacancies')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label class="form-label">Application Deadline <span class="text-danger">*</span></label>
                                    <input type="date" name="application_deadline" id="deadlineInput" 
                                           class="form-control @error('application_deadline') is-invalid @enderror" 
                                           value="{{ old('application_deadline', $job->application_deadline ? $job->application_deadline->format('Y-m-d') : '') }}" 
                                           required>
                                    <div class="form-hint" id="deadlineWarning">
                                        @if($job->application_deadline && $job->application_deadline->isPast())
                                            <i class="fas fa-exclamation-triangle text-danger"></i> Deadline has passed
                                        @else
                                            <i class="fas fa-calendar-week"></i> Deadline for candidates to apply
                                        @endif
                                    </div>
                                    @error('application_deadline')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Visibility Controls Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-eye"></i>
                                <span>Visibility Controls</span>
                            </div>
                            <div class="info-card-body">
                                <div class="form-check form-switch mb-3">
                                    <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ old('is_active', $job->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive">
                                        <i class="fas fa-toggle-on"></i> Job Active
                                    </label>
                                    <div class="form-hint">If inactive, job won't be visible to candidates</div>
                                </div>
                                
                                <div class="form-check form-switch">
                                    <input type="checkbox" name="is_featured" class="form-check-input" id="isFeatured" {{ old('is_featured', $job->is_featured) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isFeatured">
                                        <i class="fas fa-star"></i> Featured Job
                                    </label>
                                    <div class="form-hint">Featured jobs appear at the top of listings</div>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Card -->
                        <div class="preview-card">
                            <div class="preview-card-header">
                                <i class="fas fa-eye"></i>
                                <span>Live Preview</span>
                            </div>
                            <div class="preview-card-body">
                                <div class="preview-content">
                                    <div class="preview-placeholder" id="previewTitle">
                                        <i class="fas fa-file-alt"></i>
                                        <span>{{ $job->title }}</span>
                                    </div>
                                    <div class="preview-badge" id="previewStatus">
                                        @if($job->status == 'published')
                                            <span class="status-badge published">Published</span>
                                        @elseif($job->status == 'closed')
                                            <span class="status-badge closed">Closed</span>
                                        @else
                                            <span class="status-badge draft">Draft</span>
                                        @endif
                                    </div>
                                    <div class="preview-meta">
                                        <small><i class="fas fa-briefcase"></i> <span id="previewType">{{ $job->employment_type_label }}</span></small>
                                        <small><i class="fas fa-chart-line"></i> <span id="previewLevel">{{ $job->experience_level_label }}</span></small>
                                    </div>
                                </div>
                                <div class="form-hint mt-2">
                                    <i class="fas fa-sync-alt"></i> Live preview updates as you type
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-card-footer">
                    <a href="{{ route('admin.jobs.show', $job) }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save"></i> Update Job
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

* {
    font-family: 'Inter', sans-serif;
}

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

.btn-secondary-custom {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-secondary-custom:hover {
    background: #e2e8f0;
    color: #475569;
    transform: translateX(-2px);
}

.stat-mini-card {
    background: white;
    border-radius: 16px;
    padding: 15px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.stat-mini-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.stat-mini-card i {
    font-size: 1.5rem;
    color: #0d6efd;
    background: rgba(13, 110, 253, 0.1);
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}

.stat-mini-card .stat-label {
    font-size: 0.7rem;
    color: #64748b;
    display: block;
    margin-bottom: 4px;
}

.stat-mini-card .stat-value {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
}

.form-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-card-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.header-icon {
    width: 55px;
    height: 55px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.6rem;
    color: #ffc107;
}

.header-title h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 5px;
    font-size: 1.3rem;
}

.header-title p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.8rem;
}

.header-right {
    margin-left: auto;
}

.required-badge {
    background: rgba(255, 255, 255, 0.15);
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.7rem;
    color: #94a3b8;
}

.required-badge i {
    font-size: 0.6rem;
    color: #ffc107;
    margin-right: 4px;
}

.form-card-body {
    padding: 35px;
}

.form-card-footer {
    padding: 20px 35px 30px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    flex-wrap: wrap;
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

.form-label i {
    margin-right: 6px;
    color: #0d6efd;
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

.form-control.is-invalid {
    border-color: #dc3545;
}

textarea.form-control {
    resize: vertical;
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

.form-hint i {
    margin-right: 3px;
}

.char-counter {
    text-align: right;
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: -12px;
    margin-bottom: 15px;
}

.char-counter.text-warning {
    color: #e0a800;
}

.char-counter.text-danger {
    color: #dc3545;
}

/* Info Card */
.info-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.info-card-header {
    background: #f8fafc;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.info-card-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.info-card-header span {
    font-weight: 600;
    color: #0f172a;
}

.info-card-body {
    padding: 15px 20px;
}

/* Form Check Switch */
.form-check-input {
    width: 40px;
    height: 20px;
    cursor: pointer;
}

.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.form-check-label {
    font-weight: 600;
    margin-left: 8px;
    cursor: pointer;
}

/* Preview Card */
.preview-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.preview-card-header {
    background: #f8fafc;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.preview-card-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.preview-card-header span {
    font-weight: 600;
    color: #0f172a;
}

.preview-card-body {
    padding: 20px;
}

.preview-content {
    background: #f8fafc;
    border-radius: 16px;
    padding: 15px;
    border: 1px solid #eef2f6;
}

.preview-placeholder {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #94a3b8;
    font-size: 0.8rem;
    margin-bottom: 12px;
}

.preview-placeholder i {
    font-size: 1rem;
    color: #cbd5e1;
}

.preview-badge {
    margin-bottom: 12px;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-badge.draft {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.status-badge.published {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.status-badge.closed {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.preview-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    color: #94a3b8;
    border-top: 1px solid #eef2f6;
    padding-top: 10px;
    margin-top: 5px;
}

.preview-meta i {
    margin-right: 3px;
}

/* Alert Custom */
.alert-success-custom {
    background: #f0fdf4;
    border-left: 4px solid #22c55e;
    border-radius: 16px;
    padding: 15px 20px;
    color: #166534;
    position: relative;
}

.alert-danger-custom {
    background: #fef2f2;
    border-left: 4px solid #ef4444;
    border-radius: 16px;
    padding: 15px 20px;
    color: #991b1b;
    position: relative;
}

.alert-danger-custom ul {
    margin-left: 20px;
    margin-bottom: 0;
}

.alert-warning-custom {
    background: #fffbeb;
    border-left: 4px solid #f59e0b;
    border-radius: 16px;
    padding: 15px 20px;
    color: #92400e;
    position: relative;
}

.btn-close-custom {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    opacity: 0.6;
}

.btn-close-custom:hover {
    opacity: 1;
}

/* Action Buttons */
.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-cancel:hover {
    background: #e2e8f0;
    transform: translateX(-2px);
    color: #64748b;
}

.btn-submit {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.btn-submit:disabled {
    opacity: 0.7;
    transform: none;
    cursor: not-allowed;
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
    
    .header-right {
        margin-left: 0;
    }
    
    .form-card-body {
        padding: 25px;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .form-card-body {
        padding: 20px;
    }
    
    .form-card-footer {
        flex-direction: column;
    }
    
    .btn-cancel, .btn-submit {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .form-card-header {
        padding: 20px;
    }
    
    .header-icon {
        width: 45px;
        height: 45px;
    }
    
    .header-icon i {
        font-size: 1.3rem;
    }
    
    .header-title h3 {
        font-size: 1.1rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Load districts when province changes
    var selectedProvince = $('#province').val();
    if(selectedProvince) {
        loadDistricts(selectedProvince);
    }
    
    $('#province').change(function() {
        var provinceId = $(this).val();
        loadDistricts(provinceId);
    });
    
    function loadDistricts(provinceId) {
        if(provinceId) {
            $.ajax({
                url: '/admin/districts/' + provinceId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#district').empty();
                    $('#district').append('<option value="">Select District</option>');
                    $.each(data, function(key, district) {
                        var selected = {{ old('district_id', $job->district_id ?? 'null') }} == district.id ? 'selected' : '';
                        $('#district').append('<option value="' + district.id + '" ' + selected + '>' + district.name + '</option>');
                    });
                },
                error: function(xhr) {
                    console.error('Error loading districts:', xhr);
                    $('#district').empty().append('<option value="">Error loading districts</option>');
                }
            });
        } else {
            $('#district').empty().append('<option value="">Select District</option>');
        }
    }

    // Live Preview Elements
    const titleInput = document.getElementById('titleInput');
    const statusSelect = document.getElementById('statusSelect');
    const employmentType = document.querySelector('select[name="employment_type"]');
    const experienceLevel = document.querySelector('select[name="experience_level"]');
    
    const previewTitle = document.getElementById('previewTitle');
    const previewStatus = document.getElementById('previewStatus');
    const previewType = document.getElementById('previewType');
    const previewLevel = document.getElementById('previewLevel');

    function updatePreview() {
        // Update title
        if (titleInput && titleInput.value.trim()) {
            previewTitle.innerHTML = `<i class="fas fa-file-alt"></i><span style="color: #0f172a; font-weight: 500;">${escapeHtml(titleInput.value.substring(0, 60))}${titleInput.value.length > 60 ? '...' : ''}</span>`;
        } else if (titleInput && !titleInput.value.trim()) {
            previewTitle.innerHTML = `<i class="fas fa-file-alt"></i><span>Job title will appear here</span>`;
        }
        
        // Update status badge
        if (statusSelect) {
            const statusValue = statusSelect.value;
            const statusText = statusSelect.options[statusSelect.selectedIndex]?.text.replace(/[✅📝🔒]/g, '').trim() || 'Draft';
            let badgeClass = 'draft';
            if (statusValue === 'published') badgeClass = 'published';
            if (statusValue === 'closed') badgeClass = 'closed';
            previewStatus.innerHTML = `<span class="status-badge ${badgeClass}">${statusText}</span>`;
        }
        
        // Update employment type
        if (employmentType && employmentType.value) {
            const selectedOption = employmentType.options[employmentType.selectedIndex];
            previewType.textContent = selectedOption?.text || 'Employment Type';
        } else {
            previewType.textContent = 'Employment Type';
        }
        
        // Update experience level
        if (experienceLevel && experienceLevel.value) {
            const selectedOption = experienceLevel.options[experienceLevel.selectedIndex];
            previewLevel.textContent = selectedOption?.text || 'Experience Level';
        } else {
            previewLevel.textContent = 'Experience Level';
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Attach event listeners for live preview
    if (titleInput) titleInput.addEventListener('input', updatePreview);
    if (statusSelect) statusSelect.addEventListener('change', updatePreview);
    if (employmentType) employmentType.addEventListener('change', updatePreview);
    if (experienceLevel) experienceLevel.addEventListener('change', updatePreview);
    
    // Character counters
    const titleField = document.querySelector('input[name="title"]');
    const descriptionField = document.querySelector('textarea[name="description"]');
    const titleCounter = document.getElementById('titleCounter');
    const descCounter = document.getElementById('descCounter');
    const titleWrapper = document.getElementById('titleCounterWrapper');
    const descWrapper = document.getElementById('descCounterWrapper');

    function updateCounters() {
        if (titleField && titleCounter) {
            const titleLength = titleField.value.length;
            titleCounter.innerHTML = titleLength;
            if (titleLength > 255) {
                titleWrapper.classList.add('text-danger');
                titleWrapper.classList.remove('text-warning');
            } else if (titleLength > 200) {
                titleWrapper.classList.add('text-warning');
                titleWrapper.classList.remove('text-danger');
            } else {
                titleWrapper.classList.remove('text-danger', 'text-warning');
            }
        }
        
        if (descriptionField && descCounter) {
            const descLength = descriptionField.value.length;
            descCounter.innerHTML = descLength;
            if (descLength > 5000) {
                descWrapper.classList.add('text-danger');
                descWrapper.classList.remove('text-warning');
            } else if (descLength > 4500) {
                descWrapper.classList.add('text-warning');
                descWrapper.classList.remove('text-danger');
            } else if (descLength < 50 && descLength > 0) {
                descWrapper.classList.add('text-warning');
                descWrapper.classList.remove('text-danger');
            } else {
                descWrapper.classList.remove('text-danger', 'text-warning');
            }
        }
    }

    if (titleField) titleField.addEventListener('input', updateCounters);
    if (descriptionField) descriptionField.addEventListener('input', updateCounters);
    updateCounters();

    // Status validation
    $('#statusSelect').change(function() {
        var newStatus = $(this).val();
        var deadline = $('#deadlineInput').val();
        var isDeadlinePast = deadline && new Date(deadline) < new Date();
        
        if (newStatus === 'published' && isDeadlinePast) {
            $('#statusHelp').html('<i class="fas fa-exclamation-triangle text-danger"></i> Cannot publish: Deadline has passed. Please extend the deadline.');
            $('#submitBtn').prop('disabled', true);
        } else if (newStatus === 'published' && deadline && !isDeadlinePast) {
            $('#statusHelp').html('<i class="fas fa-check-circle text-success"></i> Job will be published and visible to applicants.');
            $('#submitBtn').prop('disabled', false);
        } else if (newStatus === 'closed') {
            $('#statusHelp').html('<i class="fas fa-lock text-warning"></i> Job will be closed and no longer accept applications.');
            $('#submitBtn').prop('disabled', false);
        } else {
            $('#statusHelp').html('<i class="fas fa-info-circle"></i> Draft jobs are only visible to admins');
            $('#submitBtn').prop('disabled', false);
        }
    });

    // Deadline validation
    $('#deadlineInput').change(function() {
        var deadline = $(this).val();
        var isPast = deadline && new Date(deadline) < new Date();
        var currentStatus = $('#statusSelect').val();
        
        if (isPast) {
            $('#deadlineWarning').html('<i class="fas fa-exclamation-triangle text-danger"></i> Deadline is in the past! Extend it to publish this job.');
            if (currentStatus === 'published') {
                $('#statusSelect').val('draft').trigger('change');
            }
        } else {
            $('#deadlineWarning').html('<i class="fas fa-calendar-week"></i> Deadline for candidates to apply');
            if (currentStatus === 'published') {
                $('#submitBtn').prop('disabled', false);
            }
        }
    });

    // Auto-dismiss alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-success-custom, .alert-danger-custom, .alert-warning-custom');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        });
    }, 5000);

    // Trigger initial validations
    $('#statusSelect').trigger('change');
    if ($('#deadlineInput').val()) {
        $('#deadlineInput').trigger('change');
    }
});
</script>
@endsection