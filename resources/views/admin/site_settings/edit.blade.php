@extends('admin.dashboard')

@section('content')

<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header text-white">
            <h5 class="mb-0"><i class="fas fa-cog me-2"></i> Site Settings</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('site.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Site Name -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Website Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-globe"></i></span>
                            <input type="text" name="site_name" class="form-control"
                                   value="{{ old('site_name', $setting->site_name) }}">
                        </div>
                    </div>

                    <!-- Start Year -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Service Start Year</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            <input type="number" name="start_year" class="form-control"
                                   value="{{ old('start_year', $setting->start_year) }}"
                                   placeholder="2015">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $setting->email) }}">
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Phone</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $setting->phone) }}">
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            <input type="text" name="address" class="form-control"
                                   value="{{ old('address', $setting->address) }}">
                        </div>
                    </div>

                    <!-- Logo Section (Improved Layout) -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Upload Logo</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-image"></i></span>
                            <input type="file" name="logo" class="form-control" onchange="previewLogo(event)">
                        </div>
                        <small class="text-muted">Allowed formats: PNG, JPG, JPEG, WEBP. Max size: 2MB</small>
                    </div>

                    <div class="col-md-6 text-center">
                        <label class="form-label fw-bold d-block">Current Logo</label>
                        <div class="border rounded p-3 bg-light">
                            @if($setting->logo && file_exists(public_path($setting->logo)))
                                <img id="logoPreview"
                                     src="{{ asset($setting->logo) }}"
                                     class="img-fluid rounded shadow"
                                     style="max-height:120px;">
                            @else
                                <img id="logoPreview" style="display:none; max-height:120px;">
                                <div class="text-muted">No logo uploaded</div>
                            @endif
                        </div>
                    </div>

                    <!-- Social Media Section -->
                    <div class="col-12 mt-3">
                        <h6 class="border-bottom pb-2 mb-3"><i class="fas fa-share-alt me-2"></i>Social Media Links</h6>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">
                            <i class="fab fa-facebook text-primary me-1"></i> Facebook
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fab fa-facebook"></i></span>
                            <input type="text" name="facebook" class="form-control"
                                   value="{{ old('facebook', $setting->facebook) }}"
                                   placeholder="https://facebook.com/yourpage">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">
                            <i class="fab fa-twitter text-info me-1"></i> Twitter
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fab fa-twitter"></i></span>
                            <input type="text" name="twitter" class="form-control"
                                   value="{{ old('twitter', $setting->twitter) }}"
                                   placeholder="https://twitter.com/yourprofile">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">
                            <i class="fab fa-instagram text-danger me-1"></i> Instagram
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fab fa-instagram"></i></span>
                            <input type="text" name="instagram" class="form-control"
                                   value="{{ old('instagram', $setting->instagram) }}"
                                   placeholder="https://instagram.com/yourprofile">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">
                            <i class="fab fa-whatsapp text-success me-1"></i> WhatsApp
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                            <input type="text" name="whatsapp" class="form-control"
                                   value="{{ old('whatsapp', $setting->whatsapp) }}"
                                   placeholder="https://wa.me/yournumber">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">
                            <i class="fab fa-linkedin text-primary me-1"></i> LinkedIn
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fab fa-linkedin"></i></span>
                            <input type="text" name="linkedin" class="form-control"
                                   value="{{ old('linkedin', $setting->linkedin) }}"
                                   placeholder="https://linkedin.com/company/yourpage">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">
                            <i class="fab fa-youtube text-danger me-1"></i> YouTube
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fab fa-youtube"></i></span>
                            <input type="text" name="youtube" class="form-control"
                                   value="{{ old('youtube', $setting->youtube) }}"
                                   placeholder="https://youtube.com/c/yourchannel">
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="col-12 mt-3">
                        <h6 class="border-bottom pb-2 mb-3"><i class="fas fa-edit me-2"></i>Footer Settings</h6>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Footer Description</label>
                        <textarea name="footer_description" class="form-control" rows="3" placeholder="Enter footer description...">{{ old('footer_description', $setting->footer_description) }}</textarea>
                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-success px-4">
                        <i class="fas fa-save me-1"></i> Update Settings
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary px-4">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function previewLogo(event) {
    let reader = new FileReader();
    reader.onload = function(){
        let output = document.getElementById('logoPreview');
        output.src = reader.result;
        output.style.display = 'block';
        output.parentElement.querySelector('.text-muted')?.remove();
    };
    if(event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

// Success message
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '{{ session('success') }}',
    timer: 3000,
    showConfirmButton: false,
    background: '#fff',
    iconColor: '#28a745'
});
@endif

// Validation Errors
@if ($errors->any())
Swal.fire({
    icon: 'error',
    title: 'Validation Error',
    html: `{!! implode('<br>', $errors->all()) !!}`,
    confirmButtonColor: '#dc3545'
});
@endif
</script>

<style>
    .card {
        border-radius: 10px;
        border: none;
    }
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    .form-label {
        margin-bottom: 0.5rem;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .input-group-text {
        background-color: #f8f9fa;
    }
    .btn {
        border-radius: 5px;
        font-weight: 500;
    }
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }
</style>

@endsection