@extends('admin.dashboard')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-info mb-0">
            <i class="fas fa-eye me-2"></i> Procurement Details
        </h4>

        <a href="{{ route('admin.procurements.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Reference:</strong>
                    <p class="mb-0 text-muted">{{ $procurement->reference }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Type:</strong>
                    <p class="mb-0 text-muted">{{ $procurement->type }}</p>
                </div>
            </div>

            <hr>

            <div class="mb-3">
                <strong>Title:</strong>
                <p class="text-muted">{{ $procurement->title }}</p>
            </div>

            <div class="mb-3">
                <strong>Description:</strong>
                <div class="border rounded p-3 bg-light">
                    {!! nl2br(e($procurement->description)) !!}
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-4">
                    <strong>Publish Date:</strong>
                    <p class="text-muted">
                        {{ $procurement->publish_date?->format('M d, Y') ?? 'N/A' }}
                    </p>
                </div>

                <div class="col-md-4">
                    <strong>Closing Date:</strong>
                    <p class="text-muted">
                        {{ $procurement->closing_date?->format('M d, Y') ?? 'N/A' }}
                    </p>
                </div>

                <div class="col-md-4">
                    <strong>Status:</strong><br>
                    <span class="badge bg-{{ $procurement->computed_status === 'Open' ? 'success' : 'danger' }}">
                        {{ $procurement->computed_status }}
                    </span>
                </div>
            </div>

            @if($procurement->pdf_file)
                <hr>
                <div class="mt-3">
                    <a href="{{ asset('storage/'.$procurement->pdf_file) }}"
                       target="_blank"
                       class="btn btn-outline-primary">
                        <i class="fas fa-file-pdf me-1"></i> View PDF
                    </a>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection