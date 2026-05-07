@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Category Details</h1>
                <p class="page-subtitle">View complete information about the category</p>
            </div>
            <a href="{{ route('categories.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Categories</span>
            </a>
        </div>
    </div>

    <!-- Details Card -->
    <div class="details-card">
        <div class="details-card-header">
            <div class="header-icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <div class="header-title">
                <h3>{{ $category->name }}</h3>
                <p>Category Information</p>
            </div>
            <div class="header-status">
                @if($category->status)
                    <span class="status-badge active">
                        <i class="fas fa-check-circle"></i> Active
                    </span>
                @else
                    <span class="status-badge inactive">
                        <i class="fas fa-ban"></i> Inactive
                    </span>
                @endif
            </div>
        </div>

        <div class="details-card-body">
            <div class="row g-5">
                <!-- Image Column - FIXED: Full box image -->
                <div class="col-lg-5">
                    <div class="image-preview-card">
                        <div class="image-preview-header">
                            <i class="fas fa-image"></i>
                            <span>Category Image</span>
                        </div>
                        <div class="image-preview-body full-image">
                            @if($category->image)
                                <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}" class="preview-image-full">
                            @else
                                <div class="no-image-placeholder full">
                                    <i class="fas fa-folder-open"></i>
                                    <span>No Image Available</span>
                                    <small>No image has been uploaded for this category</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Details Column -->
                <div class="col-lg-7">
                    <div class="info-card">
                        <div class="info-card-header">
                            <i class="fas fa-info-circle"></i>
                            <h5>Basic Information</h5>
                        </div>
                        <div class="info-card-body">
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-tag"></i>
                                    Category Name
                                </div>
                                <div class="info-value">{{ $category->name }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-align-left"></i>
                                    Description
                                </div>
                                <div class="info-value description-value">
                                    {{ $category->description ?? 'No description provided for this category.' }}
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-calendar-alt"></i>
                                    Created Date
                                </div>
                                <div class="info-value">{{ $category->created_at ? $category->created_at->format('F d, Y h:i A') : 'N/A' }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-edit"></i>
                                    Last Updated
                                </div>
                                <div class="info-value">{{ $category->updated_at ? $category->updated_at->format('F d, Y h:i A') : 'N/A' }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-hashtag"></i>
                                    Category ID
                                </div>
                                <div class="info-value">#{{ str_pad($category->id, 6, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons - NOW INSIDE THE CARD -->
            <div class="action-buttons-wrapper">
                <div class="action-buttons-card">
                    <a href="{{ route('categories.edit', $category->id) }}" class="btn-edit-action">
                        <i class="fas fa-edit"></i>
                        Edit Category
                    </a>
                    <button onclick="deleteCategory({{ $category->id }})" class="btn-delete-action">
                        <i class="fas fa-trash-alt"></i>
                        Delete Category
                    </button>
                    <a href="{{ route('categories.index') }}" class="btn-secondary-action">
                        <i class="fas fa-arrow-left"></i>
                        Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Projects Section (Optional) -->
    @if(isset($projects) && $projects->count() > 0)
    <div class="related-card mt-4">
        <div class="related-card-header">
            <i class="fas fa-project-diagram"></i>
            <h5>Projects in this Category</h5>
            <span class="project-count">{{ $projects->count() }} projects</span>
        </div>
        <div class="related-card-body">
            <div class="row g-3">
                @foreach($projects->take(4) as $project)
                <div class="col-md-6">
                    <div class="related-item">
                        <div class="related-item-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="related-item-info">
                            <h6>{{ Str::limit($project->title, 50) }}</h6>
                            <span class="project-status {{ $project->status }}">{{ ucfirst($project->status) }}</span>
                        </div>
                        <a href="{{ route('projects.show', $project->id) }}" class="related-item-link">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @if($projects->count() > 4)
            <div class="text-center mt-3">
                <a href="{{ route('projects.index', ['category_id' => $category->id]) }}" class="view-all-link">
                    View all {{ $projects->count() }} projects <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @endif
        </div>
    </div>
    @endif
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

.btn-back {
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

.btn-back:hover {
    background: #e2e8f0;
    transform: translateX(-3px);
    color: #0f172a;
}

/* Details Card */
.details-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.details-card-header {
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
    font-size: 0.8rem;
}

.header-status {
    margin-left: auto;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 20px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.8rem;
}

.status-badge.active {
    background: rgba(25, 135, 84, 0.15);
    color: #198754;
}

.status-badge.inactive {
    background: rgba(108, 117, 125, 0.15);
    color: #6c757d;
}

/* Details Card Body */
.details-card-body {
    padding: 35px;
}

/* Image Preview Card - FIXED: Full box image */
.image-preview-card {
    background: #f8fafc;
    border-radius: 24px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.image-preview-header {
    background: #f1f5f9;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.image-preview-header i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.image-preview-header span {
    font-weight: 600;
    color: #0f172a;
}

.image-preview-body {
    flex: 1;
    padding: 0;
    text-align: center;
    background: #f8fafc;
}

.image-preview-body.full-image {
    padding: 0;
    min-height: 280px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* FIX: Image fills the full box */
.preview-image-full {
    width: 100%;
    height: 100%;
    min-height: 280px;
    object-fit: cover;
    display: block;
    border-radius: 0;
}

.no-image-placeholder.full {
    width: 100%;
    min-height: 280px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    padding: 40px 20px;
}

.no-image-placeholder.full i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.no-image-placeholder.full span {
    display: block;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 5px;
}

.no-image-placeholder.full small {
    color: #94a3b8;
    font-size: 0.7rem;
}

/* Info Card */
.info-card {
    background: #f8fafc;
    border-radius: 24px;
    overflow: hidden;
    height: 100%;
}

.info-card-header {
    background: #f1f5f9;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.info-card-header i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.info-card-header h5 {
    font-weight: 600;
    color: #0f172a;
    margin: 0;
}

.info-card-body {
    padding: 20px;
}

.info-row {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #e2e8f0;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    width: 130px;
    font-size: 0.8rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-label i {
    width: 20px;
    color: #0d6efd;
}

.info-value {
    flex: 1;
    font-weight: 500;
    color: #0f172a;
}

.description-value {
    font-weight: 400;
    color: #475569;
    line-height: 1.6;
}

/* Action Buttons Wrapper - INSIDE CARD */
.action-buttons-wrapper {
    margin-top: 35px;
    padding-top: 25px;
    border-top: 1px solid #eef2f6;
}

.action-buttons-card {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    justify-content: flex-start;
}

.btn-edit-action {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    color: #1e2a3a;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-edit-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
}

.btn-delete-action {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-delete-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
}

.btn-secondary-action {
    background: #f1f5f9;
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    color: #475569;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-secondary-action:hover {
    background: #e2e8f0;
    transform: translateX(-3px);
    color: #0f172a;
}

/* Related Card */
.related-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.related-card-header {
    background: #f8fafc;
    padding: 18px 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #eef2f6;
}

.related-card-header i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.related-card-header h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.project-count {
    margin-left: auto;
    background: #eef2ff;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    color: #0d6efd;
}

.related-card-body {
    padding: 25px;
}

.related-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: #f8fafc;
    border-radius: 16px;
    transition: all 0.3s ease;
}

.related-item:hover {
    background: #eef2ff;
    transform: translateX(5px);
}

.related-item-icon {
    width: 45px;
    height: 45px;
    background: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.related-item-icon i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.related-item-info {
    flex: 1;
}

.related-item-info h6 {
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 5px;
}

.project-status {
    font-size: 0.65rem;
    padding: 2px 10px;
    border-radius: 50px;
    font-weight: 600;
}

.project-status.completed {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.project-status.ongoing {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.project-status.planned {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.related-item-link {
    width: 32px;
    height: 32px;
    background: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    transition: all 0.3s ease;
}

.related-item-link:hover {
    background: #0d6efd;
    color: white;
}

.view-all-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.view-all-link:hover {
    gap: 10px;
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .details-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .header-status {
        margin-left: 0;
    }
    
    .details-card-body {
        padding: 25px;
    }
    
    .image-preview-card {
        margin-bottom: 25px;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .btn-back {
        padding: 8px 18px;
        font-size: 0.85rem;
    }
    
    .header-title h3 {
        font-size: 1.2rem;
    }
    
    .info-row {
        flex-direction: column;
        gap: 5px;
    }
    
    .info-label {
        width: 100%;
    }
    
    .action-buttons-card {
        justify-content: center;
    }
    
    .btn-edit-action, .btn-delete-action, .btn-secondary-action {
        width: 100%;
        justify-content: center;
    }
    
    .preview-image-full {
        min-height: 220px;
    }
    
    .no-image-placeholder.full {
        min-height: 220px;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .details-card-header {
        padding: 20px;
    }
    
    .header-icon {
        width: 50px;
        height: 50px;
    }
    
    .header-icon i {
        font-size: 1.4rem;
    }
    
    .details-card-body {
        padding: 20px;
    }
    
    .related-item {
        flex-wrap: wrap;
    }
    
    .related-item-link {
        margin-left: auto;
    }
    
    .preview-image-full {
        min-height: 200px;
    }
    
    .no-image-placeholder.full {
        min-height: 200px;
    }
}
</style>

<!-- Sweet Alert for Delete Confirmation -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function deleteCategory(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/categories/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '{{ route('categories.index') }}';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong!'
                });
            });
        }
    });
}
</script>

@endsection