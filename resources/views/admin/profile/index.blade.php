{{-- resources/views/admin/profile/index.blade.php --}}

@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">My Profile</h1>
                <p class="page-subtitle">Manage your personal information and account settings</p>
            </div>
        </div>
    </div>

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

    <div class="row g-5">
        <!-- Left Column - User Card (Sticky) -->
        <div class="col-lg-4">
            <div class="profile-card-wrapper" id="stickyProfileCard">
                <div class="profile-card">
                    <!-- Profile Image -->
                    <div class="profile-image-wrapper">
                        <img src="{{ $user->profile_image_url }}" alt="{{ $user->full_name }}" class="profile-image" id="profileImagePreview">
                        <div class="profile-image-overlay">
                            <label for="profile_image_input" class="change-photo-btn">
                                <i class="fas fa-camera"></i>
                                <span>Change Photo</span>
                            </label>
                            @if($user->profile_image)
                            <form action="{{ route('admin.profile.remove-image') }}" method="POST" class="remove-photo-form d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="remove-photo-btn" onclick="return confirm('Are you sure you want to remove your profile picture?')">
                                    <i class="fas fa-trash-alt"></i>
                                    <span>Remove</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>

                    <!-- User Info -->
                    <div class="profile-info">
                        <h3 class="user-name">{{ $user->full_name }}</h3>
                        <p class="user-role">
                            <i class="fas fa-badge-check"></i>
                            <span>{{ ucfirst($user->role) }}</span>
                        </p>
                        @if($user->designation)
                            <p class="user-designation">
                                <i class="fas fa-briefcase"></i>
                                {{ $user->designation }}
                                @if($user->department) · {{ $user->department }} @endif
                            </p>
                        @endif
                        <p class="user-email">
                            <i class="fas fa-envelope"></i>
                            {{ $user->email }}
                        </p>
                        @if($user->phone)
                            <p class="user-phone">
                                <i class="fas fa-phone"></i>
                                {{ $user->phone }}
                            </p>
                        @endif
                    </div>

                    <div class="profile-divider"></div>

                    <!-- Additional Info -->
                    <div class="profile-details">
                        @if($user->date_of_birth)
                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-cake-candles"></i></div>
                            <div class="detail-text">
                                <span class="detail-label">Date of Birth</span>
                                <span class="detail-value">{{ $user->date_of_birth->format('F d, Y') }} ({{ $user->age }} years)</span>
                            </div>
                        </div>
                        @endif

                        @if($user->full_address)
                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-location-dot"></i></div>
                            <div class="detail-text">
                                <span class="detail-label">Address</span>
                                <span class="detail-value">{{ $user->full_address }}</span>
                            </div>
                        </div>
                        @endif

                        @if($user->bio)
                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-address-card"></i></div>
                            <div class="detail-text">
                                <span class="detail-label">Bio</span>
                                <span class="detail-value">{{ \Illuminate\Support\Str::limit($user->bio, 100) }}</span>
                            </div>
                        </div>
                        @endif

                        @if($user->created_at)
                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-calendar-plus"></i></div>
                            <div class="detail-text">
                                <span class="detail-label">Member Since</span>
                                <span class="detail-value">{{ $user->created_at->format('F d, Y') }}</span>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Social Links -->
                    @if(count($user->social_links) > 0)
                    <div class="profile-divider"></div>
                    <div class="social-links">
                        <h6 class="social-title"><i class="fas fa-share-alt"></i> Social Profiles</h6>
                        <div class="social-icons">
                            @if($user->facebook)
                                <a href="{{ $user->facebook }}" target="_blank" class="social-icon facebook"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if($user->twitter)
                                <a href="{{ $user->twitter }}" target="_blank" class="social-icon twitter"><i class="fab fa-twitter"></i></a>
                            @endif
                            @if($user->instagram)
                                <a href="{{ $user->instagram }}" target="_blank" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if($user->linkedin)
                                <a href="{{ $user->linkedin }}" target="_blank" class="social-icon linkedin"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Edit Form -->
        <div class="col-lg-8">
            <div class="form-card">
                <div class="form-card-header">
                    <div class="header-icon">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div class="header-title">
                        <h3>Edit Profile Information</h3>
                        <p>Update your personal details and contact information</p>
                    </div>
                </div>

                <div class="form-card-body">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                        @csrf
                        @method('PUT')

                        <input type="file" name="profile_image" id="profile_image_input" class="d-none" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-user"></i> First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-user"></i> Last Name</label>
                                    <input type="text" name="lastname" class="form-control @error('lastname') is-invalid @enderror" value="{{ old('lastname', $user->lastname) }}">
                                    @error('lastname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-envelope"></i> Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-phone"></i> Phone Number</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="+93 XX XXX XXXX">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-cake-candles"></i> Date of Birth</label>
                                    <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}">
                                    @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-briefcase"></i> Designation</label>
                                    <input type="text" name="designation" class="form-control @error('designation') is-invalid @enderror" value="{{ old('designation', $user->designation) }}" placeholder="e.g., Senior Administrator">
                                    @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-building"></i> Department</label>
                                    <input type="text" name="department" class="form-control @error('department') is-invalid @enderror" value="{{ old('department', $user->department) }}" placeholder="e.g., IT Department">
                                    @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-badge-check"></i> Role</label>
                                    <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-location-dot"></i> Street Address</label>
                                    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $user->address) }}" placeholder="House/Office Number, Street Name">
                                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $user->city) }}">
                                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', $user->country) }}">
                                    @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" value="{{ old('postal_code', $user->postal_code) }}">
                                    @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-address-card"></i> Bio</label>
                                    <textarea name="bio" rows="3" class="form-control @error('bio') is-invalid @enderror" placeholder="Tell us a little about yourself...">{{ old('bio', $user->bio) }}</textarea>
                                    @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-hint"><i class="fas fa-info-circle"></i> Brief description for your profile (max 1000 characters)</div>
                                </div>
                            </div>

                            <div class="col-12">
                                <h6 class="section-title"><i class="fas fa-share-alt"></i> Social Media Links</h6>
                                <hr class="section-divider">
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fab fa-facebook"></i> Facebook</label>
                                    <input type="url" name="facebook" class="form-control @error('facebook') is-invalid @enderror" value="{{ old('facebook', $user->facebook) }}" placeholder="https://facebook.com/username">
                                    @error('facebook')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fab fa-twitter"></i> Twitter</label>
                                    <input type="url" name="twitter" class="form-control @error('twitter') is-invalid @enderror" value="{{ old('twitter', $user->twitter) }}" placeholder="https://twitter.com/username">
                                    @error('twitter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fab fa-instagram"></i> Instagram</label>
                                    <input type="url" name="instagram" class="form-control @error('instagram') is-invalid @enderror" value="{{ old('instagram', $user->instagram) }}" placeholder="https://instagram.com/username">
                                    @error('instagram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="fab fa-linkedin"></i> LinkedIn</label>
                                    <input type="url" name="linkedin" class="form-control @error('linkedin') is-invalid @enderror" value="{{ old('linkedin', $user->linkedin) }}" placeholder="https://linkedin.com/in/username">
                                    @error('linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-card-footer">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i> Save Changes
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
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

/* Sticky Profile Card */
.profile-card-wrapper {
    position: sticky;
    top: 20px;
    transition: all 0.3s ease;
}

/* Profile Card */
.profile-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    padding: 25px;
    text-align: center;
    width: 100%;
}

.profile-image-wrapper {
    position: relative;
    width: 150px;
    height: 150px;
    margin: 0 auto 20px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid white;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.profile-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    padding: 10px;
    display: flex;
    justify-content: center;
    gap: 10px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.profile-image-wrapper:hover .profile-image-overlay {
    transform: translateY(0);
}

.change-photo-btn, .remove-photo-btn {
    background: rgba(255,255,255,0.9);
    border: none;
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

.change-photo-btn {
    color: #0d6efd;
}

.remove-photo-btn {
    color: #dc3545;
}

.change-photo-btn:hover {
    background: white;
}

.remove-photo-btn:hover {
    background: #dc3545;
    color: white;
}

.profile-info {
    margin-bottom: 20px;
}

.user-name {
    font-size: 1.4rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 5px 0;
}

.user-role {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
    padding: 4px 14px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 12px;
}

.user-designation {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 8px;
}

.user-email, .user-phone {
    font-size: 0.8rem;
    color: #475569;
    margin-bottom: 6px;
    word-break: break-all;
}

.user-email i, .user-phone i {
    width: 20px;
    color: #0d6efd;
}

.profile-divider {
    height: 1px;
    background: #eef2f6;
    margin: 15px 0;
}

.profile-details {
    text-align: left;
}

.detail-item {
    display: flex;
    gap: 12px;
    margin-bottom: 15px;
}

.detail-icon {
    width: 35px;
    height: 35px;
    background: #f8fafc;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    font-size: 1rem;
}

.detail-text {
    flex: 1;
}

.detail-label {
    display: block;
    font-size: 0.7rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
}

.detail-value {
    font-size: 0.85rem;
    color: #0f172a;
    font-weight: 500;
}

.social-links {
    text-align: left;
}

.social-title {
    font-size: 0.8rem;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 12px;
}

.social-icons {
    display: flex;
    gap: 12px;
}

.social-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-decoration: none;
}

.social-icon.facebook {
    background: #1877f2;
    color: white;
}

.social-icon.twitter {
    background: #1da1f2;
    color: white;
}

.social-icon.instagram {
    background: linear-gradient(45deg, #f09433, #d62976);
    color: white;
}

.social-icon.linkedin {
    background: #0077b5;
    color: white;
}

.social-icon:hover {
    transform: translateY(-3px);
    opacity: 0.9;
}

/* Form Card */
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

.form-card-body {
    padding: 30px;
}

.form-card-footer {
    padding: 20px 30px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
    display: flex;
    justify-content: flex-end;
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

.section-title {
    font-size: 0.9rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0;
}

.section-divider {
    margin: 10px 0 20px 0;
    border-color: #eef2f6;
}

.btn-submit {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 12px 32px;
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

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .form-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-card-wrapper {
        position: relative !important;
        top: 0 !important;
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
        justify-content: center;
    }
    
    .btn-submit {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileForm = document.getElementById('profileForm');
    const profileImageInput = document.getElementById('profile_image_input');
    const profileImagePreview = document.getElementById('profileImagePreview');

    // Handle profile image upload trigger
    document.querySelector('.change-photo-btn')?.addEventListener('click', function(e) {
        e.preventDefault();
        profileImageInput.click();
    });

    // Handle image preview
    profileImageInput?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Too Large',
                    text: 'Image size must be less than 2MB!',
                    confirmButtonColor: '#0d6efd'
                });
                profileImageInput.value = '';
                return;
            }
            
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File Type',
                    text: 'Please upload JPG, JPEG, PNG, GIF, or WEBP image!',
                    confirmButtonColor: '#0d6efd'
                });
                profileImageInput.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                profileImagePreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
            
            Swal.fire({
                title: 'Upload Image?',
                text: 'Do you want to update your profile picture?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, upload it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    profileForm.submit();
                } else {
                    location.reload();
                }
            });
        }
    });

    // Form validation
    profileForm?.addEventListener('submit', function(e) {
        const email = document.querySelector('input[name="email"]');
        const name = document.querySelector('input[name="name"]');
        let errors = [];
        
        if (!name.value.trim()) {
            errors.push('First name is required');
            name.classList.add('is-invalid');
        } else {
            name.classList.remove('is-invalid');
        }
        
        if (!email.value.trim()) {
            errors.push('Email address is required');
            email.classList.add('is-invalid');
        } else if (!/^\S+@\S+\.\S+$/.test(email.value)) {
            errors.push('Please enter a valid email address');
            email.classList.add('is-invalid');
        } else {
            email.classList.remove('is-invalid');
        }
        
        if (errors.length > 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: errors.join('<br>'),
                confirmButtonColor: '#0d6efd'
            });
        }
    });
    
    // Auto-dismiss alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-success-custom, .alert-danger-custom');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        });
    }, 4000);
});
</script>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection