@extends('admin.dashboard')

@section('content')
<div class="container-fluid mt-4">

   

    {{-- ================= ABOUT US ================= --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">About Us – Introduction</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('about-us.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Introduction Title</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ $about->title }}"
                           placeholder="Enter introduction title">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="6"
                              placeholder="Write about your organization">{{ $about->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Intro Video</label>
                    <input type="file" name="video" class="form-control">

                    @if($about->video)
                        <div class="mt-3">
                            <video width="320" controls class="rounded border">
                                <source src="{{ asset('uploads/about/'.$about->video) }}">
                            </video>
                        </div>
                    @endif
                </div>

                <div class="card shadow-sm mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">Vision, Mission & Goal</h5>
    </div>

    <div class="card-body">

        <div class="row">

            {{-- VISION --}}
            <div class="col-md-4">
                <h6 class="fw-bold">Our Vision</h6>

                <input type="text"
                       name="vision_title"
                       value="{{ $about->vision_title }}"
                       class="form-control mb-2"
                       placeholder="Vision Title">

                <textarea name="vision_description"
                          class="form-control mb-2"
                          rows="4"
                          placeholder="Vision Description">{{ $about->vision_description }}</textarea>

                <input type="file" name="vision_image" class="form-control mb-2">

                @if($about->vision_image)
                    <img src="{{ asset('uploads/about/'.$about->vision_image) }}"
                         class="img-fluid rounded mt-2">
                @endif
            </div>

            {{-- MISSION --}}
            <div class="col-md-4">
                <h6 class="fw-bold">Our Mission</h6>

                <input type="text"
                       name="mission_title"
                       value="{{ $about->mission_title }}"
                       class="form-control mb-2"
                       placeholder="Mission Title">

                <textarea name="mission_description"
                          class="form-control mb-2"
                          rows="4"
                          placeholder="Mission Description">{{ $about->mission_description }}</textarea>

                <input type="file" name="mission_image" class="form-control mb-2">

                @if($about->mission_image)
                    <img src="{{ asset('uploads/about/'.$about->mission_image) }}"
                         class="img-fluid rounded mt-2">
                @endif
            </div>

            {{-- GOAL --}}
            <div class="col-md-4">
                <h6 class="fw-bold">Our Goal</h6>

                <input type="text"
                       name="goal_title"
                       value="{{ $about->goal_title }}"
                       class="form-control mb-2"
                       placeholder="Goal Title">

                <textarea name="goal_description"
                          class="form-control mb-2"
                          rows="4"
                          placeholder="Goal Description">{{ $about->goal_description }}</textarea>

                <input type="file" name="goal_image" class="form-control mb-2">

                @if($about->goal_image)
                    <img src="{{ asset('uploads/about/'.$about->goal_image) }}"
                         class="img-fluid rounded mt-2">
                @endif
            </div>

        </div>

    </div>
</div>

                <div class="text-end">
                    <button class="btn btn-primary px-4">
                        Update About Us
                    </button>
                </div>
            </form>
        </div>
    </div>

    

    {{-- ================= PRINCIPLES ================= --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Principles</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('principle.store') }}" method="POST" class="mb-4">
                @csrf

                <div class="row">
                    <div class="col-md-4 mb-2">
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Principle Name">
                    </div>

                    <div class="col-md-6 mb-2">
                        <textarea name="description"
                                  class="form-control"
                                  rows="1"
                                  placeholder="Short description"></textarea>
                    </div>

                    <div class="col-md-2 mb-2">
                        <button class="btn btn-success w-100">
                            Add
                        </button>
                    </div>
                </div>
            </form>

            <ul class="list-group">
                @foreach($about->principles as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div>
                            <strong>{{ $p->name }}</strong>
                            <p class="mb-0 text-muted">{{ $p->description }}</p>
                        </div>

                       <form action="{{ route('principle.delete',$p->id) }}" method="POST" class="deleteForm">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
</form>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- ================= ACHIEVEMENTS ================= --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Key Achievements</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('achievement.store') }}" method="POST" class="mb-4">
                @csrf

                <div class="row">
                    <div class="col-md-2 mb-2">
                        <input type="number"
                               name="year"
                               class="form-control"
                               placeholder="Year">
                    </div>

                    <div class="col-md-4 mb-2">
                        <input type="text"
                               name="title"
                               class="form-control"
                               placeholder="Achievement Title">
                    </div>

                    <div class="col-md-4 mb-2">
                        <textarea name="description"
                                  class="form-control"
                                  rows="1"
                                  placeholder="Description"></textarea>
                    </div>

                    <div class="col-md-2 mb-2">
                        <button class="btn btn-success w-100">
                            Add
                        </button>
                    </div>
                </div>
            </form>

            <ul class="list-group">
                @foreach($about->achievements as $a)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $a->year }} – {{ $a->title }}</strong>
                                <p class="mb-0 text-muted">{{ $a->description }}</p>
                            </div>
                            <form action="{{ route('achievement.delete',$a->id) }}" method="POST" class="deleteForm">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
</form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: "{{ session('success') }}",
    toast: true,
    position: 'top-end',
    timer: 2500,
    showConfirmButton: false,
    timerProgressBar: true
});
@endif

@if(session('error'))
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: "{{ session('error') }}",
    toast: true,
    position: 'top-end',
    timer: 3000,
    showConfirmButton: false
});
@endif

@if ($errors->any())
Swal.fire({
    icon: 'error',
    title: 'Validation Error',
    html: `{!! implode('<br>', $errors->all()) !!}`,
    toast: true,
    position: 'top-end',
    timer: 3500,
    showConfirmButton: false
});
@endif
</script>
<script>
document.querySelectorAll('.deleteForm').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to undo this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endsection