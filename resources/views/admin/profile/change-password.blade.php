{{-- resources/views/admin/profile/change-password.blade.php --}}

@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Change Password</h1>
                <p class="page-subtitle">Update your account password for better security</p>
            </div>
            <a href="{{ route('admin.profile.index') }}" class="btn-secondary-custom">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Profile</span>
            </a>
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

    @if(session('error'))
        <div class="alert alert-danger-custom mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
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

    <!-- Full Width Form -->
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-lock"></i>
            </div>
            <div class="header-title">
                <h3>Change Your Password</h3>
                <p>Ensure your account is secure with a strong password</p>
            </div>
        </div>

        <div class="form-card-body">
            <!-- Password Strength Indicator -->
            <div class="password-strength-section mb-4">
                <div class="strength-title">
                    <i class="fas fa-shield-alt"></i>
                    <span>Password Requirements</span>
                </div>
                <div class="strength-requirements">
                    <div class="requirement-item" id="req-length">
                        <i class="fas fa-circle"></i>
                        <span>At least 8 characters</span>
                    </div>
                    <div class="requirement-item" id="req-uppercase">
                        <i class="fas fa-circle"></i>
                        <span>At least one uppercase letter (A-Z)</span>
                    </div>
                    <div class="requirement-item" id="req-lowercase">
                        <i class="fas fa-circle"></i>
                        <span>At least one lowercase letter (a-z)</span>
                    </div>
                    <div class="requirement-item" id="req-number">
                        <i class="fas fa-circle"></i>
                        <span>At least one number (0-9)</span>
                    </div>
                    <div class="requirement-item" id="req-symbol">
                        <i class="fas fa-circle"></i>
                        <span>At least one special character (@$!%*#?&)</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.change-password.update') }}" method="POST" id="changePasswordForm">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Current Password - Full Width -->
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-key"></i> Current Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group-custom">
                                <input type="password" 
                                       name="current_password" 
                                       id="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror" 
                                       placeholder="Enter your current password"
                                       value="{{ old('current_password') }}"
                                       required>
                                <button type="button" class="toggle-password" data-target="current_password">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i> Please enter your current password to verify your identity
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- New Password - Full Width -->
                    <div class="col-12">
                        <div class="form-group mt-4">
                            <label class="form-label">
                                <i class="fas fa-lock"></i> New Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group-custom">
                                <input type="password" 
                                       name="new_password" 
                                       id="new_password"
                                       class="form-control @error('new_password') is-invalid @enderror" 
                                       placeholder="Enter new password"
                                       value="{{ old('new_password') }}"
                                       required>
                                <button type="button" class="toggle-password" data-target="new_password">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                            </div>
                            <div class="password-strength-bar mt-2">
                                <div class="strength-meter" id="strengthMeter"></div>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-shield-alt"></i> Use a strong password that you don't use elsewhere
                            </div>
                            @error('new_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Confirm New Password - Full Width -->
                    <div class="col-12">
                        <div class="form-group mt-4">
                            <label class="form-label">
                                <i class="fas fa-check-circle"></i> Confirm New Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group-custom">
                                <input type="password" 
                                       name="new_password_confirmation" 
                                       id="new_password_confirmation"
                                       class="form-control @error('new_password_confirmation') is-invalid @enderror" 
                                       placeholder="Confirm new password"
                                       value="{{ old('new_password_confirmation') }}"
                                       required>
                                <button type="button" class="toggle-password" data-target="new_password_confirmation">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                            </div>
                            <div class="password-match-status" id="matchStatus"></div>
                            @error('new_password_confirmation')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Security Tips - Full Width -->
                    <div class="col-12">
                        <div class="security-tips mt-4">
                            <div class="tips-header">
                                <i class="fas fa-lightbulb"></i>
                                <span>Security Tips</span>
                            </div>
                            <div class="tips-list">
                                <div class="tip-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Never share your password with anyone</span>
                                </div>
                                <div class="tip-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Use a unique password for this account</span>
                                </div>
                                <div class="tip-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Enable two-factor authentication if available</span>
                                </div>
                                <div class="tip-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Change your password regularly (every 3-6 months)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-card-footer">
                    <button type="button" class="btn-cancel" id="resetBtn">
                        <i class="fas fa-undo-alt"></i> Reset
                    </button>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save"></i> Change Password
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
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

/* Form Card - Full Width */
.form-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    width: 100%;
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

.form-card-body {
    padding: 35px;
}

.form-card-footer {
    padding: 20px 35px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    flex-wrap: wrap;
}

/* Form Groups */
.form-group {
    margin-bottom: 0;
}

.form-label {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 10px;
    color: #0f172a;
    display: block;
}

.form-label i {
    margin-right: 8px;
    color: #0d6efd;
}

/* Custom Input Group */
.input-group-custom {
    position: relative;
    width: 100%;
}

.input-group-custom .form-control {
    width: 100%;
    padding: 14px 50px 14px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    background: white;
}

.input-group-custom .form-control:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.input-group-custom .form-control.is-invalid {
    border-color: #dc3545;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    cursor: pointer;
    color: #94a3b8;
    font-size: 1rem;
    transition: all 0.3s ease;
    padding: 5px;
}

.toggle-password:hover {
    color: #0d6efd;
}

/* Password Strength */
.password-strength-section {
    background: #f8fafc;
    border-radius: 16px;
    padding: 15px 20px;
    border: 1px solid #eef2f6;
}

.strength-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    color: #0f172a;
    margin-bottom: 12px;
}

.strength-title i {
    color: #0d6efd;
}

.strength-requirements {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 12px;
}

.requirement-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    color: #64748b;
    transition: all 0.3s ease;
}

.requirement-item i {
    font-size: 0.5rem;
    color: #cbd5e1;
}

.requirement-item.valid {
    color: #198754;
}

.requirement-item.valid i {
    color: #198754;
}

.password-strength-bar {
    height: 6px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.strength-meter {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 10px;
}

.strength-meter.weak {
    width: 25%;
    background: #dc3545;
}

.strength-meter.medium {
    width: 50%;
    background: #ffc107;
}

.strength-meter.strong {
    width: 75%;
    background: #198754;
}

.strength-meter.very-strong {
    width: 100%;
    background: #0d6efd;
}

.password-match-status {
    font-size: 0.75rem;
    margin-top: 8px;
}

.match-status-valid {
    color: #198754;
}

.match-status-invalid {
    color: #dc3545;
}

/* Security Tips */
.security-tips {
    background: #fefce8;
    border-radius: 16px;
    padding: 15px 20px;
    border-left: 4px solid #f59e0b;
}

.tips-header {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    color: #92400e;
    margin-bottom: 12px;
}

.tips-header i {
    font-size: 1rem;
}

.tips-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.tip-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.8rem;
    color: #78350f;
}

.tip-item i {
    font-size: 0.75rem;
}

.form-hint {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 6px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.form-hint i {
    font-size: 0.65rem;
}

.invalid-feedback {
    font-size: 0.75rem;
    color: #dc3545;
    margin-top: 5px;
    display: block;
}

/* Action Buttons */
.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-cancel:hover {
    background: #e2e8f0;
    color: #475569;
    transform: translateX(-2px);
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

.btn-submit:disabled {
    opacity: 0.7;
    transform: none;
    cursor: not-allowed;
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

/* Responsive Styles */
@media (max-width: 1200px) {
    .form-card-body {
        padding: 30px;
    }
    
    .strength-requirements {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    }
}

@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .form-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .form-card-body {
        padding: 25px;
    }
    
    .form-card-footer {
        padding: 20px 25px;
    }
    
    .strength-requirements {
        grid-template-columns: 1fr;
        gap: 8px;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .page-title {
        font-size: 1.3rem;
    }
    
    .page-subtitle {
        font-size: 0.75rem;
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
    
    .header-title p {
        font-size: 0.7rem;
    }
    
    .form-card-body {
        padding: 20px;
    }
    
    .form-card-footer {
        flex-direction: column;
        padding: 20px;
    }
    
    .btn-cancel, .btn-submit {
        width: 100%;
        justify-content: center;
    }
    
    .input-group-custom .form-control {
        padding: 12px 45px 12px 14px;
        font-size: 0.85rem;
    }
    
    .password-strength-section {
        padding: 12px 15px;
    }
    
    .strength-title {
        font-size: 0.8rem;
    }
    
    .requirement-item {
        font-size: 0.7rem;
    }
    
    .security-tips {
        padding: 12px 15px;
    }
    
    .tip-item {
        font-size: 0.7rem;
    }
    
    .tips-header {
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    .container-fluid {
        padding-left: 15px;
        padding-right: 15px;
    }
    
    .backend-header {
        padding: 15px;
    }
    
    .page-title {
        font-size: 1.2rem;
    }
    
    .btn-secondary-custom {
        padding: 8px 16px;
        font-size: 0.8rem;
    }
    
    .form-card-body {
        padding: 15px;
    }
    
    .form-group {
        margin-bottom: 0;
    }
    
    .form-label {
        font-size: 0.8rem;
        margin-bottom: 6px;
    }
    
    .input-group-custom .form-control {
        padding: 10px 40px 10px 12px;
        font-size: 0.8rem;
    }
    
    .toggle-password {
        right: 12px;
    }
    
    .btn-cancel, .btn-submit {
        padding: 10px 20px;
        font-size: 0.85rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('changePasswordForm');
    const currentPassword = document.getElementById('current_password');
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('new_password_confirmation');
    const submitBtn = document.getElementById('submitBtn');
    
    // Toggle password visibility
    const toggleButtons = document.querySelectorAll('.toggle-password');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    });
    
    // Password strength checker
    function checkPasswordStrength(password) {
        let strength = 0;
        
        // Length check
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;
        
        // Uppercase check
        if (/[A-Z]/.test(password)) strength++;
        
        // Lowercase check
        if (/[a-z]/.test(password)) strength++;
        
        // Number check
        if (/[0-9]/.test(password)) strength++;
        
        // Symbol check
        if (/[@$!%*#?&]/.test(password)) strength++;
        
        // Return strength level
        if (strength <= 2) return 'weak';
        if (strength <= 4) return 'medium';
        if (strength <= 6) return 'strong';
        return 'very-strong';
    }
    
    // Update password requirements
    function updateRequirements(password) {
        const requirements = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            symbol: /[@$!%*#?&]/.test(password)
        };
        
        // Update requirement items
        const reqLength = document.getElementById('req-length');
        const reqUppercase = document.getElementById('req-uppercase');
        const reqLowercase = document.getElementById('req-lowercase');
        const reqNumber = document.getElementById('req-number');
        const reqSymbol = document.getElementById('req-symbol');
        
        if (reqLength) reqLength.classList.toggle('valid', requirements.length);
        if (reqUppercase) reqUppercase.classList.toggle('valid', requirements.uppercase);
        if (reqLowercase) reqLowercase.classList.toggle('valid', requirements.lowercase);
        if (reqNumber) reqNumber.classList.toggle('valid', requirements.number);
        if (reqSymbol) reqSymbol.classList.toggle('valid', requirements.symbol);
        
        // Update strength meter
        const strengthMeter = document.getElementById('strengthMeter');
        const strengthLevel = checkPasswordStrength(password);
        
        if (strengthMeter) {
            strengthMeter.className = 'strength-meter';
            if (password.length > 0) {
                strengthMeter.classList.add(strengthLevel);
            }
        }
        
        return requirements;
    }
    
    // Check password match
    function checkPasswordMatch() {
        const matchStatus = document.getElementById('matchStatus');
        
        if (!matchStatus) return;
        
        if (newPassword.value.length > 0 && confirmPassword.value.length > 0) {
            if (newPassword.value === confirmPassword.value) {
                matchStatus.innerHTML = '<i class="fas fa-check-circle"></i> Passwords match!';
                matchStatus.className = 'password-match-status match-status-valid';
                return true;
            } else {
                matchStatus.innerHTML = '<i class="fas fa-times-circle"></i> Passwords do not match!';
                matchStatus.className = 'password-match-status match-status-invalid';
                return false;
            }
        } else if (confirmPassword.value.length > 0) {
            matchStatus.innerHTML = '<i class="fas fa-times-circle"></i> Please enter new password first';
            matchStatus.className = 'password-match-status match-status-invalid';
            return false;
        } else {
            matchStatus.innerHTML = '';
            return false;
        }
    }
    
    // Real-time validation
    if (newPassword) {
        newPassword.addEventListener('input', function() {
            updateRequirements(this.value);
            if (confirmPassword.value.length > 0) {
                checkPasswordMatch();
            }
        });
    }
    
    if (confirmPassword) {
        confirmPassword.addEventListener('input', function() {
            checkPasswordMatch();
        });
    }
    
    // Form validation
    if (form) {
        form.addEventListener('submit', function(e) {
            // Don't prevent default here - let the browser submit normally
            // The server-side validation will handle errors
            
            // Show loading state on button
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Changing Password...';
            }
        });
    }
    
    // Reset button
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            Swal.fire({
                title: 'Reset Form?',
                text: 'This will clear all entered data!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, reset',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    if (form) form.reset();
                    // Reset requirement items
                    document.querySelectorAll('.requirement-item').forEach(item => {
                        item.classList.remove('valid');
                    });
                    const strengthMeter = document.getElementById('strengthMeter');
                    if (strengthMeter) strengthMeter.className = 'strength-meter';
                    const matchStatus = document.getElementById('matchStatus');
                    if (matchStatus) matchStatus.innerHTML = '';
                }
            });
        });
    }
    
    // Auto-dismiss alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-success-custom, .alert-danger-custom');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                if (alert && alert.remove) alert.remove();
            }, 300);
        });
    }, 4000);
});
</script>

@endsection