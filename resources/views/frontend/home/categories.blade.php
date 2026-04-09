<style>
    /* PROGRAM SECTION */

.program-card{
text-decoration:none;
display:block;
}

.program-card-inner{
border:none;
border-radius:12px;
overflow:hidden;
transition:all .4s ease;
box-shadow:0 8px 25px rgba(0,0,0,0.1);
}

.program-card-inner:hover{
transform:translateY(-10px) scale(1.02);
box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

/* IMAGE */
.program-image{
height:280px;
background-size:cover;
background-position:center;
background-repeat:no-repeat;
display:flex;
align-items:center;
justify-content:center;
position:relative;
transition:all .4s ease;
}

/* OVERLAY */

.program-overlay{
background:rgba(0,0,0,0.45);
color:white;
padding:25px;
width:100%;
height:100%;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
text-align:center;
}

/* TITLE */

.program-overlay h4{
font-weight:700;
font-size:24px;
color:white;
margin-bottom:10px;
}

/* DESCRIPTION */

.program-overlay p{
font-size:16px;
color:white;
max-width:90%;
}

/* BUTTON */

.program-btn{
width:100%;
border-radius:0;
padding:14px;
font-weight:600;
background:#0d6efd;
color:white;
transition:all .3s ease;
}

.program-btn:hover{
background:#084298;
color:white;
}

/* RESPONSIVE */

@media(max-width:992px){

.program-image{
height:240px;
}

}

@media(max-width:576px){

.program-image{
height:220px;
}

.program-overlay h4{
font-size:18px;
}

}
.programs-section{
    background-color: #fbfcfd;
}
</style>

<section class="programs-section py-5">

<div class="container">

<div class="text-center mb-5">
<h2 class="fw-bold">Our Programs</h2>
<p class="text-muted">
Explore our key program areas and initiatives making real impact.
</p>
</div>

<div class="row g-4">

@foreach($categories as $category)

<div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">

<a href="{{ route('category.projects',$category->slug) }}" class="program-card">

<div class="card program-card-inner">

<div class="program-image"
style="background-image:url('{{ asset('storage/'.$category->image) }}')">

<div class="program-overlay">

<h4>{{ $category->name }}</h4>

<p>
{{ Str::limit($category->description,120) }}
</p>

</div>

</div>

<div class="card-body p-0">

<a href="{{ route('category.projects',$category->slug) }}"
class="btn program-btn">
View Program Details
</a>

</div>

</div>

</a>

</div>

@endforeach

</div>

</div>

</section>