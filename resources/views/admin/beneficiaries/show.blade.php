{{-- resources/views/admin/beneficiaries/show.blade.php --}}
@extends('admin.dashboard')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Beneficiary Profile</h4>
            <div>
                <a href="{{ route('beneficiaries.edit', $beneficiary->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('beneficiaries.index') }}" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="row">
                {{-- Photo --}}
                <div class="col-md-3 text-center">
                    @if($beneficiary->photo)
                        <img src="{{ asset('storage/'.$beneficiary->photo) }}" 
                             class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                    @else
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto"
                             style="width: 150px; height: 150px; font-size: 48px; color: white;">
                            {{ substr($beneficiary->full_name, 0, 1) }}
                        </div>
                    @endif
                </div>
                
                {{-- Information --}}
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Full Name</label>
                            <p class="fw-bold">{{ $beneficiary->full_name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Father Name</label>
                            <p class="fw-bold">{{ $beneficiary->father_name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Date of Birth</label>
                            <p>{{ $beneficiary->date_of_birth->format('d M Y') }} (Age: {{ $beneficiary->age }} years)</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Gender</label>
                            <p>{{ ucfirst($beneficiary->gender) }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Tazkira Number</label>
                            <p>{{ $beneficiary->tazkira_number }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Phone Number</label>
                            <p>{{ $beneficiary->phone_number ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Location</label>
                            <p>
                                {{ $beneficiary->province->name }}, 
                                {{ $beneficiary->district->name }}
                                @if($beneficiary->village)
                                    , {{ $beneficiary->village->name }}
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Registered By</label>
                            <p>{{ $beneficiary->registeredBy->first_name ?? '-' }} {{ $beneficiary->registeredBy->last_name ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Projects Section --}}
            <hr class="my-4">
            <h5 class="fw-bold mb-3">Related Projects</h5>
            
            @if($beneficiary->projects->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Project Title</th>
                                <th>Sector</th>
                                <th>Assigned Staff</th>
                                <th>Assistance Type</th>
                                <th>Assigned Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($beneficiary->projects as $project)
                            <tr>
                                <td>
                                    <a href="{{ route('projects.show', $project->id) }}">
                                        {{ $project->title }}
                                    </a>
                                </td>
                                <td>{{ $project->category->name ?? '-' }}</td>
                                <td>
                                    @php
                                        $staff = \App\Models\Staff::find($project->pivot->assigned_staff_id);
                                    @endphp
                                    {{ $staff->first_name ?? '' }} {{ $staff->last_name ?? '' }}
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst($project->pivot->assistance_type) }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($project->pivot->assigned_date)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $project->status == 'ongoing' ? 'success' : ($project->status == 'completed' ? 'primary' : 'warning') }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No projects assigned yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection