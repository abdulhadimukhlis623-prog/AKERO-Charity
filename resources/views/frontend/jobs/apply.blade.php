@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Job Application Page -->
<div class="job-application-page-advanced">
    <!-- Hero Section -->
    <div class="job-application-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-pencil-square"></i> Job Application
                    </div>
                    <h1 class="hero-title">Apply for {{ $job->title }}</h1>
                    <p class="hero-description">
                        {{ $job->province->name ?? 'Remote' }} • {{ $job->employment_type_badge }} • Deadline: {{ $job->application_deadline->format('M d, Y') }}
                    </p>
                   
                </div>

            </div>
        </div>
        <div class="hero-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path fill="#f8f9fa" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
            </svg>
        </div>
    </div>

    <div class="container py-5">
        <div class="row g-5">
            <!-- Main Form Column -->
            <div class="col-lg-8 mx-auto">
                <!-- Back Button -->
                <a href="{{ route('jobs.show', $job->slug) }}" class="back-btn-advanced">
                    <i class="bi bi-arrow-left-short"></i> Back to Job Details
                </a>

                <!-- Auto-hiding Success Message -->
                @if(session('success'))
                <div class="alert alert-modern alert-success-custom alert-auto-hide mb-4" id="successAlert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                        <div>
                            <strong class="d-block">Application Submitted Successfully!</strong>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif

                <!-- Auto-hiding Error Message -->
                @if(session('error'))
                <div class="alert alert-modern alert-error-custom alert-auto-hide mb-4" id="errorAlert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                        <div>
                            <strong class="d-block">Submission Failed</strong>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif

                <!-- Validation Errors -->
                @if($errors->any())
                <div class="alert alert-modern alert-error-custom mb-4" id="validationAlert">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                        <div>
                            <strong class="d-block">Please fix the following errors:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif

                <!-- Application Form Card -->
                <div class="form-card-advanced">
                    <div class="form-card-header">
                        <div class="form-icon">
                            <i class="bi bi-send-check-fill"></i>
                        </div>
                        <div class="form-title">
                            <h3>Submit Your Application</h3>
                            <p>Please fill out all required fields carefully. Make sure your resume is in PDF, DOC, or DOCX format (max 5MB).</p>
                        </div>
                    </div>

                    <form action="{{ route('jobs.application.store', $job->slug) }}" method="POST" enctype="multipart/form-data" id="applicationForm">
                        @csrf

                        <!-- Personal Information Section -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="bi bi-person-badge-fill"></i>
                                <h5>Personal Information</h5>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="full_name" class="form-control-advanced @error('full_name') is-invalid @enderror" value="{{ old('full_name') }}" placeholder="Enter your full name" required>
                                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control-advanced @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="you@example.com" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" name="phone" class="form-control-advanced @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+93 700 123 456" required>
                                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Current Location</label>
                                        <input type="text" name="current_location" class="form-control-advanced" value="{{ old('current_location') }}" placeholder="City, Province">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Information Section -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="bi bi-briefcase-fill"></i>
                                <h5>Professional Information</h5>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Years of Experience <span class="text-danger">*</span></label>
                                        <input type="number" name="experience_years" class="form-control-advanced @error('experience_years') is-invalid @enderror" min="0" step="1" value="{{ old('experience_years') }}" placeholder="0" required>
                                        @error('experience_years')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Current Company</label>
                                        <input type="text" name="current_company" class="form-control-advanced" value="{{ old('current_company') }}" placeholder="Your current employer">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Current Position</label>
                                        <input type="text" name="current_position" class="form-control-advanced" value="{{ old('current_position') }}" placeholder="Your job title">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Expected Salary (USD)</label>
                                        <input type="text" name="expected_salary" class="form-control-advanced" value="{{ old('expected_salary') }}" placeholder="e.g., 1000-1500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Education Section -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="bi bi-mortarboard-fill"></i>
                                <h5>Education</h5>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Highest Degree</label>
                                        <select name="highest_degree" class="form-select-advanced">
                                            <option value="">Select degree</option>
                                            <option value="high_school" {{ old('highest_degree') == 'high_school' ? 'selected' : '' }}>High School</option>
                                            <option value="bachelor" {{ old('highest_degree') == 'bachelor' ? 'selected' : '' }}>Bachelor's Degree</option>
                                            <option value="master" {{ old('highest_degree') == 'master' ? 'selected' : '' }}>Master's Degree</option>
                                            <option value="phd" {{ old('highest_degree') == 'phd' ? 'selected' : '' }}>PhD/Doctorate</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Field of Study</label>
                                        <input type="text" name="field_of_study" class="form-control-advanced" value="{{ old('field_of_study') }}" placeholder="e.g., Business Administration">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cover Letter Section -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="bi bi-envelope-paper-fill"></i>
                                <h5>Cover Letter</h5>
                            </div>
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Tell us why you're the perfect candidate <span class="text-danger">*</span></label>
                                <textarea name="cover_letter" rows="6" class="form-control-advanced @error('cover_letter') is-invalid @enderror" placeholder="I am excited to apply for this position because..." required>{{ old('cover_letter') }}</textarea>
                                <small class="text-muted d-block mt-1"><i class="bi bi-info-circle"></i> Minimum 100 characters recommended</small>
                                @error('cover_letter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Resume Upload Section -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="bi bi-file-earmark-text-fill"></i>
                                <h5>Resume/CV</h5>
                            </div>
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Upload Resume/CV <span class="text-danger">*</span></label>
                                <div class="file-upload-wrapper-advanced">
                                    <div class="file-upload-area">
                                        <input type="file" name="resume" id="resume" class="file-input-advanced @error('resume') is-invalid @enderror" accept=".pdf,.doc,.docx" required>
                                        <label for="resume" class="file-label-advanced">
                                            <i class="bi bi-cloud-upload"></i>
                                            <span>Choose file</span>
                                        </label>
                                        <small class="text-muted d-block mt-2">
                                            <i class="bi bi-file-pdf-fill me-1" style="color: #dc2626;"></i>
                                            <i class="bi bi-file-word-fill me-1" style="color: #2b5797;"></i>
                                            PDF, DOC, DOCX up to 5MB
                                        </small>
                                    </div>
                                </div>
                                @error('resume')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Online Profiles Section -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="bi bi-link-45deg"></i>
                                <h5>Online Profiles</h5>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">Portfolio Website</label>
                                        <input type="url" name="portfolio_url" class="form-control-advanced" value="{{ old('portfolio_url') }}" placeholder="https://yourportfolio.com">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-advanced">
                                        <label class="form-label-advanced">LinkedIn Profile</label>
                                        <input type="url" name="linkedin_url" class="form-control-advanced" value="{{ old('linkedin_url') }}" placeholder="https://linkedin.com/in/yourprofile">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="bi bi-info-circle-fill"></i>
                                <h5>Additional Information</h5>
                            </div>
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">How did you hear about this position?</label>
                                <select name="source" class="form-select-advanced">
                                    <option value="">Select option</option>
                                    <option value="website" {{ old('source') == 'website' ? 'selected' : '' }}>Our Website</option>
                                    <option value="linkedin" {{ old('source') == 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                                    <option value="facebook" {{ old('source') == 'facebook' ? 'selected' : '' }}>Facebook</option>
                                    <option value="referral" {{ old('source') == 'referral' ? 'selected' : '' }}>Employee Referral</option>
                                    <option value="other" {{ old('source') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <!-- Declaration -->
                        <div class="declaration-box">
                            <i class="bi bi-shield-check"></i>
                            <div class="declaration-text">
                                <strong>Declaration</strong>
                                <p>By submitting this application, I confirm that all information provided is accurate, complete, and true to the best of my knowledge.</p>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions-advanced">
                            <button type="submit" class="btn-submit-advanced">
                                <i class="bi bi-send-fill"></i> Submit Application
                                <i class="bi bi-arrow-right-short"></i>
                            </button>
                            <a href="{{ route('jobs.show', $job->slug) }}" class="btn-cancel-advanced">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.job-application-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.job-application-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 70px 0 100px;
    color: white;
    overflow: hidden;
}

.job-application-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    opacity: 0.1;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 25px;
}

.hero-title {
    font-size: 2.2rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 15px;
    line-height: 1.3;
}

.hero-description {
    font-size: 1rem;
    color: #cbd5e1;
    max-width: 600px;
    margin: 0 auto;
}

.hero-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    line-height: 0;
}

/* Container */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Back Button */
.back-btn-advanced {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: white;
    padding: 8px 20px;
    border-radius: 50px;
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    margin-bottom: 25px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.back-btn-advanced:hover {
    transform: translateX(-3px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    color: #0a58ca;
}

/* Form Card */
.form-card-advanced {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-card-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 35px;
    color: white;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.form-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-icon i {
    font-size: 2rem;
    color: #ffc107;
}

.form-title h3 {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.form-title p {
    font-size: 0.85rem;
    color: #94a3b8;
    margin: 0;
}

/* Form Sections */
.form-card-advanced form {
    padding: 35px;
}

.form-section {
    margin-bottom: 35px;
    padding-bottom: 25px;
    border-bottom: 1px solid #eef2f6;
}

.form-section:last-of-type {
    border-bottom: none;
}

.section-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.section-header i {
    font-size: 1.3rem;
    color: #0d6efd;
    background: rgba(13, 110, 253, 0.1);
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}

.section-header h5 {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

/* Form Groups */
.form-group-advanced {
    margin-bottom: 0;
}

.form-label-advanced {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 8px;
    color: #0f172a;
    display: block;
}

.form-control-advanced,
.form-select-advanced {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.form-control-advanced:focus,
.form-select-advanced:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

textarea.form-control-advanced {
    resize: vertical;
    min-height: 120px;
}

/* File Upload */
.file-upload-wrapper-advanced {
    margin-bottom: 0;
}

.file-upload-area {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
}

.file-input-advanced {
    position: absolute;
    opacity: 0;
    width: 0.1px;
    height: 0.1px;
}

.file-label-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #0d6efd;
    color: white;
    padding: 10px 24px;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.85rem;
    font-weight: 500;
}

.file-label-advanced:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
}

/* Declaration Box */
.declaration-box {
    background: #fef3c7;
    border-left: 4px solid #f59e0b;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    gap: 15px;
    margin: 30px 0;
}

.declaration-box i {
    font-size: 1.8rem;
    color: #f59e0b;
}

.declaration-text strong {
    display: block;
    color: #92400e;
    margin-bottom: 5px;
}

.declaration-text p {
    color: #78350f;
    margin: 0;
    font-size: 0.85rem;
}

/* Form Actions */
.form-actions-advanced {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.btn-submit-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    padding: 12px 32px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-submit-advanced:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.btn-cancel-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: white;
    color: #64748b;
    padding: 12px 32px;
    border-radius: 50px;
    font-weight: 500;
    text-decoration: none;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.btn-cancel-advanced:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

/* Alerts */
.alert-modern {
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 25px;
}

.alert-success-custom {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
    border-left: 4px solid #10b981;
}

.alert-error-custom {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

/* Animations */
@keyframes slideIn {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes fadeOut {
    from {
        opacity: 1;
        transform: translateY(0);
    }
    to {
        opacity: 0;
        transform: translateY(-10px);
        visibility: hidden;
    }
}

.alert-auto-hide {
    animation: slideIn 0.3s ease-out, fadeOut 0.5s ease-out 4.5s forwards;
}

/* Responsive */
@media (max-width: 768px) {
    .job-application-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.6rem;
    }
    
    .form-card-header {
        flex-direction: column;
        text-align: center;
        padding: 25px;
    }
    
    .form-card-advanced form {
        padding: 25px;
    }
    
    .form-section {
        margin-bottom: 25px;
    }
    
    .form-actions-advanced {
        flex-direction: column;
    }
    
    .btn-submit-advanced,
    .btn-cancel-advanced {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
    }
    
    .hero-title {
        font-size: 1.3rem;
    }
    
    .back-btn-advanced {
        padding: 6px 16px;
        font-size: 0.75rem;
    }
    
    .form-card-advanced form {
        padding: 20px;
    }
    
    .form-icon {
        width: 55px;
        height: 55px;
    }
    
    .form-icon i {
        font-size: 1.5rem;
    }
    
    .form-title h3 {
        font-size: 1.2rem;
    }
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide success message after 5 seconds
    const successAlert = document.getElementById('successAlert');
    if (successAlert) {
        setTimeout(function() {
            successAlert.style.animation = 'fadeOut 0.5s ease-out forwards';
            setTimeout(function() {
                if (successAlert) successAlert.remove();
            }, 500);
        }, 4500);
    }
    
    // Auto-hide error message after 5 seconds
    const errorAlert = document.getElementById('errorAlert');
    if (errorAlert) {
        setTimeout(function() {
            errorAlert.style.animation = 'fadeOut 0.5s ease-out forwards';
            setTimeout(function() {
                if (errorAlert) errorAlert.remove();
            }, 500);
        }, 4500);
    }
    
    // Auto-hide validation alert after 6 seconds
    const validationAlert = document.getElementById('validationAlert');
    if (validationAlert) {
        setTimeout(function() {
            validationAlert.style.animation = 'fadeOut 0.5s ease-out forwards';
            setTimeout(function() {
                if (validationAlert) validationAlert.remove();
            }, 500);
        }, 6000);
    }
    
    // File name display
    const fileInput = document.getElementById('resume');
    const fileLabel = document.querySelector('.file-label-advanced span');
    
    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                fileLabel.textContent = this.files[0].name;
            } else {
                fileLabel.textContent = 'Choose file';
            }
        });
    }
});
</script>

@endsection