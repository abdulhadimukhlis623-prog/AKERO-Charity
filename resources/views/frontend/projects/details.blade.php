@extends('frontend.master')
@section('home')
<link rel="stylesheet" href="{{ asset('frontend/css/project/projectdetails.css') }}">


<div class="project-page">

<div class="container py-5">

<!-- Breadcrumb -->
<nav class="breadcrumb-box mb-4">
<a href="{{ url('/') }}">Home</a>
<span>/</span>
<a href="{{ route('category.projects',$project->category->slug) }}">{{ $project->category->name }}</a>
<span>/</span>
<span class="active">{{ $project->title }}</span>
</nav>

<!-- HERO SECTION -->
<div class="row align-items-center hero-section">

<div class="col-lg-6 hero-text">

<h1 class="project-title">{{ $project->title }}</h1>

<p class="project-description">
{{ $project->full_description }}
</p>

<div class="row stats">

<div class="col-6">
<div class="stat-box">
<i class="bi bi-people-fill"></i>
<h4>{{ number_format($project->beneficiaries) }}</h4>
<span>Beneficiaries</span>
</div>
</div>

<div class="col-6">
<div class="stat-box">
<i class="bi bi-calendar-event"></i>
<h4>
{{ \Carbon\Carbon::parse($project->start_date)->format('Y') }}
-
{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y') : 'Ongoing' }}
</h4>
<span>Duration</span>
</div>
</div>

</div>
</div>

<div class="col-lg-6 hero-image">

<div class="image-box">
<img src="{{ asset('storage/'.$project->image) }}">
</div>

</div>

</div>

<!-- DETAILS SECTION -->
<div class="row mt-5">

<div class="col-lg-8">

<div class="card-box">
<h3><i class="bi bi-file-text"></i> Project Details</h3>
<p>{{ $project->details_text }}</p>
</div>

</div>

<div class="col-lg-4 sidebar">

<div class="info-box">
<i class="bi bi-building"></i>
<h6>Donor</h6>
<p>{{ $project->donor->name }}</p>
</div>

<div class="info-box">
<i class="bi bi-clock-history"></i>
<h6>Duration</h6>

<p>
{{ \Carbon\Carbon::parse($project->start_date)->diffInDays($project->end_date ?? now()) }}
Days
</p>
<h6>Status</h6>
<span class="status {{ $project->status }}">
{{ $project->status }}
</span>

</div>

</div>

</div>

<!-- IMPLEMENTATION AREA -->
<div class="row mt-4">

<div class="col-lg-8">

<div class="card-box">
<h4><i class="bi bi-geo-alt-fill"></i> Implementation Areas</h4>

@foreach($project->provinces as $province)
<span class="area-badge" style="color:black">{{ $province->name }}</span>
@endforeach

</div>

</div>

<div class="col-lg-4">

<div class="support-box">

<h5>Support This Project</h5>

<p>
Your contribution helps us reach more beneficiaries and create lasting impact.
</p>

<a href="#" class="btn-donate">
Donate Now
</a>

</div>

</div>

</div>

<hr class="section-divider">


<!-- RELATED PROJECTS -->

<div class="related-section">

<h3 class="related-title">
<i class="bi bi-diagram-3-fill"></i>
Related Projects
</h3>

<p class="related-subtitle">
Explore other projects in the {{ $project->category->name }} thematic area
</p>

<div class="row">

@foreach($relatedProjects as $rel)

<div class="col-lg-4 col-md-6 col-sm-12">

<div class="project-card">

<div class="card-image">

<img src="{{ asset('storage/'.$rel->image) }}" alt="{{ $rel->title }}">

</div>

<div class="card-content">

<h5 class="project-name">
{{ $rel->title }}
</h5>

<p class="project-desc">
{{ Str::limit($rel->short_description,100) }}
</p>

<div class="project-info">

<div class="beneficiaries">

<i class="bi bi-people-fill"></i>

<span class="beneficiary-count">
{{ number_format($rel->beneficiaries) }}
</span>

<span class="beneficiary-label">
Beneficiaries
</span>

</div>

<a href="{{ route('project.details',$rel->slug) }}" class="view-btn">

View Project

<i class="bi bi-arrow-right"></i>

</a>

</div>

</div>

</div>

</div>

@endforeach

</div>

</div>


</div>

@endsection