@extends('admin.dashboard')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">
        <h4 class="fw-bold text-warning">Edit Procurement</h4>
        <a href="{{ route('admin.procurements.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form id="procurementEditForm" action="{{ route('admin.procurements.update', $procurement) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Reference</label>
                        <input type="text" name="reference" class="form-control"
                               value="{{ old('reference', $procurement->reference) }}">
                    </div>

                    <div class="col-md-6">
                        <label>Type</label>
                        <select name="type" class="form-select">
                            @foreach(['RFP','RFQ','ITB','EOI','OTHER'] as $type)
                                <option value="{{ $type }}"
                                    {{ $procurement->type == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Publish Date</label>
                        <input type="date" name="publish_date" class="form-control"
                               value="{{ $procurement->publish_date->format('Y-m-d') }}">
                    </div>

                    <div class="col-md-6">
                        <label>Closing Date</label>
                        <input type="date" name="closing_date" class="form-control"
                               value="{{ $procurement->closing_date->format('Y-m-d') }}">
                    </div>

                    <div class="col-12">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $procurement->title) }}">
                    </div>

                    <div class="col-12">
                        <label>Description</label>
                        <textarea name="description" rows="4" class="form-control">
                            {{ old('description', $procurement->description) }}
                        </textarea>
                    </div>

                    <div class="col-12">
                        <label>Replace PDF</label>
                        <input type="file" name="pdf_file" class="form-control">

                        @if($procurement->pdf_file)
                            <a href="{{ asset('storage/'.$procurement->pdf_file) }}" target="_blank">
                                View Current PDF
                            </a>
                        @endif
                    </div>

                </div>

                <div class="text-end mt-3">
                    <button class="btn btn-warning">Update</button>
                </div>

            </form>

        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('procurementEditForm').addEventListener('submit', function(e){
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);
    formData.append('_method', 'PUT');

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