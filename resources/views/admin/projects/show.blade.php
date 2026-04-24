@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-3 px-md-4">

    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white border-bottom">
                    <h3 class="mb-0 fw-bold text-primary">{{ $project->title }}</h3>
                </div>

                <div class="card-body">

                    {{-- Project Basic Info --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-8">
                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <p class="mb-1 text-muted">Sector</p>
                                    <p class="fw-semibold">{{ $project->category->name ?? '-' }}</p>
                                </div>
                                <div class="col-sm-4">
                                    <p class="mb-1 text-muted">Donor</p>
                                    <p class="fw-semibold">{{ $project->donor->name ?? '-' }}</p>
                                </div>
                                <div class="col-sm-4">
                                    <p class="mb-1 text-muted">Status</p>
                                    <span class="badge {{ $project->status == 'ongoing' ? 'bg-success' : ($project->status == 'completed' ? 'bg-primary' : 'bg-warning text-dark') }}">{{ ucfirst($project->status) }}</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <p class="mb-1 text-muted">Project Duration</p>
                                    <p class="fw-semibold">{{ $project->start_date }} – {{ $project->end_date ?? 'Ongoing' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1 text-muted">Beneficiary Limit</p>
                                    <p class="fw-semibold">{{ number_format($project->beneficiaries_limit ?? $project->beneficiaries->count()) }} ({{ number_format($project->beneficiaries->count()) }} assigned)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            @if($project->image)
                                <img src="{{ asset('storage/'.$project->image) }}" class="img-fluid rounded shadow-sm mb-2" style="max-height: 180px;">
                            @else
                                <div class="border rounded p-4 text-muted">No Image Available</div>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h5 class="fw-bold">Full Description</h5>
                        <p class="text-muted">{{ $project->full_description }}</p>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold">Project Details</h5>
                        <p class="text-muted">{{ $project->details_text }}</p>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Implementation Areas</h5>
                        <div class="row g-2">
                            @foreach($project->provinces as $province)
                                <div class="col-lg-2 col-md-3 col-sm-4">
                                    <span class="badge bg-light text-dark border w-100 py-2">{{ $province->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- ========== BENEFICIARIES TABLE (Grouped by Beneficiary) ========== --}}
                    <div class="mt-5 pt-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-primary mb-0"><i class="bi bi-people me-2"></i> Beneficiaries List</h5>
                            <div class="col-md-3"><input type="text" id="beneficiarySearch" class="form-control form-control-sm" placeholder="Search beneficiaries..."></div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr><th>#</th><th>Beneficiary Details</th><th>Assigned Staff</th><th>Assistance Type</th><th>Notes</th></tr>
                                </thead>
                                <tbody id="beneficiariesList">
                                    @php
                                        $groupedAssignments = [];
                                        foreach($project->beneficiaryAssignments as $assignment) {
                                            $beneficiaryId = $assignment->beneficiary_id;
                                            if (!isset($groupedAssignments[$beneficiaryId])) {
                                                $groupedAssignments[$beneficiaryId] = [
                                                    'beneficiary' => $assignment->beneficiary,
                                                    'staff' => [],
                                                    'assistance_type' => $assignment->assistance_type,
                                                    'notes' => $assignment->notes
                                                ];
                                            }
                                            if ($assignment->assignedStaff) {
                                                $groupedAssignments[$beneficiaryId]['staff'][] = $assignment->assignedStaff;
                                            }
                                        }
                                        $counter = 1;
                                    @endphp
                                    @forelse($groupedAssignments as $item)
                                    @php $beneficiary = $item['beneficiary']; @endphp
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            <strong>{{ $beneficiary->full_name ?? '-' }}</strong><br>
                                            <small class="text-muted">Father: {{ $beneficiary->father_name ?? '-' }} | Tazkira: {{ $beneficiary->tazkira_number ?? '-' }}</small><br>
                                            <small>Location: {{ $beneficiary->province->name ?? '' }}{{ $beneficiary->district->name ? ', ' . $beneficiary->district->name : '' }}</small>
                                        </td>
                                        <td>
                                            @forelse($item['staff'] as $staff)
                                                <span class="badge bg-info mb-1 d-inline-block">{{ $staff->first_name }} {{ $staff->last_name }}</span><br>
                                                <small class="text-muted">{{ $staff->position ?? '' }}</small><br>
                                            @empty
                                                <span class="text-muted">Not assigned</span>
                                            @endforelse
                                        </td>
                                        <td>{{ $item['assistance_type'] ?? '-' }}</td>
                                        <td>{{ $item['notes'] ?? '-' }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No beneficiaries assigned to this project yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ========== STAFF TABLE ========== --}}
                    <div class="mt-5 pt-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-primary mb-0"><i class="bi bi-person-badge me-2"></i> Staff Members</h5>
                            <div class="col-md-3"><input type="text" id="staffSearch" class="form-control form-control-sm" placeholder="Search staff..."></div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr><th>#</th><th>Photo</th><th>Name</th><th>Position</th><th>Contact</th><th>Assigned Beneficiaries</th></tr>
                                </thead>
                                <tbody id="staffList">
                                    @php
                                        $staffMap = [];
                                        foreach($project->beneficiaryAssignments as $assignment) {
                                            if ($assignment->assignedStaff) {
                                                $staffId = $assignment->assignedStaff->id;
                                                if (!isset($staffMap[$staffId])) {
                                                    $staffMap[$staffId] = ['staff' => $assignment->assignedStaff, 'beneficiaries' => []];
                                                }
                                                if (!in_array($assignment->beneficiary->full_name, $staffMap[$staffId]['beneficiaries'])) {
                                                    $staffMap[$staffId]['beneficiaries'][] = $assignment->beneficiary->full_name;
                                                }
                                            }
                                        }
                                        $staffCounter = 1;
                                    @endphp
                                    @forelse($staffMap as $staffData)
                                    @php $staff = $staffData['staff']; @endphp
                                    <tr>
                                        <td>{{ $staffCounter++ }}</td>
                                        <td>
                                            @if($staff->photo)
                                                <img src="{{ asset('storage/'.$staff->photo) }}" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                            @else
                                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; color: white;">{{ substr($staff->first_name, 0, 1) }}{{ substr($staff->last_name, 0, 1) }}</div>
                                            @endif
                                        </td>
                                        <td><strong>{{ $staff->first_name }} {{ $staff->last_name }}</strong></td>
                                        <td>{{ $staff->position ?? '-' }}</td>
                                        <td>@if($staff->phone)📞 {{ $staff->phone }}<br>@endif @if($staff->email)✉️ {{ $staff->email }}@endif</td>
                                        <td>
                                            @foreach($staffData['beneficiaries'] as $beneficiary)
                                                <span class="badge bg-light text-dark border mb-1">{{ $beneficiary }}</span>
                                            @endforeach
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">No staff members assigned yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white text-end">
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Back to List</a>
                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-primary">Edit Project</a>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('beneficiarySearch')?.addEventListener('keyup', function() {
    let searchText = this.value.toLowerCase();
    document.querySelectorAll('#beneficiariesList tr').forEach(row => {
        if (row.cells && row.cells[1]) row.style.display = row.cells[1].textContent.toLowerCase().includes(searchText) ? '' : 'none';
    });
});
document.getElementById('staffSearch')?.addEventListener('keyup', function() {
    let searchText = this.value.toLowerCase();
    document.querySelectorAll('#staffList tr').forEach(row => {
        if (row.cells && row.cells[2]) row.style.display = row.cells[2].textContent.toLowerCase().includes(searchText) ? '' : 'none';
    });
});
</script>

<style>.table td { vertical-align: middle; }</style>
@endsection