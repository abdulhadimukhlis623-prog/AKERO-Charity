@extends('admin.dashboard')

@section('content')

<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Site Settings</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('site.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Site Name -->
                    <div class="col-md-6">
                        <label class="form-label">Website Name</label>
                        <input type="text" name="site_name" class="form-control"
                               value="{{ old('site_name', $setting->site_name) }}">
                    </div>

                    <!-- Start Year -->
                    <div class="col-md-6">
                        <label class="form-label">Service Start Year</label>
                        <input type="number" name="start_year" class="form-control"
                               value="{{ old('start_year', $setting->start_year) }}"
                               placeholder="2015">
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $setting->email) }}">
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $setting->phone) }}">
                    </div>

                    <!-- Address -->
                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control"
                               value="{{ old('address', $setting->address) }}">
                    </div>

                    <!-- Logo Section (Improved Layout) -->
                    <div class="col-md-6">
                        <label class="form-label">Upload Logo</label>
                        <input type="file" name="logo" class="form-control" onchange="previewLogo(event)">
                    </div>

                    <div class="col-md-6 text-center">
                        <label class="form-label d-block">Current Logo</label>

                        @if($setting->logo)
                            <img id="logoPreview"
                                 src="{{ asset($setting->logo) }}"
                                 class="img-fluid rounded shadow"
                                 style="max-height:120px;">
                        @else
                            <img id="logoPreview"
                                 style="display:none; max-height:120px;">
                        @endif
                    </div>

                    <!-- Social Media -->
                    <div class="col-md-4">
                        <label class="form-label">Facebook</label>
                        <input type="text" name="facebook" class="form-control"
                               value="{{ old('facebook', $setting->facebook) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Twitter</label>
                        <input type="text" name="twitter" class="form-control"
                               value="{{ old('twitter', $setting->twitter) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control"
                               value="{{ old('whatsapp', $setting->whatsapp) }}">
                    </div>

                    <!-- Footer -->
                    <div class="col-12">
                        <label class="form-label">Footer Description</label>
                        <textarea name="footer_description" class="form-control" rows="3">
                            {{ old('footer_description', $setting->footer_description) }}
                        </textarea>
                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-success px-4">Update Settings</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
function previewLogo(event) {
    let reader = new FileReader();
    reader.onload = function(){
        let output = document.getElementById('logoPreview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Success --}}
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

{{-- Validation Errors --}}
@if ($errors->any())
<script>
Swal.fire({
    icon: 'error',
    title: 'Validation Error',
    html: `{!! implode('<br>', $errors->all()) !!}`
});
</script>
@endif

<script>
function previewLogo(event) {
    let reader = new FileReader();
    reader.onload = function(){
        let output = document.getElementById('logoPreview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection