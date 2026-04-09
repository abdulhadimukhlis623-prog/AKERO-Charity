@extends('frontend.master')

@section('home')

<div class="container report-page py-5">

<!-- BREADCRUMB -->
<nav class="report-breadcrumb mb-4">
<a href="/">Home</a>
<span>/</span>
<a href="{{ route('reports.index') }}">Reports</a>
<span>/</span>
<span class="active">{{ $report->title }}</span>
</nav>


<div class="row g-5">

<!-- LEFT CONTENT -->
<div class="col-lg-8">

<h1 class="report-title">
{{ $report->title }}
</h1>

<div class="report-meta">

<span>
<i class="bi bi-calendar"></i>
{{ $report->published_at }}
</span>

<span>
<i class="bi bi-eye"></i>
{{ $report->views }} Views
</span>

<span>
<i class="bi bi-person"></i>
{{ $report->user->name }}
</span>

</div>


<p class="report-description">
{{ $report->description }}
</p>


<a href="{{ route('reports.download',$report->id) }}" class="btn download-btn">

<i class="bi bi-download"></i>
Download Full Report

</a>

</div>


<!-- RIGHT SIDEBAR -->
<div class="col-lg-4">

<div class="report-image-box">

<img src="{{ asset('storage/'.$report->image) }}">

</div>


<div class="report-info-card">

<h5>Report Information</h5>

<div class="info-item">
<i class="bi bi-calendar"></i>
<span>Published</span>
<strong>{{ $report->published_at }}</strong>
</div>

<div class="info-item">
<i class="bi bi-eye"></i>
<span>Views</span>
<strong>{{ $report->views }}</strong>
</div>

<div class="info-item">
<i class="bi bi-download"></i>
<span>Downloads</span>
<strong>{{ $report->downloads }}</strong>
</div>

</div>

</div>

</div>

</div>

@endsection

<style>
    /* PAGE BACKGROUND */
.report-page{
background:#f8f9fb;
}

/* BREADCRUMB */

.report-breadcrumb{
font-size:14px;
color:#777;
}


.download-btn{
display:flex;
align-items:center;
justify-content:center;
width:100%;

background:linear-gradient(135deg,#0d6efd,#1da1f2);

padding:15px;
font-size:16px;

border-radius:50px;

color:#fff;
font-weight:600;

transition:.3s;
}

.download-btn:hover{

transform:translateY(-4px);

box-shadow:0 15px 40px rgba(0,0,0,0.2);

}

.report-breadcrumb a{
text-decoration:none;
color:#0d6efd;
font-weight:500;
}

.report-breadcrumb span{
margin:0 6px;
}

.report-breadcrumb .active{
color:#333;
font-weight:600;
}


/* TITLE */

.report-title{
font-size:36px;
font-weight:700;
line-height:1.4;
margin-bottom:15px;
color:#1a1a1a;
}


/* META INFO */

.report-meta{
display:flex;
flex-wrap:wrap;
gap:20px;
font-size:14px;
color:#777;
margin-bottom:25px;
}

.report-meta i{
color:#0d6efd;
margin-right:6px;
}


/* DESCRIPTION */

.report-description{
font-size:18px;
line-height:1.8;
color:#555;
margin-bottom:30px;
}


/* DOWNLOAD BUTTON */

.download-btn{
background:linear-gradient(45deg,#0d6efd,#3d8bfd);
color:#fff;
padding:12px 26px;
border-radius:40px;
font-weight:600;
font-size:15px;
box-shadow:0 10px 25px rgba(13,110,253,0.25);
transition:all .35s ease;
}

.download-btn i{
margin-right:8px;
}

.download-btn:hover{
transform:translateY(-3px);
box-shadow:0 15px 35px rgba(13,110,253,0.35);
color:#fff;
}


/* IMAGE BOX */

.report-image-box{
border-radius:14px;
overflow:hidden;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
margin-bottom:25px;
}

.report-image-box img{
width:100%;
height:260px;
object-fit:cover;
transition:transform .4s;
}

.report-image-box:hover img{
transform:scale(1.05);
}


/* INFO CARD */

.report-info-card{
background:#fff;
padding:25px;
border-radius:14px;
box-shadow:0 10px 30px rgba(0,0,0,0.07);
}

.report-info-card h5{
font-weight:700;
margin-bottom:20px;
border-bottom:2px solid #f1f1f1;
padding-bottom:10px;
}


/* INFO ITEMS */

.info-item{
display:flex;
align-items:center;
justify-content:space-between;
margin-bottom:15px;
font-size:14px;
}

.info-item i{
color:#0d6efd;
margin-right:8px;
}

.info-item span{
color:#666;
flex:1;
margin-left:8px;
}

.info-item strong{
font-weight:600;
}


/* RESPONSIVE */

@media (max-width:992px){

.report-title{
font-size:28px;
}

.report-description{
font-size:16px;
}

.report-image-box img{
height:220px;
}

}


@media (max-width:768px){

.report-meta{
gap:10px;
font-size:13px;
}

.download-btn{
width:100%;
text-align:center;
}

.report-image-box img{
height:200px;
}

}
</style>