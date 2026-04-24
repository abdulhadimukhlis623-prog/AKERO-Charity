@extends('admin.dashboard')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-sliders-h me-2"></i> Hero Slider Management
            </h5>
            <button type="button" class="btn btn-light btn-sm rounded-pill" id="addNewSliderBtn">
                <i class="fas fa-plus-circle me-1"></i> Add New Slider
            </button>
        </div>

        <div class="card-body">
            <!-- Sliders Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="slidersTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="slidersTableBody">
                        @foreach($sliders as $slider)
                        <tr data-id="{{ $slider->id }}" data-slider='@json($slider)'>
                            <td>{{ $slider->id }}</td>
                            <td>
                                <img src="{{ asset('storage/'.$slider->image) }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-width: 80px; max-height: 50px; object-fit: cover;">
                            </td>
                            <td class="fw-bold">{{ $slider->title }}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input toggle-status" 
                                           data-id="{{ $slider->id }}" 
                                           {{ $slider->status ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning edit-slider me-1" data-id="{{ $slider->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger delete-slider" data-id="{{ $slider->id }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Create/Edit -->
<div class="modal fade" id="sliderModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold" id="modalTitle">
                    <i class="fas fa-plus-circle me-2"></i> Create New Slider
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="sliderForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="slider_id" id="slider_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="Enter slider title">
                            <div class="invalid-feedback" id="title_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Subtitle</label>
                            <input type="text" name="subtitle" id="subtitle" class="form-control" placeholder="Enter subtitle">
                            <div class="invalid-feedback" id="subtitle_error"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" id="description" rows="2" class="form-control" placeholder="Enter description"></textarea>
                            <div class="invalid-feedback" id="description_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Button Text</label>
                            <input type="text" name="button_text" id="button_text" class="form-control" placeholder="e.g., Learn More">
                            <div class="invalid-feedback" id="button_text_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Button Link</label>
                            <input type="text" name="button_link" id="button_link" class="form-control" placeholder="/about or https://">
                            <div class="invalid-feedback" id="button_link_error"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Image <span class="text-danger" id="imageRequired">*</span></label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <div class="invalid-feedback" id="image_error"></div>
                            <div id="currentImagePreview" class="mt-2 d-none">
                                <img id="previewImg" src="" class="img-fluid rounded shadow-sm" style="max-width: 150px;">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4" id="saveBtn">
                        <i class="fas fa-save me-1"></i> Save Slider
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    .form-check-input:checked {
        background-color: #1cc88a;
        border-color: #1cc88a;
    }
    .modal-content {
        border-radius: 1rem;
        overflow: hidden;
    }
    .form-control:focus, .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let modal = new bootstrap.Modal(document.getElementById('sliderModal'));
    
    // Reset form when modal is hidden
    $('#sliderModal').on('hidden.bs.modal', function () {
        resetForm();
    });
    
    // Add New Slider Button
    $('#addNewSliderBtn').click(function() {
        resetForm();
        $('#modalTitle').html('<i class="fas fa-plus-circle me-2"></i> Create New Slider');
        $('#imageRequired').show();
        $('#currentImagePreview').addClass('d-none');
        modal.show();
    });
    
    // Edit Slider
    $(document).on('click', '.edit-slider', function() {
        let sliderId = $(this).data('id');
        let row = $(`tr[data-id="${sliderId}"]`);
        let slider = row.data('slider');
        
        $('#slider_id').val(slider.id);
        $('#title').val(slider.title);
        $('#subtitle').val(slider.subtitle);
        $('#description').val(slider.description);
        $('#button_text').val(slider.button_text);
        $('#button_link').val(slider.button_link);
        $('#status').val(slider.status);
        
        // Show current image preview
        if(slider.image) {
            let imageUrl = `/storage/${slider.image}`;
            $('#previewImg').attr('src', imageUrl);
            $('#currentImagePreview').removeClass('d-none');
            $('#imageRequired').hide();
        } else {
            $('#currentImagePreview').addClass('d-none');
            $('#imageRequired').show();
        }
        
        $('#modalTitle').html('<i class="fas fa-edit me-2"></i> Edit Slider');
        modal.show();
    });
    
    // Toggle Status with SweetAlert
    $(document).on('change', '.toggle-status', function() {
        let checkbox = $(this);
        let sliderId = checkbox.data('id');
        let newStatus = checkbox.prop('checked') ? 1 : 0;
        
        $.ajax({
            url: `/admin/hero/${sliderId}/toggle-status`,
            type: 'PATCH',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: { status: newStatus },
            beforeSend: function() {
                checkbox.prop('disabled', true);
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Status Updated',
                    text: response.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            },
            error: function() {
                checkbox.prop('checked', !checkbox.prop('checked'));
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Failed to update status!',
                });
            },
            complete: function() {
                checkbox.prop('disabled', false);
            }
        });
    });
    
    // Delete Slider with SweetAlert
    $(document).on('click', '.delete-slider', function() {
        let sliderId = $(this).data('id');
        let row = $(`tr[data-id="${sliderId}"]`);
        
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/admin/hero/${sliderId}`,
                    type: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        row.remove();
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to delete slider.',
                        });
                    }
                });
            }
        });
    });
    
    // Form Submit (Create/Update)
    $('#sliderForm').submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let sliderId = $('#slider_id').val();
        let url = sliderId ? `/admin/hero/${sliderId}` : '/admin/hero';
        let method = sliderId ? 'POST' : 'POST';
        
        if(sliderId) {
            formData.append('_method', 'PUT');
        }
        
        $('#saveBtn').html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...').prop('disabled', true);
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                
                modal.hide();
                resetForm();
                
                // Update table row or add new
                if(sliderId) {
                    // Update existing row
                    let row = $(`tr[data-id="${sliderId}"]`);
                    let updatedSlider = response.slider;
                    row.data('slider', updatedSlider);
                    row.find('td:eq(2)').text(updatedSlider.title);
                    row.find('td:eq(1) img').attr('src', `/storage/${updatedSlider.image}`);
                    let statusCheckbox = row.find('.toggle-status');
                    statusCheckbox.prop('checked', updatedSlider.status == 1);
                    statusCheckbox.data('id', updatedSlider.id);
                } else {
                    // Add new row
                    let newSlider = response.slider;
                    let newRow = `
                        <tr data-id="${newSlider.id}" data-slider='${JSON.stringify(newSlider)}'>
                            <td>${newSlider.id}</td>
                            <td><img src="/storage/${newSlider.image}" class="img-fluid rounded shadow-sm" style="max-width:80px;max-height:50px;object-fit:cover;"></td>
                            <td class="fw-bold">${newSlider.title}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input toggle-status" data-id="${newSlider.id}" ${newSlider.status ? 'checked' : ''}>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning edit-slider me-1" data-id="${newSlider.id}"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-outline-danger delete-slider" data-id="${newSlider.id}"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                    `;
                    $('#slidersTableBody').prepend(newRow);
                }
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $('.invalid-feedback').empty();
                    $('.form-control, .form-select').removeClass('is-invalid');
                    
                    $.each(errors, function(key, value) {
                        $(`#${key}`).addClass('is-invalid');
                        $(`#${key}_error`).text(value[0]);
                    });
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please check the form fields.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Something went wrong!',
                    });
                }
            },
            complete: function() {
                $('#saveBtn').html('<i class="fas fa-save me-1"></i> Save Slider').prop('disabled', false);
            }
        });
    });
    
    function resetForm() {
        $('#sliderForm')[0].reset();
        $('#slider_id').val('');
        $('.invalid-feedback').empty();
        $('.form-control, .form-select').removeClass('is-invalid');
        $('#currentImagePreview').addClass('d-none');
        $('#previewImg').attr('src', '');
        $('#imageRequired').show();
    }
});
</script>

@endsection