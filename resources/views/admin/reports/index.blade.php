@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

<div class="card shadow-sm border-0">
<div class="card-header bg-white d-flex justify-content-between">
<h5 class="fw-bold mb-0">Reports</h5>
<a href="{{ route('admin.reports.create') }}" class="btn btn-primary btn-sm">
    + Add Report
</a>
</div>

<div class="card-body table-responsive">
<table class="table table-hover align-middle" id="example">
<thead>
<tr>
<th>Title</th>
<th>Date</th>
<th>Author</th>
<th>Views</th>
<th>Downloads</th>
<th>Status</th>
<th width="150">Actions</th>
</tr>
</thead>
<tbody>
@foreach($reports as $report)
<tr>
<td>{{ $report->title }}</td>
<td>{{ $report->published_at->format('M d, Y') }}</td>
<td>{{ $report->user->name }}</td>
<td>{{ $report->views }}</td>
<td>{{ $report->downloads }}</td>
<td>
<span class="badge bg-success">{{ ucfirst($report->status) }}</span>
</td>
<td>
<a href="{{ route('admin.reports.show',$report) }}" class="btn btn-sm btn-info">View</a>
<a href="{{ route('admin.reports.edit',$report) }}" class="btn btn-sm btn-warning">Edit</a>
</td>
</tr>
@endforeach
</tbody>
</table>


</div>
</div>
</div>
@endsection