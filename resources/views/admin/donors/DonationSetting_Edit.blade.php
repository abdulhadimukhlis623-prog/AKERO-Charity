@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Donor Bank Settings</h1>
                <p class="page-subtitle">Manage bank account details for donations</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('donation.index') }}" class="btn-outline-header">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Donation Page</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Settings Card -->
    <div class="settings-card">
        <div class="settings-card-header">
            <div class="header-icon">
                <i class="fas fa-university"></i>
            </div>
            <div class="header-title">
                <h3>Bank Account Information</h3>
                <p>Configure the bank details that will be displayed on the donation page</p>
            </div>
        </div>

        <div class="settings-card-body">
            <form id="settingForm" action="{{ route('donation.settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Bank Name -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-building"></i> Bank Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="bank_name" id="bank_name"
                                class="form-control @error('bank_name') is-invalid @enderror"
                                value="{{ old('bank_name', $setting->bank_name ?? '') }}"
                                placeholder="Enter bank name">
                            <small class="form-hint">Example: Azizi Bank, Afghanistan International Bank</small>
                            @error('bank_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Account Name -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user-circle"></i> Account Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="account_name" id="account_name"
                                class="form-control @error('account_name') is-invalid @enderror"
                                value="{{ old('account_name', $setting->account_name ?? '') }}"
                                placeholder="Enter account holder name">
                            <small class="form-hint">Full name of the account holder</small>
                            @error('account_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Account Number -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-credit-card"></i> Account Number <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="account_number" id="account_number"
                                class="form-control @error('account_number') is-invalid @enderror"
                                value="{{ old('account_number', $setting->account_number ?? '') }}"
                                placeholder="Enter account number">
                            <small class="form-hint">Numeric account number only</small>
                            @error('account_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- SWIFT Code -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-globe"></i> SWIFT Code
                            </label>
                            <input type="text" name="swift_code" id="swift_code"
                                class="form-control @error('swift_code') is-invalid @enderror"
                                value="{{ old('swift_code', $setting->swift_code ?? '') }}"
                                placeholder="Enter SWIFT/BIC code">
                            <small class="form-hint">Required for international transfers (Optional)</small>
                            @error('swift_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Currency -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-money-bill-wave"></i> Currency <span class="text-danger">*</span>
                            </label>
                            <select name="account_currency" id="account_currency" class="form-control @error('account_currency') is-invalid @enderror">
                                <option value="">Select Currency</option>
                                <option value="USD" {{ old('account_currency', $setting->account_currency ?? '') == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                <option value="AFN" {{ old('account_currency', $setting->account_currency ?? '') == 'AFN' ? 'selected' : '' }}>AFN - Afghan Afghani</option>
                                <option value="EUR" {{ old('account_currency', $setting->account_currency ?? '') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                <option value="GBP" {{ old('account_currency', $setting->account_currency ?? '') == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                            </select>
                            <small class="form-hint">Select the currency for this bank account</small>
                            @error('account_currency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-toggle-on"></i> Status
                            </label>
                            <select name="status" id="status" class="form-control">
                                <option value="1" {{ old('status', $setting->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $setting->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <small class="form-hint">Active bank accounts will be shown on the donation page</small>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-info-circle"></i> Description / Instructions
                            </label>
                            <textarea name="description" id="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="4"
                                placeholder="Additional instructions for donors...">{{ old('description', $setting->description ?? '') }}</textarea>
                            <small class="form-hint">Any additional information or instructions for donors (Optional)</small>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Preview Card -->
                <div class="preview-card mt-4">
                    <div class="preview-header">
                        <i class="fas fa-eye"></i>
                        <span>Preview</span>
                        <small>How this will appear on the donation page</small>
                    </div>
                    <div class="preview-body">
                        <div class="preview-item">
                            <span class="preview-label">Bank Name:</span>
                            <span class="preview-value" id="previewBankName">{{ $setting->bank_name ?? 'Bank Name' }}</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Account Name:</span>
                            <span class="preview-value" id="previewAccountName">{{ $setting->account_name ?? 'Account Name' }}</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Account Number:</span>
                            <span class="preview-value" id="previewAccountNumber">{{ $setting->account_number ?? 'Account Number' }}</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">SWIFT Code:</span>
                            <span class="preview-value" id="previewSwiftCode">{{ $setting->swift_code ?? 'Not Provided' }}</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Currency:</span>
                            <span class="preview-value" id="previewCurrency">{{ $setting->account_currency ?? 'USD' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <button type="submit" class="btn-save" id="submitBtn">
                        <i class="fas fa-save"></i>
                        <span>Update Settings</span>
                        <i class="fas fa-arrow-right-short"></i>
                    </button>
                    <a href="{{ route('donation.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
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

.btn-outline-header {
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

.btn-outline-header:hover {
    background: #e2e8f0;
    transform: translateX(-3px);
    color: #0f172a;
}

/* Settings Card */
.settings-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.settings-card-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.8rem;
    color: #ffc107;
}

.header-title h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 5px;
    font-size: 1.5rem;
}

.header-title p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.85rem;
}

.settings-card-body {
    padding: 35px;
}

/* Form Groups */
.form-group {
    margin-bottom: 0;
}

.form-label {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 8px;
    color: #0f172a;
    display: block;
}

.form-label i {
    margin-right: 5px;
    color: #0d6efd;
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
    display: block;
    font-size: 0.7rem;
    color: #dc3545;
    margin-top: 5px;
}

.form-hint {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 5px;
    display: block;
}

/* Preview Card */
.preview-card {
    background: #f8fafc;
    border-radius: 20px;
    overflow: hidden;
    margin-top: 30px;
    border: 1px solid #eef2f6;
}

.preview-header {
    background: #f1f5f9;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.preview-header i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.preview-header span {
    font-weight: 600;
    color: #0f172a;
}

.preview-header small {
    margin-left: auto;
    font-size: 0.7rem;
    color: #94a3b8;
}

.preview-body {
    padding: 20px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 15px;
}

.preview-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    background: white;
    border-radius: 12px;
    border: 1px solid #eef2f6;
}

.preview-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    min-width: 110px;
}

.preview-value {
    font-size: 0.85rem;
    font-weight: 500;
    color: #0f172a;
    word-break: break-word;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.btn-save {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    padding: 12px 32px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.btn-save i:last-child {
    transition: transform 0.3s ease;
}

.btn-save:hover i:last-child {
    transform: translateX(5px);
}

.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    color: #64748b;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #e2e8f0;
    color: #0f172a;
}

/* Live Preview Update Animation */
@keyframes previewFlash {
    0% { background-color: rgba(13, 110, 253, 0.1); }
    100% { background-color: transparent; }
}

.preview-item {
    transition: all 0.2s ease;
}

.preview-item.update {
    animation: previewFlash 0.5s ease;
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .settings-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .settings-card-body {
        padding: 25px;
    }
    
    .preview-body {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .btn-outline-header {
        padding: 8px 18px;
        font-size: 0.85rem;
    }
    
    .header-title h3 {
        font-size: 1.2rem;
    }
    
    .preview-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .preview-label {
        min-width: auto;
    }
    
    .form-actions {
        justify-content: center;
    }
    
    .btn-save, .btn-cancel {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .settings-card-header {
        padding: 20px;
    }
    
    .header-icon {
        width: 50px;
        height: 50px;
    }
    
    .header-icon i {
        font-size: 1.4rem;
    }
    
    .settings-card-body {
        padding: 20px;
    }
}
</style>

<!-- Sweet Alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Live Preview Update
document.addEventListener('DOMContentLoaded', function() {
    const bankNameInput = document.getElementById('bank_name');
    const accountNameInput = document.getElementById('account_name');
    const accountNumberInput = document.getElementById('account_number');
    const swiftCodeInput = document.getElementById('swift_code');
    const currencySelect = document.getElementById('account_currency');

    const previewBankName = document.getElementById('previewBankName');
    const previewAccountName = document.getElementById('previewAccountName');
    const previewAccountNumber = document.getElementById('previewAccountNumber');
    const previewSwiftCode = document.getElementById('previewSwiftCode');
    const previewCurrency = document.getElementById('previewCurrency');

    function updatePreview(input, preview, defaultValue) {
        if (input) {
            input.addEventListener('input', function() {
                let value = this.value.trim();
                if (value === '') {
                    preview.textContent = defaultValue;
                } else {
                    preview.textContent = value;
                }
                preview.parentElement.classList.add('update');
                setTimeout(() => {
                    preview.parentElement.classList.remove('update');
                }, 300);
            });
        }
    }

    updatePreview(bankNameInput, previewBankName, 'Bank Name');
    updatePreview(accountNameInput, previewAccountName, 'Account Name');
    updatePreview(accountNumberInput, previewAccountNumber, 'Account Number');
    updatePreview(swiftCodeInput, previewSwiftCode, 'Not Provided');

    if (currencySelect) {
        currencySelect.addEventListener('change', function() {
            let value = this.value;
            if (value === '') {
                previewCurrency.textContent = 'USD';
            } else {
                previewCurrency.textContent = value;
            }
            previewCurrency.parentElement.classList.add('update');
            setTimeout(() => {
                previewCurrency.parentElement.classList.remove('update');
            }, 300);
        });
    }
});

// Form Submission
document.getElementById('settingForm').addEventListener('submit', function(e){
    let bank = document.getElementById('bank_name').value.trim();
    let account = document.getElementById('account_name').value.trim();
    let number = document.getElementById('account_number').value.trim();
    let currency = document.getElementById('account_currency').value.trim();

    if(bank === ''){
        e.preventDefault();
        showError("Bank Name is required");
        document.getElementById('bank_name').focus();
        return false;
    }

    if(account === ''){
        e.preventDefault();
        showError("Account Name is required");
        document.getElementById('account_name').focus();
        return false;
    }

    if(account.length < 3){
        e.preventDefault();
        showError("Account Name must be at least 3 characters");
        document.getElementById('account_name').focus();
        return false;
    }

    if(number === ''){
        e.preventDefault();
        showError("Account Number is required");
        document.getElementById('account_number').focus();
        return false;
    }

    if(!/^[0-9]+$/.test(number)){
        e.preventDefault();
        showError("Account Number must contain only numbers");
        document.getElementById('account_number').focus();
        return false;
    }

    if(currency === ''){
        e.preventDefault();
        showError("Currency is required");
        document.getElementById('account_currency').focus();
        return false;
    }

    // Show loading state on button
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    submitBtn.disabled = true;
    
    // Re-enable after a delay or on error
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 3000);
});

// Success Message
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false,
    background: 'white',
    customClass: {
        popup: 'rounded-3'
    }
});
@endif

// Error Message
@if(session('error'))
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: '{{ session('error') }}',
    confirmButtonColor: '#0d6efd'
});
@endif

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        text: message,
        confirmButtonColor: '#0d6efd'
    });
}
</script>

@endsection