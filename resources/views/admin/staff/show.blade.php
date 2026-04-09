@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>
                        Staff Details
                    </h5>
                </div>

                <div class="card-body">

                    {{-- Staff Photo --}}
                    @if($staff->photo)
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/'.$staff->photo) }}"
                                 class="rounded-circle shadow"
                                 width="120"
                                 height="120"
                                 style="object-fit: cover;">
                        </div>
                    @endif

                    {{-- Staff Information --}}
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <strong>Name:</strong>
                            {{ $staff->first_name }} {{ $staff->last_name }}
                        </li>

                        <li class="list-group-item">
                            <strong>Position:</strong>
                            {{ $staff->position }}
                        </li>

                        <li class="list-group-item">
                            <strong>Phone:</strong>
                            {{ $staff->phone }}
                        </li>

                        <li class="list-group-item">
                            <strong>Email:</strong>
                            {{ $staff->email }}
                        </li>

                        <li class="list-group-item">
                            <strong>Province:</strong>
                            {{ $staff->province->name ?? '' }}
                        </li>

                        <li class="list-group-item">
                            <strong>District:</strong>
                            {{ $staff->district->name ?? '' }}
                        </li>

                        <li class="list-group-item">
                            <strong>Salary:</strong>
                            {{ $staff->salary }}
                        </li>

                        <li class="list-group-item">
                            <strong>Status:</strong>
                            @if($staff->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </li>
                    </ul>

                </div>

                <div class="card-footer bg-white text-end">
                    <a href="{{ route('admin.staff.index') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
