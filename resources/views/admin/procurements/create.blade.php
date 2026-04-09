@extends('admin.dashboard')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary">
            <i class="fas fa-plus-circle me-2"></i> Add Procurement
        </h4>
        <a href="{{ route('admin.procurements.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">

            <form id="procurementForm" action="{{ route('admin.procurements.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

    <div class="col-md-6">
        <label class="form-label fw-semibold">Reference</label>
        <input type="text" name="reference" class="form-control" value="{{ old('reference') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Type</label>
        <select name="type" class="form-select">
            <option value="">Select Type</option>
            <option value="RFP">RFP</option>
            <option value="RFQ">RFQ</option>
            <option value="ITB">ITB</option>
            <option value="EOI">EOI</option>
            <option value="OTHER">OTHER</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Publish Date</label>
        <input type="date" name="publish_date" class="form-control">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Closing Date</label>
        <input type="date" name="closing_date" class="form-control">
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" rows="4" class="form-control"></textarea>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Upload PDF</label>
        <input type="file" name="pdf_file" class="form-control">
    </div>
  <div class="text-end">
                    <button class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Save
                    </button>
                </div>
</div>

              

            </form>

        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('procurementForm').addEventListener('submit', function(e){
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if(data.success){
            Swal.fire({
                icon:'success',
                title:'Success',
                text:data.message,
                timer:1500,
                showConfirmButton:false
            });

            setTimeout(() => {
                window.location.href = "{{ route('admin.procurements.index') }}";
            }, 1200);

        }else{

            if(data.errors){
                let messages = Object.values(data.errors).flat();
                Swal.fire({
                    icon:'error',
                    title:'Validation Error',
                    text:messages.join('\n')
                });
            }else{
                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:data.message
                });
            }
        }

    })
    .catch(() => {
        Swal.fire({
            icon:'error',
            title:'Error',
            text:'Server Error'
        });
    });
});
</script>
@endsection