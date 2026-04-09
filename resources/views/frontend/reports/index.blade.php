@extends('frontend.master')

@section('home')

<div class="container py-5">

<div class="text-center mb-5">

<h1 class="fw-bold display-5">Reports</h1>

<p class="text-muted col-md-7 mx-auto">
Explore our comprehensive reports on programs, impact assessments,
financial transparency, and organizational updates
</p>

<hr class="w-25 mx-auto">

</div>


<div class="row g-4">

{{-- FEATURED REPORT --}}
@if($featured)

<div class="col-lg-8">

<div class="card report-card h-100 shadow-sm border-0">

<img src="{{ asset('storage/'.$featured->image) }}" class="report-img">

<div class="card-body">

<div class="d-flex justify-content-between text-muted small mb-2">

<span><i class="bi bi-calendar"></i> {{ $featured->published_at }}</span>

<span><i class="bi bi-eye"></i> {{ $featured->views }}</span>

</div>

<h4 class="fw-bold">

{{ $featured->title }}

</h4>

<p class="text-muted">

{{ Str::limit($featured->description,200) }}

</p>

<div class="d-flex justify-content-between align-items-center">

<div class="small text-muted">

<i class="bi bi-person"></i>
{{ $featured->user->name }}

</div>

<div>

<a href="{{ route('reports.show',$featured->id) }}" class="btn btn-outline-primary btn-sm">
<i class="bi bi-eye"></i> View
</a>

<a href="{{ route('reports.download',$featured->id) }}" class="btn btn-success btn-sm">
<i class="bi bi-download"></i> Download
</a>

</div>

</div>

</div>

</div>

</div>

@endif



{{-- SECOND REPORT --}}

@if(isset($others[0]))

<div class="col-lg-4 mt-9">
<div class="card report-card h-100 shadow-sm border-0">

<img src="{{ asset('storage/'.$others[0]->image) }}" class="report-img">

<div class="card-body">

<div class="small text-muted mb-2">

<i class="bi bi-calendar"></i> {{ $others[0]->published_at }}

<span class="ms-3">
<i class="bi bi-eye"></i> {{ $others[0]->views }}
</span>

</div>

<h5 class="fw-bold">

{{ $others[0]->title }}

</h5>

<p class="text-muted">

{{ Str::limit($others[0]->description,120) }}

</p>

<div class="d-flex justify-content-between align-items-center">

<small>
<i class="bi bi-person"></i>
{{ $others[0]->user->name }}
</small>

<div>

<a href="{{ route('reports.show',$others[0]->id) }}" class="btn btn-sm btn-outline-primary">
<i class="bi bi-eye"></i>
</a>

<a href="{{ route('reports.download',$others[0]->id) }}" class="btn btn-sm btn-success">
<i class="bi bi-download"></i>
</a>

</div>

</div>

</div>

</div>

</div>

@endif


{{-- OTHER REPORTS --}}

@foreach($others->slice(1) as $report)

<div class="col-lg-4 col-md-6">

<div class="card report-card shadow-sm border-0 h-100">

<img src="{{ asset('storage/'.$report->image) }}" class="report-img">

<div class="card-body">

<div class="small text-muted mb-2">

<i class="bi bi-calendar"></i> {{ $report->published_at }}

<span class="ms-3">
<i class="bi bi-eye"></i> {{ $report->views }}
</span>

</div>

<h5 class="fw-bold">

{{ $report->title }}

</h5>

<p class="text-muted">

{{ Str::limit($report->description,120) }}

</p>

<div class="d-flex justify-content-between align-items-center">

<small>
<i class="bi bi-person"></i>
{{ $report->user->name }}
</small>

<div>

<a href="{{ route('reports.show',$report->id) }}" class="btn btn-sm btn-outline-primary">
<i class="bi bi-eye"></i>
</a>

<a href="{{ route('reports.download',$report->id) }}" class="btn btn-sm btn-success">
<i class="bi bi-download"></i>
</a>

</div>

</div>

</div>

</div>

</div>

@endforeach


</div>
</div>

<style>
.col-lg-4{
padding-top:35px;
}
/* PAGE HEADER */
.container h1{
    font-weight:700;
    letter-spacing:1px;
}

.container hr{
    height:3px;
    border:none;
    background:linear-gradient(90deg,#0d6efd,#20c997);
    border-radius:20px;
}


/* REPORT CARD */
.report-card{
    border-radius:14px;
    overflow:hidden;
    transition:all .4s ease;
    background:#fff;
    position:relative;
}

.report-card:hover{
    transform:translateY(-10px);
    box-shadow:0 25px 50px rgba(0,0,0,0.12);
}


/* IMAGE */
.report-img{
    width:100%;
    height:230px;
    object-fit:cover;
    transition:transform .5s ease;
}

.report-card:hover .report-img{
    transform:scale(1.08);
}


/* IMAGE OVERLAY */
.report-card::after{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:230px;
    background:linear-gradient(to bottom,rgba(0,0,0,0) 40%,rgba(0,0,0,.3));
    pointer-events:none;
}


/* CARD BODY */
.card-body{
    padding:22px;
}


/* TITLE */
.report-card h4,
.report-card h5{
    line-height:1.4;
    transition:color .3s;
}

.report-card:hover h4,
.report-card:hover h5{
    color:#0d6efd;
}


/* TEXT */
.report-card p{
    font-size:14px;
    line-height:1.6;
}


/* META INFO */
.report-card .small{
    font-size:13px;
}


/* BUTTONS */
.btn{
    border-radius:30px;
    font-size:13px;
    padding:6px 14px;
    transition:all .3s ease;
}


/* VIEW BUTTON */
.btn-outline-primary{
    border:2px solid #0d6efd;
}

.btn-outline-primary:hover{
    background:#0d6efd;
    color:#fff;
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(13,110,253,0.4);
}


/* DOWNLOAD BUTTON */
.btn-success{
    background:#20c997;
    border:none;
}

.btn-success:hover{
    background:#17b589;
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(32,201,151,.4);
}


/* ICON STYLE */
.bi{
    margin-right:4px;
}


/* FEATURED CARD SPECIAL STYLE */
.col-lg-8 .report-card{
    border:1px solid rgba(0,0,0,0.04);
}

.col-lg-8 .report-img{
    height:320px;
}


/* MOBILE RESPONSIVE */
@media (max-width:768px){

.report-img{
height:200px;
}

.col-lg-8 .report-img{
height:220px;
}

}

</style>
@endsection