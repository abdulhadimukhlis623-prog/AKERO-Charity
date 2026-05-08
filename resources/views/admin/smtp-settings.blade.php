{{-- resources/views/admin/smtp-settings.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-envelope me-2"></i> Email Configuration
                </h1>
                <p class="page-subtitle">Configure your SMTP settings for sending emails</p>
            </div>
            <button type="button" class="btn-secondary-custom" id="testEmailBtn" data-bs-toggle="modal" data-bs-target="#testEmailModal">
                <i class="fas fa-paper-plane"></i>
                <span>Send Test Email</span>
            </button>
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

    <!-- Main Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-cog"></i>
            </div>
            <div class="header-title">
                <h3>SMTP Server Settings</h3>
                <p>Configure your email sending server credentials</p>
            </div>
            <div class="header-right">
                <span class="required-badge"><i class="fas fa-asterisk"></i> Required fields</span>
            </div>
        </div>
        
        <div class="form-card-body">
            <form action="{{ route('admin.admin.smtp-settings.update') }}" method="POST" id="smtpForm">
                @csrf
                @method('PUT')
                
                <div class="row g-5">
                    <!-- LEFT COLUMN - Main Content -->
                    <div class="col-lg-8">
                        <!-- Mailer Type -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-server"></i> Mail Driver <span class="text-danger">*</span>
                            </label>
                            <select name="mailer" id="mailer" class="form-control @error('mailer') is-invalid @enderror" required>
                                <option value="smtp" {{ old('mailer', $smtpSetting->mailer ?? 'smtp') == 'smtp' ? 'selected' : '' }}>SMTP (Recommended)</option>
                                <option value="sendmail" {{ old('mailer', $smtpSetting->mailer ?? '') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="mailgun" {{ old('mailer', $smtpSetting->mailer ?? '') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                <option value="ses" {{ old('mailer', $smtpSetting->mailer ?? '') == 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                <option value="postmark" {{ old('mailer', $smtpSetting->mailer ?? '') == 'postmark' ? 'selected' : '' }}>Postmark</option>
                            </select>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i> Choose your preferred email sending service
                            </div>
                            @error('mailer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- SMTP Settings (visible only when SMTP is selected) -->
                        <div id="smtpFields">
                            <div class="form-group mt-4">
                                <label class="form-label">
                                    <i class="fas fa-network-wired"></i> SMTP Host <span class="text-danger">*</span>
                                </label>
                                <div class="input-wrapper">
                                    <input type="text" name="host" 
                                           class="form-control @error('host') is-invalid @enderror" 
                                           value="{{ old('host', $smtpSetting->host ?? 'smtp.gmail.com') }}" 
                                           placeholder="e.g., smtp.gmail.com, mail.yourdomain.com">
                                </div>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i> Your SMTP server address
                                </div>
                                @error('host')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mt-4">
                                <label class="form-label">
                                    <i class="fas fa-plug"></i> SMTP Port <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="port" 
                                       class="form-control @error('port') is-invalid @enderror" 
                                       value="{{ old('port', $smtpSetting->port ?? '587') }}" 
                                       placeholder="587, 465, or 25">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i> Common ports: 587 (TLS), 465 (SSL), 25 (unencrypted)
                                </div>
                                @error('port')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mt-4">
                                <label class="form-label">
                                    <i class="fas fa-lock"></i> Encryption <span class="text-danger">*</span>
                                </label>
                                <select name="encryption" class="form-control @error('encryption') is-invalid @enderror">
                                    <option value="tls" {{ old('encryption', $smtpSetting->encryption ?? 'tls') == 'tls' ? 'selected' : '' }}>TLS (Recommended)</option>
                                    <option value="ssl" {{ old('encryption', $smtpSetting->encryption ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                    <option value="null" {{ old('encryption', $smtpSetting->encryption ?? '') == 'null' ? 'selected' : '' }}>None</option>
                                </select>
                                <div class="form-hint">
                                    <i class="fas fa-shield-alt"></i> Security protocol for email transmission
                                </div>
                                @error('encryption')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mt-4">
                                <label class="form-label">
                                    <i class="fas fa-user"></i> Username
                                </label>
                                <input type="text" name="username" 
                                       class="form-control @error('username') is-invalid @enderror" 
                                       value="{{ old('username', $smtpSetting->username ?? '') }}" 
                                       placeholder="your-email@gmail.com or username">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i> Your SMTP authentication username
                                </div>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mt-4">
                                <label class="form-label">
                                    <i class="fas fa-key"></i> Password
                                </label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="Enter your SMTP password or app password">
                                    <button type="button" class="btn-toggle-password" onclick="togglePassword()">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i> For Gmail, use an <strong>App Password</strong> (not your regular password)
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN - Sidebar Settings -->
                    <div class="col-lg-4">
                        <!-- Sender Information Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-paper-plane"></i>
                                <span>Sender Information</span>
                            </div>
                            <div class="info-card-body">
                                <div class="form-group">
                                    <label class="form-label">From Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="from_address" 
                                           class="form-control @error('from_address') is-invalid @enderror" 
                                           value="{{ old('from_address', $smtpSetting->from_address ?? '') }}" 
                                           placeholder="noreply@yourdomain.com" required>
                                    <div class="form-hint">
                                        <i class="fas fa-envelope"></i> Emails will be sent from this address
                                    </div>
                                    @error('from_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label class="form-label">From Name <span class="text-danger">*</span></label>
                                    <input type="text" name="from_name" 
                                           class="form-control @error('from_name') is-invalid @enderror" 
                                           value="{{ old('from_name', $smtpSetting->from_name ?? config('app.name')) }}" 
                                           placeholder="Your App Name" required>
                                    <div class="form-hint">
                                        <i class="fas fa-signature"></i> Display name for outgoing emails
                                    </div>
                                    @error('from_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Configuration Status Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-chart-line"></i>
                                <span>Configuration Status</span>
                            </div>
                            <div class="info-card-body">
                                <div class="status-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Current Driver: <strong>{{ strtoupper(old('mailer', $smtpSetting->mailer ?? 'Not Set')) }}</strong></span>
                                </div>
                                <div class="status-item mt-2">
                                    <i class="fas fa-globe"></i>
                                    <span>Host: <strong>{{ old('host', $smtpSetting->host ?? 'Not Configured') }}</strong></span>
                                </div>
                                <div class="status-item mt-2">
                                    <i class="fas fa-flag-checkered"></i>
                                    <span>Status: 
                                        @if($smtpSetting && $smtpSetting->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @elseif($smtpSetting)
                                            <span class="badge bg-danger">Inactive</span>
                                        @else
                                            <span class="badge bg-warning">Not Configured</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Email Service Providers Card -->
                        <div class="info-card mb-4">
                            <div class="info-card-header">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Popular Email Services</span>
                            </div>
                            <div class="info-card-body">
                                <div class="service-item" onclick="setGmailConfig()">
                                    <i class="fab fa-google text-danger"></i>
                                    <div>
                                        <strong>Gmail</strong>
                                        <small>smtp.gmail.com:587 (TLS)</small>
                                    </div>
                                </div>
                                <div class="service-item" onclick="setOutlookConfig()">
                                    <i class="fab fa-microsoft text-primary"></i>
                                    <div>
                                        <strong>Outlook/Hotmail</strong>
                                        <small>smtp-mail.outlook.com:587 (TLS)</small>
                                    </div>
                                </div>
                                <div class="service-item" onclick="setSendgridConfig()">
                                    <i class="fas fa-cloud text-info"></i>
                                    <div>
                                        <strong>SendGrid</strong>
                                        <small>smtp.sendgrid.net:587 (TLS)</small>
                                    </div>
                                </div>
                                <div class="service-item" onclick="setMailgunConfig()">
                                    <i class="fas fa-bullseye text-warning"></i>
                                    <div>
                                        <strong>Mailgun</strong>
                                        <small>smtp.mailgun.org:587 (TLS)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Security Tips Card -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <i class="fas fa-shield-alt"></i>
                                <span>Security Tips</span>
                            </div>
                            <div class="info-card-body">
                                <ul class="security-tips">
                                    <li><i class="fas fa-check-circle text-success"></i> Use App Passwords for Gmail</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Enable 2FA on your email account</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Never share your credentials</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Use environment variables in production</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-card-footer">
                    <button type="button" class="btn-cancel" id="resetBtn">
                        <i class="fas fa-undo-alt"></i> Reset Form
                    </button>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save"></i> Save Configuration
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Test Email Modal -->
<div class="modal fade" id="testEmailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-paper-plane"></i> Send Test Email
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Recipient Email Address</label>
                    <input type="email" id="testEmail" class="form-control" placeholder="admin@example.com">
                    <div class="form-hint mt-2">
                        <i class="fas fa-info-circle"></i> A test email will be sent to this address
                    </div>
                </div>
                <div id="testResult" class="mt-3" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-submit" id="sendTestBtn">
                    <i class="fas fa-paper-plane"></i> Send Test
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Additional styles for SMTP page */
.input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.btn-toggle-password {
    position: absolute;
    right: 12px;
    background: none;
    border: none;
    cursor: pointer;
    color: #94a3b8;
    z-index: 10;
    padding: 8px;
}

.btn-toggle-password:hover {
    color: #0d6efd;
}

.service-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #eef2f6;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.service-item:hover {
    background: #f8fafc;
    border-color: #0d6efd;
    transform: translateX(5px);
}

.service-item i {
    font-size: 1.2rem;
    width: 30px;
}

.service-item div {
    flex: 1;
}

.service-item small {
    display: block;
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 2px;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #eef2f6;
}

.status-item:last-child {
    border-bottom: none;
}

.status-item i {
    width: 20px;
    font-size: 0.9rem;
}

.security-tips {
    list-style: none;
    padding: 0;
    margin: 0;
}

.security-tips li {
    padding: 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
}

.security-tips li i {
    font-size: 0.8rem;
}

.badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.badge.bg-success {
    background: #d1fae5;
    color: #065f46;
}

.badge.bg-danger {
    background: #fee2e2;
    color: #991b1b;
}

.badge.bg-warning {
    background: #fed7aa;
    color: #92400e;
}

/* Modal styles */
.modal-content {
    border-radius: 20px;
    border: none;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.modal-header {
    padding: 20px 25px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
    border-radius: 20px 20px 0 0;
}

.modal-header .btn-close {
    filter: brightness(0) invert(1);
}

.modal-body {
    padding: 25px;
}

.modal-footer {
    padding: 20px 25px;
    border-top: 1px solid #eef2f6;
    gap: 10px;
}

/* Responsive */
@media (max-width: 768px) {
    .service-item {
        padding: 8px;
    }
    
    .service-item i {
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .modal-body {
        padding: 20px;
    }
    
    .security-tips li {
        font-size: 0.75rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Toggle SMTP fields based on mailer selection
    function toggleSmtpFields() {
        const mailer = $('#mailer').val();
        if (mailer === 'smtp') {
            $('#smtpFields').slideDown();
        } else {
            $('#smtpFields').slideUp();
        }
    }
    
    $('#mailer').change(toggleSmtpFields);
    toggleSmtpFields();
    
    // Test email functionality
    $('#sendTestBtn').click(function() {
        const testEmail = $('#testEmail').val();
        
        if (!testEmail) {
            Swal.fire('Error', 'Please enter a valid email address', 'error');
            return;
        }
        
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(testEmail)) {
            Swal.fire('Error', 'Please enter a valid email address format', 'error');
            return;
        }
        
        const submitBtn = $(this);
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');
        
        $.ajax({
            url: '{{ route("admin.admin.smtp-settings.test") }}',
            type: 'POST',
            data: {
                test_email: testEmail,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire('Success!', response.message, 'success');
                    $('#testEmailModal').modal('hide');
                    $('#testEmail').val('');
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function(xhr) {
                let errorMsg = 'Failed to send test email';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire('Error!', errorMsg, 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Send Test');
            }
        });
    });
    
    // Reset form
    $('#resetBtn').click(function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Reset Form?',
            text: 'This will revert all changes!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, reset',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('smtpForm').reset();
                toggleSmtpFields();
                Swal.fire('Reset!', 'Form has been reset to original values.', 'success');
            }
        });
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
    
    // Form validation before submit
    $('#smtpForm').submit(function(e) {
        const mailer = $('#mailer').val();
        
        if (mailer === 'smtp') {
            const host = $('input[name="host"]').val();
            const port = $('input[name="port"]').val();
            const fromAddress = $('input[name="from_address"]').val();
            const fromName = $('input[name="from_name"]').val();
            
            if (!host) {
                e.preventDefault();
                Swal.fire('Validation Error', 'SMTP Host is required', 'error');
                return false;
            }
            
            if (!port) {
                e.preventDefault();
                Swal.fire('Validation Error', 'SMTP Port is required', 'error');
                return false;
            }
        }
        
        if (!$('input[name="from_address"]').val()) {
            e.preventDefault();
            Swal.fire('Validation Error', 'From Email Address is required', 'error');
            return false;
        }
        
        if (!$('input[name="from_name"]').val()) {
            e.preventDefault();
            Swal.fire('Validation Error', 'From Name is required', 'error');
            return false;
        }
    });
});

// Password toggle function
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.querySelector('.btn-toggle-password i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.classList.remove('fa-eye');
        toggleBtn.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleBtn.classList.remove('fa-eye-slash');
        toggleBtn.classList.add('fa-eye');
    }
}

// Preset configurations for popular email services
function setGmailConfig() {
    $('input[name="host"]').val('smtp.gmail.com');
    $('input[name="port"]').val('587');
    $('select[name="encryption"]').val('tls');
    Swal.fire('Gmail Config Loaded', 'Fill in your Gmail username and app password', 'info');
}

function setOutlookConfig() {
    $('input[name="host"]').val('smtp-mail.outlook.com');
    $('input[name="port"]').val('587');
    $('select[name="encryption"]').val('tls');
    Swal.fire('Outlook Config Loaded', 'Fill in your Outlook email and password', 'info');
}

function setSendgridConfig() {
    $('input[name="host"]').val('smtp.sendgrid.net');
    $('input[name="port"]').val('587');
    $('select[name="encryption"]').val('tls');
    Swal.fire('SendGrid Config Loaded', 'Fill in "apikey" as username and your actual API key as password', 'info');
}

function setMailgunConfig() {
    $('input[name="host"]').val('smtp.mailgun.org');
    $('input[name="port"]').val('587');
    $('select[name="encryption"]').val('tls');
    Swal.fire('Mailgun Config Loaded', 'Fill in your Mailgun SMTP credentials', 'info');
}
</script>
@endsection