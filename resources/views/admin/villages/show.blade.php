@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Village Details
                    </h5>
                </div>

                <div class="card-body">

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Province:</div>
                        <div class="col-sm-8">
                            {{ $village->district->province->name }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">District:</div>
                        <div class="col-sm-8">
                            {{ $village->district->name }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Village Name:</div>
                        <div class="col-sm-8">
                            {{ $village->name }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Status:</div>
                        <div class="col-sm-8">
                            @if($village->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>
                    </div>

                    @if($village->image)
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Image:</div>
                            <div class="col-sm-8">
                                <img src="{{ asset('storage/'.$village->image) }}"
                                     class="img-thumbnail"
                                     style="max-width: 180px;">
                            </div>
                        </div>
                    @endif

                </div>

                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="{{ route('villages.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>

                    <a href="{{ route('villages.edit', $village->id) }}"
                       class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                </div>

            </div>

        </div>
    </div>

</div>
@endsection
