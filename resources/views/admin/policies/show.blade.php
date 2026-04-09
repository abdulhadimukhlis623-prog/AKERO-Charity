@extends('admin.dashboard')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header  text-white d-flex justify-content-between">
            <h5 class="mb-0">{{ $policy->title }}</h5>
            <a href="{{ route('admin.policies.index') }}"
               class="btn btn-light btn-sm">
                Back
            </a>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Type:</strong>
                    <p>{{ $policy->type }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Status:</strong>
                    <p>
                        <span class="badge bg-{{ $policy->status == 'Public' ? 'success' : 'danger' }}">
                            {{ $policy->status }}
                        </span>
                    </p>
                </div>

                <div class="col-md-4">
                    <strong>Document:</strong>
                    <p>
                        @if($policy->document)
                            <a href="{{ asset($policy->document) }}"
                               target="_blank"
                               class="btn btn-sm btn-outline-secondary">
                                Download Document
                            </a>
                        @else
                            —
                        @endif
                    </p>
                </div>
            </div>

            <hr>

            <div>
                <h6>Description</h6>
                <p style="white-space: pre-line;">
                    {{ $policy->description }}
                </p>
            </div>

        </div>
    </div>

</div>

@endsection