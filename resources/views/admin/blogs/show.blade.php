@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex justify-content-between">
            <h5 class="mb-0 fw-bold">Blog Details</h5>
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary btn-sm">
                Back
            </a>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4">
                    <img src="{{ asset('storage/'.$blog->image) }}"
                         class="img-fluid rounded shadow-sm mb-3">
                </div>

                <div class="col-md-8">
                    <h4 class="fw-bold mb-3">{{ $blog->title }}</h4>

                    <p class="text-muted mb-2">
                        <strong>Author:</strong> {{ $blog->user->name ?? 'N/A' }}
                    </p>

                    <p class="text-muted mb-4">
                        <strong>Published Date:</strong> 
                        {{ $blog->published_at->format('F d, Y') }}
                    </p>

                    <hr>

                    <div class="mt-3" style="line-height: 1.8;">
                        {!! nl2br(e($blog->content)) !!}
                    </div>
                </div>

            </div>

        </div>
    </div>

    <div class="text-center mt-4 text-muted small">
        © {{ date('Y') }} All Rights Reserved.
    </div>

</div>
@endsection