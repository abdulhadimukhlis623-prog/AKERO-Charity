@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">



<div class="row">
<div class="col-12">
    

<div class="card shadow-lg border-0 rounded-4">
<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center ml-4">
    <h3 class="fw-bold text-primary mb-0">
        <i class="fas fa-university me-2"></i> Donor Bank Settings
    </h3>
</div>
<div class="card-body p-5">

<form id="settingForm" action="{{ route('donation.settings.update') }}" method="POST">
@csrf
@method('PUT')

<div class="row g-4">

<!-- Bank Name -->
<div class="col-lg-6 col-md-12">
<label class="form-label fw-semibold">Bank Name *</label>
<input type="text" name="bank_name" id="bank_name"
class="form-control form-control-lg"
value="{{ old('bank_name',$setting->bank_name ?? '') }}"
placeholder="Example: Azizi Bank">
</div>

<!-- Account Name -->
<div class="col-lg-6 col-md-12">
<label class="form-label fw-semibold">Account Name *</label>
<input type="text" name="account_name" id="account_name"
class="form-control form-control-lg"
value="{{ old('account_name',$setting->account_name ?? '') }}"
placeholder="Account Holder Name">
</div>

<!-- Account Number -->
<div class="col-lg-6 col-md-12">
<label class="form-label fw-semibold">Account Number *</label>
<input type="text" name="account_number" id="account_number"
class="form-control form-control-lg"
value="{{ old('account_number',$setting->account_number ?? '') }}"
placeholder="123456789">
</div>

<!-- SWIFT -->
<div class="col-lg-6 col-md-12">
<label class="form-label fw-semibold">SWIFT Code</label>
<input type="text" name="swift_code" id="swift_code"
class="form-control form-control-lg"
value="{{ old('swift_code',$setting->swift_code ?? '') }}"
placeholder="Optional">
</div>

<!-- Currency -->
<div class="col-lg-6 col-md-12">
<label class="form-label fw-semibold">Currency *</label>
<input type="text" name="account_currency" id="account_currency"
class="form-control form-control-lg"
value="{{ old('account_currency',$setting->account_currency ?? '') }}"
placeholder="USD / AFN">
</div>

<!-- Description -->
<div class="col-12">
<label class="form-label fw-semibold">Description</label>
<textarea name="description" id="description"
class="form-control form-control-lg"
rows="4"
placeholder="Additional details...">{{ old('description',$setting->description ?? '') }}</textarea>
</div>

</div>

<!-- BUTTON -->
<div class="d-flex justify-content-end mt-5">
<button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm">
<i class="fas fa-save me-2"></i> Update Settings
</button>
</div>

</form>

</div>

</div>

</div>
</div>

</div>

{{-- SWEET ALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('settingForm').addEventListener('submit', function(e){

    let bank = document.getElementById('bank_name').value.trim();
    let account = document.getElementById('account_name').value.trim();
    let number = document.getElementById('account_number').value.trim();
    let currency = document.getElementById('account_currency').value.trim();

    if(bank === ''){
        e.preventDefault();
        return showError("Bank Name is required");
    }

    if(account.length < 3){
        e.preventDefault();
        return showError("Account Name must be at least 3 characters");
    }

    if(!/^[0-9]+$/.test(number)){
        e.preventDefault();
        return showError("Account Number must be numeric");
    }

    if(currency === ''){
        e.preventDefault();
        return showError("Currency is required");
    }

});
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '{{ session('success') }}',
    timer: 1500,
    showConfirmButton: false
});
</script>
@endif

<script>
function showError(message){
Swal.fire({
    icon:'error',
    title:'Error',
    text:message
});
}
</script>

@endsection