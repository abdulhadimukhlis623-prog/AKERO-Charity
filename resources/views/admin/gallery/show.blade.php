@extends('admin.dashboard')

@section('content')
<div class="container my-5">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ $gallery->title }}</h4>
        </div>
        <div class="card-body p-4">

            <!-- Description -->
            <p class="mb-4 text-muted">{{ $gallery->description }}</p>

            <!-- Gallery Info -->
            <div class="row mb-4">
                <div class="col-md-4 mb-2">
                    <strong>Category:</strong> <span class="text-primary">{{ $gallery->category->name }}</span>
                </div>
                <div class="col-md-4 mb-2">
                    <strong>Project:</strong> <span class="text-primary">{{ $gallery->project->title }}</span>
                </div>
                <div class="col-md-4 mb-2">
                    <strong>Status:</strong>
                    <span class="badge bg-{{ $gallery->status ? 'success' : 'danger' }}">
                        {{ $gallery->status ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>

            <hr>

           <!-- Gallery Images -->
<h5 class="mb-3">Gallery Images</h5>
@if(count($gallery->images) > 0)
    <div class="row g-3">
        @foreach($gallery->images as $img)
        <div class="col-6 col-sm-4 col-md-3">
            <div class="card border-0 shadow-sm rounded">
                <img src="/{{ $img }}" class="card-img-top img-fluid rounded" alt="Gallery Image">
            </div>
        </div>
        @endforeach
    </div>
@else
    <p class="text-muted">No images uploaded for this gallery.</p>
@endif

            <!-- Back Button -->
            <div class="mt-4">
                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Back to Galleries</a>
            </div>

        </div>
    </div>
</div>

<!-- Optional CSS -->
<style>
    .card-img-top {
        height: 180px;
        object-fit: cover;
    }
    @media (max-width: 576px) {
        .card-img-top {
            height: 150px;
        }
    }
</style>
@endsection