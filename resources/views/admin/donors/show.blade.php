@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

<div class="row justify-content-center">
<div class="col-xl-8 col-lg-10 col-md-12">

<div class="card shadow border-0 rounded-3">

{{-- HEADER --}}
<div class="card-header bg-light d-flex justify-content-between align-items-center">
    <h5 class="mb-0">
        <i class="fas fa-user me-2"></i> Donor Details
    </h5>

    <span class="badge bg-{{ $donor->status ? 'success' : 'secondary' }}">
        {{ $donor->status ? 'Active' : 'Inactive' }}
    </span>
</div>

<div class="card-body">

<div class="row">

{{-- LEFT SIDE (IMAGE) --}}
<div class="col-md-4 text-center mb-4">

    @if($donor->photo)
        <img src="{{ asset('storage/'.$donor->photo) }}"
             class="img-fluid rounded shadow-sm"
             style="max-height:180px; object-fit:cover;">
    @else
        <div class="bg-light d-flex align-items-center justify-content-center rounded"
             style="height:180px;">
            <span class="text-muted">No Image</span>
        </div>
    @endif

</div>

{{-- RIGHT SIDE (DETAILS) --}}
<div class="col-md-8">

    <div class="row">

        <div class="col-md-6 mb-3">
            <label class="text-muted small">Name</label>
            <div class="fw-bold">{{ $donor->name }}</div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted small">Email</label>
            <div>{{ $donor->email ?? '-' }}</div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted small">Phone</label>
            <div>{{ $donor->phone ?? '-' }}</div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted small">Organization</label>
            <div>{{ $donor->organization ?? '-' }}</div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted small">Category</label>
            <div class="fw-semibold text-primary">
                {{ $donor->category->name ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted small">Province</label>
            <div class="fw-semibold text-info">
                {{ $donor->province->name ?? '-' }}
            </div>
        </div>

        <div class="col-12 mb-3">
            <label class="text-muted small">Address</label>
            <div class="border rounded p-2 bg-light">
                {{ $donor->address ?? '-' }}
            </div>
        </div>

    </div>

</div>

</div>

</div>

{{-- FOOTER --}}
<div class="card-footer text-end bg-white">
    <a href="{{ route('donors.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

</div>

</div>
</div>

</div>
@endsection