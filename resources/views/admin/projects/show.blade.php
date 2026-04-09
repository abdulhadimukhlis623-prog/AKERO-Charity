@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-3 px-md-4">

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">

            <div class="card shadow-sm border-0">

                {{-- Header --}}
                <div class="card-header bg-white border-bottom">
                    <h3 class="mb-0 fw-bold text-primary">
                        {{ $project->title }}
                    </h3>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        {{-- Left Info --}}
                        <div class="col-md-8">

                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <p class="mb-1 text-muted">Sector</p>
                                    <p class="fw-semibold">{{ $project->category->name }}</p>
                                </div>

                                <div class="col-sm-6">
                                    <p class="mb-1 text-muted">Donor</p>
                                    <p class="fw-semibold">{{ $project->donor->name }}</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <p class="mb-1 text-muted">Status</p>
                                    <span class="badge 
                                        {{ $project->status == 'ongoing' ? 'bg-success' : ($project->status == 'completed' ? 'bg-primary' : 'bg-warning text-dark') }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </div>

                                <div class="col-sm-6">
                                    <p class="mb-1 text-muted">Beneficiaries</p>
                                    <p class="fw-semibold">
                                        {{ number_format($project->beneficiaries) }}
                                    </p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <p class="mb-1 text-muted">Project Duration</p>
                                <p class="fw-semibold">
                                    {{ $project->start_date }} –
                                    {{ $project->end_date ?? 'Ongoing' }}
                                </p>
                            </div>

                        </div>

                        {{-- Right Image --}}
                        <div class="col-md-4 text-center">
                            @if($project->image)
                                <img src="{{ asset('storage/'.$project->image) }}"
                                     class="img-fluid rounded shadow-sm mb-2"
                                     style="max-height: 220px;">
                            @else
                                <div class="border rounded p-4 text-muted">
                                    No Image Available
                                </div>
                            @endif
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="mb-4">
                        <h5 class="fw-bold">Full Description</h5>
                        <p class="text-muted mb-0">
                            {{ $project->full_description }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold">Project Details</h5>
                        <p class="text-muted mb-0">
                            {{ $project->details_text }}
                        </p>
                    </div>

                    <hr>

                    <div>
                        <h5 class="fw-bold mb-3">Implementation Areas</h5>

                        <div class="row g-2">
                            @foreach($project->provinces as $province)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <span class="badge bg-light text-dark border w-100 py-2">
                                        {{ $province->name }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="card-footer bg-white text-end">
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                        Back to List
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection