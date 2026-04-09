@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h4 class="fw-bold">{{ $report->title }}</h4>

<p class="text-muted">
{{ $report->published_at->format('F d, Y') }} • 
{{ $report->views }} views
</p>

<p><strong>Author:</strong> {{ $report->user->name }}</p>

@if($report->image)
<img src="{{ asset('storage/'.$report->image) }}"
     class="img-fluid rounded mb-3">
@endif

<p style="line-height:1.8;">
{!! nl2br(e($report->description)) !!}
</p>

<hr>

<h6 class="fw-bold">Documents (1)</h6>

<div class="border p-3 rounded d-flex justify-content-between align-items-center">
<div>
<strong>Project End Report</strong><br>
<small class="text-muted">PDF</small>
</div>

<a href="{{ route('admin.reports.download',$report) }}"
   target="_blank"
   class="btn btn-danger btn-sm">
Download
</a>
</div>

<hr>

<div class="mt-3">
<p><strong>Published:</strong> {{ $report->published_at->format('F d, Y') }}</p>
<p><strong>Views:</strong> {{ $report->views }}</p>
<p><strong>Documents:</strong> 1 file</p>
</div>

</div>
</div>



</div>
@endsection