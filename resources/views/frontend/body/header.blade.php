@php
    $setting = \App\Models\SiteSetting::first();
@endphp
<nav class="navbar navbar-expand-lg navbar-light" id="ftco-navbar">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="/">

    @if(!empty($setting->logo))
        <img src="{{ asset($setting->logo) }}" alt="logo" style="height:60px; width:60px; margin-right:10px;">
    @endif

   

</a>

<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="ftco-nav">

<ul class="navbar-nav ml-auto">

<!-- WHO WE ARE -->

<li class="nav-item dropdown who-we-are">

<a href="#who-we-are" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
Who We Are
</a>

<ul class="dropdown-menu custom-dropdown">

<li>
<a href="{{ route('about.index') }}" class="dropdown-item">
About Us
</a>
</li>

<li>
<a href="{{ route('leadership.index') }}" class="dropdown-item">
Our Leadership
</a>
</li>

<li>
<a href="{{route('director.message')}}" class="dropdown-item">
Message from the Director
</a>
</li>

<li>
<a href="{{ route('policies.index') }}" class="dropdown-item">
Our Policies
</a>
</li>

</ul>

</li>


<!-- WHAT WE DO -->
<!-- WHAT WE DO -->

<li class="nav-item dropdown">

    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
        What We Do
    </a>

    <ul class="dropdown-menu custom-dropdown">

        @foreach($categories as $category)
        <li>
            <a href="{{ route('category.projects', ['slug' => $category->slug]) }}" class="dropdown-item">
                {{ ucfirst($category->name) }}
            </a>
        </li>
        @endforeach

    </ul>

</li>

<!-- DONORS -->

<li class="nav-item dropdown">

<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
Donors
</a>

<ul class="dropdown-menu custom-dropdown">

<li>
<a class="dropdown-item" href="{{ route('donors.front') }}">
Our Donors
</a>
</li>

<li>
<a class="dropdown-item" href="{{ route('donors.front') }}#become-donor">
Become a Donor
</a>
</li>

</ul>

</li>


<!-- GET INVOLVED -->

<li class="nav-item dropdown">

<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
Get Involved
</a>

<ul class="dropdown-menu custom-dropdown">



<li>
<a class="dropdown-item" href="{{ route('jobs.index') }}">
Work With Us
</a>
</li>
<li>
<a class="dropdown-item" href="{{ route('frontend.procurement.index') }}">
Procurment
</a>
</li>
<li>
<a class="dropdown-item" href="{{route('contact.page')}}">
Volunteer
</a>
</li>

</ul>

</li>



<li class="nav-item dropdown">

<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
Latest
</a>

<ul class="dropdown-menu custom-dropdown">

<li>
<a class="dropdown-item" href="{{ route('blog.index') }}">
<i class="fa-solid fa-blog me-2"></i> Blog
</a>
</li>

<li>
<a class="dropdown-item" href="{{ route('reports.index') }}">
Reports
</a>
</li>

</ul>

</li>



<li class="nav-item"><a href="{{ route('contact.page') }}" class="nav-link">Contact Us</a></li>


<!-- ستاسو موجوده ګالري لینک -->
<li class="nav-item">
    <a href="{{ route('frontend.gallery') }}" class="nav-link">Gallery</a>
</li>
</ul>

</div>

</div>

</nav>
<style>

/* =========================
PROFESSIONAL STICKY HEADER
========================= */


/* =========================
STICKY HEADER
========================= */

#ftco-navbar{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;

    background: #ffffff;
    z-index: 9999;

    padding: 20px 0;

    /* Shadow always visible */
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

/* Logo */

.navbar-brand{
    font-size: 28px;
    font-weight: 700;
    color:#222 !important;
}

/* Nav links */

.navbar-nav .nav-link{
    color:#333 !important;
    font-weight:600;
    font-size:15px;
    padding:10px 14px !important;
    transition:0.3s;
}

.navbar-nav .nav-link:hover{
    color:#0047cc !important;
}

/* Dropdown */

.custom-dropdown{
    border:none;
    border-radius:10px;
    padding:10px 0;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

/* Mega Menu */

.mega-menu{
    border-radius:12px;
    box-shadow:0 20px 45px rgba(0,0,0,0.15);
}

/* Prevent content hiding under header */

body{
    padding-top:100px;
}


#ftco-navbar{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;

    background: #fcf9f9;
    z-index: 9999;

    padding: 18px 0; /* bigger height for logo */

    transition: all 0.3s ease;
}

/* Scroll Effect */
#ftco-navbar.scrolled{
    padding: 10px 0;
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
}
html {
    scroll-behavior: smooth;
}
/* Logo */
.navbar-brand{
    font-size: 28px;
    font-weight: 700;
    color:#1a1a1a !important;
}

/* Nav Links */

.navbar-nav .nav-link{
    color:#333 !important;
    font-weight:600;
    font-size:15px;
    padding:10px 14px !important;

    transition:all .25s ease;
}

.navbar-nav .nav-link:hover{
    color:#0047cc !important;
}

/* =========================
DROPDOWN STYLE
========================= */

.custom-dropdown{
    border:none;
    border-radius:10px;
    padding:10px 0;

    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

.custom-dropdown .dropdown-item{
    padding:10px 18px;
    font-weight:500;
}

.custom-dropdown .dropdown-item:hover{
    background:#f4f7ff;
    color:#0047cc;
}

/* =========================
MEGA MENU
========================= */

.mega-dropdown{
    position:relative;
}

.mega-menu{

    position:absolute;
    top:100%;
    left:0;

    width:700px;

    background:#fff;
    padding:25px;

    border-radius:12px;
    box-shadow:0 20px 45px rgba(0,0,0,0.12);

    opacity:0;
    visibility:hidden;

    transform:translateY(10px);
    transition:all .25s ease;

}

.mega-dropdown:hover .mega-menu{
    opacity:1;
    visibility:visible;
    transform:translateY(0);
}

/* Mega Items */

.mega-item{
    padding:8px 0;
}

.mega-item a{
    color:#333;
    font-weight:600;
    font-size:14px;
    text-decoration:none;
}

.mega-item a:hover{
    color:#0047cc;
}

/* =========================
PAGE OFFSET (important)
========================= */

body{
    padding-top:90px;
}

/* =========================
MOBILE
========================= */

@media(max-width:991px){

.mega-menu{
    position:static;
    width:100%;
    box-shadow:none;
    padding:10px;
    opacity:1;
    visibility:visible;
    transform:none;
}

}

</style>

<script>

window.addEventListener("scroll", function(){

let navbar = document.getElementById("ftco-navbar");

if(window.scrollY > 50){
navbar.classList.add("scrolled");
}else{
navbar.classList.remove("scrolled");
}

});

</script>