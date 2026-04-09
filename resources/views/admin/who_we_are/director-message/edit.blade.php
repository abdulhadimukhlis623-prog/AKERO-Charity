@extends('admin.dashboard')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Message from Director</h5>
        </div>

        <div class="card-body">

            @if($director)

                <form id="directorForm"
                      action="{{ route('admin.director-message.update') }}"
                      method="POST">
                    @csrf

                    <input type="hidden" name="leader_id"
                           value="{{ $director->id }}">

                    <div class="row">

                        {{-- LEFT SIDE --}}
                        <div class="col-md-4 text-center">

@if($director->image && file_exists(public_path('uploads/leaders/'.$director->image)))
    <img src="{{ asset('uploads/leaders/'.$director->image) }}"
         class="img-fluid rounded shadow mb-3"
         style="max-height:250px;">
@else
    <img src="https://via.placeholder.com/250x250?text=No+Image"
         class="img-fluid rounded shadow mb-3">
@endif

                            <h5>{{ $director->name }}</h5>
                            <p class="text-muted">
                                {{ $director->position }}
                            </p>

                            <hr>

                            <p class="small text-muted">
                                Email: {{ $director->email ?? '-' }} <br>
                                Phone: {{ $director->phone ?? '-' }}
                            </p>

                        </div>

                        {{-- RIGHT SIDE --}}
                        <div class="col-md-8">

                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text"
                                       name="title"
                                       value="{{ $message->title ?? '' }}"
                                       class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Full Message</label>
                                <textarea name="message"
                                          rows="10"
                                          class="form-control">{{ $message->message ?? '' }}</textarea>
                            </div>

                        </div>

                    </div>

                    <div class="text-end mt-3">
                        <button type="submit"
                                class="btn btn-success px-4">
                            Update
                        </button>
                    </div>

                </form>

            @else

                <div class="alert alert-warning">
                    No Director found in Leaders table.
                </div>

            @endif

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('directorForm')?.addEventListener('submit', function(e){
e.preventDefault();

let formData = new FormData(this);

fetch(this.action,{
method:'POST',
headers:{
    'X-CSRF-TOKEN':'{{ csrf_token() }}',
    'Accept':'application/json'
},
body:formData
})
.then(res => res.json())
.then(data => {

    // ❌ VALIDATION ERROR
    if (!data.success) {

        let errors = Object.values(data.errors)
            .flat()
            .map(e => '• ' + e)
            .join('\n');

        Swal.fire({
            icon:'error',
            title:'Validation Error',
            text:errors
        });

        return;
    }

    // ✅ SUCCESS
    Swal.fire({
        icon:'success',
        title:'Success',
        text:data.message,
        timer:1500,
        showConfirmButton:false
    });

});
});
</script>

@endsection