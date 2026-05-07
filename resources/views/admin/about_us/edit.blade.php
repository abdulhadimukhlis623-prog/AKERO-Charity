@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">About Us Settings</h1>
                <p class="page-subtitle">Manage your organization's about page content</p>
            </div>
        </div>
    </div>

    <!-- About Us Introduction Card -->
    <div class="form-card mb-4">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="header-title">
                <h3>About Us – Introduction</h3>
                <p>Manage the main introduction section of your about page</p>
            </div>
        </div>

        <div class="form-card-body">
            <form action="{{ route('about-us.update') }}" method="POST" enctype="multipart/form-data" id="aboutForm">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="form-group">
                            <label class="form-label">Introduction Title</label>
                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ $about->title }}"
                                   placeholder="Enter introduction title">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="6"
                                      placeholder="Write about your organization">{{ $about->description }}</textarea>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="image-card">
                            <div class="image-card-header">
                                <i class="fas fa-video"></i>
                                <span>Intro Video</span>
                            </div>
                            <div class="image-card-body">
                                <div class="file-upload-area">
                                    <input type="file" name="video" id="videoInput" class="file-input" accept="video/mp4,video/webm">
                                    <label for="videoInput" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Upload Video</span>
                                    </label>
                                    <small class="form-hint">MP4, WEBM up to 50MB</small>
                                </div>

                                @if($about->video)
                                    <div class="video-preview-container mt-3">
                                        <video controls class="video-preview">
                                            <source src="{{ asset('uploads/about/'.$about->video) }}">
                                        </video>
                                        <small class="text-muted d-block mt-1">Current video</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Vision, Mission & Goal Card -->
    <div class="form-card mb-4">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-compass"></i>
            </div>
            <div class="header-title">
                <h3>Vision, Mission & Goal</h3>
                <p>Manage your organization's vision, mission, and goal statements</p>
            </div>
        </div>

        <div class="form-card-body">
            <div class="row g-4">
                <!-- Vision Column -->
                <div class="col-md-4">
                    <div class="mini-card">
                        <div class="mini-card-header">
                            <i class="fas fa-eye"></i>
                            <h6>Our Vision</h6>
                        </div>
                        <div class="mini-card-body">
                            <div class="form-group">
                                <label class="form-label-sm">Vision Title</label>
                                <input type="text"
                                       name="vision_title"
                                       value="{{ $about->vision_title }}"
                                       class="form-control form-control-sm"
                                       placeholder="Vision Title"
                                       form="aboutForm">
                            </div>

                            <div class="form-group">
                                <label class="form-label-sm">Vision Description</label>
                                <textarea name="vision_description"
                                          class="form-control form-control-sm"
                                          rows="4"
                                          placeholder="Vision Description"
                                          form="aboutForm">{{ $about->vision_description }}</textarea>
                            </div>

                            <div class="file-upload-mini">
                                <label class="form-label-sm">Vision Image</label>
                                <div class="file-upload-area-mini">
                                    <input type="file" name="vision_image" id="visionImage" class="file-input-mini" form="aboutForm">
                                    <label for="visionImage" class="file-label-mini">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                </div>
                                @if($about->vision_image)
                                    <div class="mini-image-preview">
                                        <img src="{{ asset('uploads/about/'.$about->vision_image) }}" class="mini-img">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mission Column -->
                <div class="col-md-4">
                    <div class="mini-card">
                        <div class="mini-card-header">
                            <i class="fas fa-bullseye"></i>
                            <h6>Our Mission</h6>
                        </div>
                        <div class="mini-card-body">
                            <div class="form-group">
                                <label class="form-label-sm">Mission Title</label>
                                <input type="text"
                                       name="mission_title"
                                       value="{{ $about->mission_title }}"
                                       class="form-control form-control-sm"
                                       placeholder="Mission Title"
                                       form="aboutForm">
                            </div>

                            <div class="form-group">
                                <label class="form-label-sm">Mission Description</label>
                                <textarea name="mission_description"
                                          class="form-control form-control-sm"
                                          rows="4"
                                          placeholder="Mission Description"
                                          form="aboutForm">{{ $about->mission_description }}</textarea>
                            </div>

                            <div class="file-upload-mini">
                                <label class="form-label-sm">Mission Image</label>
                                <div class="file-upload-area-mini">
                                    <input type="file" name="mission_image" id="missionImage" class="file-input-mini" form="aboutForm">
                                    <label for="missionImage" class="file-label-mini">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                </div>
                                @if($about->mission_image)
                                    <div class="mini-image-preview">
                                        <img src="{{ asset('uploads/about/'.$about->mission_image) }}" class="mini-img">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Goal Column -->
                <div class="col-md-4">
                    <div class="mini-card">
                        <div class="mini-card-header">
                            <i class="fas fa-trophy"></i>
                            <h6>Our Goal</h6>
                        </div>
                        <div class="mini-card-body">
                            <div class="form-group">
                                <label class="form-label-sm">Goal Title</label>
                                <input type="text"
                                       name="goal_title"
                                       value="{{ $about->goal_title }}"
                                       class="form-control form-control-sm"
                                       placeholder="Goal Title"
                                       form="aboutForm">
                            </div>

                            <div class="form-group">
                                <label class="form-label-sm">Goal Description</label>
                                <textarea name="goal_description"
                                          class="form-control form-control-sm"
                                          rows="4"
                                          placeholder="Goal Description"
                                          form="aboutForm">{{ $about->goal_description }}</textarea>
                            </div>

                            <div class="file-upload-mini">
                                <label class="form-label-sm">Goal Image</label>
                                <div class="file-upload-area-mini">
                                    <input type="file" name="goal_image" id="goalImage" class="file-input-mini" form="aboutForm">
                                    <label for="goalImage" class="file-label-mini">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                </div>
                                @if($about->goal_image)
                                    <div class="mini-image-preview">
                                        <img src="{{ asset('uploads/about/'.$about->goal_image) }}" class="mini-img">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn-submit" form="aboutForm">
                    <i class="fas fa-save"></i> Update About Us
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Principles Card -->
    <div class="form-card mb-4">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-gem"></i>
            </div>
            <div class="header-title">
                <h3>Principles</h3>
                <p>Manage your organization's core principles and values</p>
            </div>
        </div>

        <div class="form-card-body">
            <form action="{{ route('principle.store') }}" method="POST" class="add-form">
                @csrf
                <div class="add-form-row">
                    <div class="form-group flex-2">
                        <input type="text" name="name" class="form-control" placeholder="Principle Name">
                    </div>
                    <div class="form-group flex-3">
                        <textarea name="description" class="form-control" rows="1" placeholder="Short description"></textarea>
                    </div>
                    <div class="form-group flex-1">
                        <button type="submit" class="btn-add">
                            <i class="fas fa-plus-circle"></i> Add Principle
                        </button>
                    </div>
                </div>
            </form>

            <div class="items-list">
                @foreach($about->principles as $p)
                <div class="list-item">
                    <div class="item-content">
                        <strong>{{ $p->name }}</strong>
                        <p>{{ $p->description }}</p>
                    </div>
                    <form action="{{ route('principle.delete', $p->id) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete-item">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Achievements Card -->
    <div class="form-card mb-4">
        <div class="form-card-header">
            <div class="header-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="header-title">
                <h3>Key Achievements</h3>
                <p>Manage your organization's notable achievements and milestones</p>
            </div>
        </div>

        <div class="form-card-body">
            <form action="{{ route('achievement.store') }}" method="POST" class="add-form">
                @csrf
                <div class="add-form-row">
                    <div class="form-group flex-1">
                        <input type="number" name="year" class="form-control" placeholder="Year">
                    </div>
                    <div class="form-group flex-2">
                        <input type="text" name="title" class="form-control" placeholder="Achievement Title">
                    </div>
                    <div class="form-group flex-3">
                        <textarea name="description" class="form-control" rows="1" placeholder="Description"></textarea>
                    </div>
                    <div class="form-group flex-1">
                        <button type="submit" class="btn-add">
                            <i class="fas fa-plus-circle"></i> Add
                        </button>
                    </div>
                </div>
            </form>

            <div class="items-list">
                @foreach($about->achievements as $a)
                <div class="list-item">
                    <div class="item-content">
                        <strong>{{ $a->year }} – {{ $a->title }}</strong>
                        <p>{{ $a->description }}</p>
                    </div>
                    <form action="{{ route('achievement.delete', $a->id) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete-item">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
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

/* Form Card */
.form-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-card-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 20px 25px;
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.header-icon {
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.3rem;
    color: #ffc107;
}

.header-title h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 3px;
    font-size: 1.2rem;
}

.header-title p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.75rem;
}

.form-card-body {
    padding: 25px;
}

/* Form Elements */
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

.form-label-sm {
    font-weight: 600;
    font-size: 0.7rem;
    margin-bottom: 5px;
    color: #0f172a;
    display: block;
}

.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.form-control-sm {
    padding: 8px 12px;
    font-size: 0.8rem;
}

.form-hint {
    font-size: 0.65rem;
    color: #94a3b8;
    margin-top: 5px;
    display: block;
}

/* Image Card */
.image-card {
    background: #f8fafc;
    border-radius: 16px;
    border: 1px solid #eef2f6;
    overflow: hidden;
}

.image-card-header {
    background: #f1f5f9;
    padding: 10px 15px;
    display: flex;
    align-items: center;
    gap: 8px;
    border-bottom: 1px solid #eef2f6;
}

.image-card-header i {
    font-size: 0.9rem;
    color: #0d6efd;
}

.image-card-header span {
    font-weight: 600;
    font-size: 0.8rem;
    color: #0f172a;
}

.image-card-body {
    padding: 15px;
}

.video-preview-container {
    margin-top: 15px;
    text-align: center;
}

.video-preview {
    width: 100%;
    max-height: 150px;
    border-radius: 10px;
}

/* File Upload */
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
    background: white;
    border: 1px solid #e2e8f0;
    padding: 8px 16px;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.8rem;
    color: #475569;
    width: 100%;
    justify-content: center;
}

.file-label:hover {
    background: #eef2ff;
    border-color: #0d6efd;
}

.file-label i {
    color: #0d6efd;
}

/* Mini Cards */
.mini-card {
    background: #f8fafc;
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow: hidden;
    height: 100%;
}

.mini-card-header {
    background: #f1f5f9;
    padding: 12px 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #eef2f6;
}

.mini-card-header i {
    font-size: 1rem;
    color: #0d6efd;
}

.mini-card-header h6 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
    font-size: 0.85rem;
}

.mini-card-body {
    padding: 15px;
}

.file-upload-mini {
    margin-top: 10px;
}

.file-upload-area-mini {
    position: relative;
}

.file-input-mini {
    position: absolute;
    opacity: 0;
    width: 0.1px;
    height: 0.1px;
}

.file-label-mini {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: white;
    border: 1px solid #e2e8f0;
    padding: 6px 12px;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.7rem;
    color: #475569;
    width: 100%;
    justify-content: center;
}

.file-label-mini:hover {
    background: #eef2ff;
    border-color: #0d6efd;
}

.mini-image-preview {
    margin-top: 10px;
    text-align: center;
}

.mini-img {
    max-width: 100%;
    max-height: 80px;
    border-radius: 8px;
    object-fit: cover;
}

/* Add Form Row */
.add-form-row {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 25px;
    align-items: flex-end;
}

.flex-1 { flex: 1; min-width: 100px; }
.flex-2 { flex: 2; min-width: 180px; }
.flex-3 { flex: 3; min-width: 200px; }

.btn-add {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    border: none;
    padding: 10px 16px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 0.8rem;
    transition: all 0.3s ease;
    cursor: pointer;
    width: 100%;
    white-space: nowrap;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

/* Items List */
.items-list {
    margin-top: 10px;
}

.list-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background: #f8fafc;
    border-radius: 16px;
    margin-bottom: 12px;
    border: 1px solid #eef2f6;
    transition: all 0.3s ease;
}

.list-item:hover {
    background: #eef2ff;
    transform: translateX(5px);
}

.item-content {
    flex: 1;
}

.item-content strong {
    font-size: 0.9rem;
    color: #0f172a;
    display: block;
    margin-bottom: 5px;
}

.item-content p {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
}

.btn-delete-item {
    background: rgba(220, 53, 69, 0.1);
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 10px;
    color: #dc3545;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-delete-item:hover {
    background: #dc3545;
    color: white;
    transform: scale(1.05);
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 1px solid #eef2f6;
    margin-top: 20px;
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

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .add-form-row {
        flex-direction: column;
    }
    
    .flex-1, .flex-2, .flex-3 {
        width: 100%;
    }
    
    .btn-add {
        width: 100%;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .form-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .form-card-body {
        padding: 20px;
    }
    
    .list-item {
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
    
    .btn-delete-item {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .header-icon {
        width: 40px;
        height: 40px;
    }
    
    .header-icon i {
        font-size: 1.1rem;
    }
    
    .header-title h3 {
        font-size: 1rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Delete confirmation for all forms
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to undo this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});

// Success and Error Messages
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: "{{ session('success') }}",
    timer: 2500,
    showConfirmButton: false,
    background: 'white',
    customClass: { popup: 'rounded-3' }
});
@endif

@if(session('error'))
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: "{{ session('error') }}",
    confirmButtonColor: '#dc3545'
});
@endif

@if ($errors->any())
Swal.fire({
    icon: 'error',
    title: 'Validation Error',
    html: `{!! implode('<br>', $errors->all()) !!}`,
    confirmButtonColor: '#0d6efd'
});
@endif
</script>

@endsection