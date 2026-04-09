@extends('frontend.master')

@section('home')

<div class="container py-5">

<!-- =========================
PAGE TITLE
========================== -->

<div class="text-center mb-5">

<h1 class="fw-bold display-5">
Our Donors
</h1>

<p class="lead text-muted col-md-8 mx-auto">

We are deeply grateful to our partners and donors who make our work possible.  
Through their generous support, our organization delivers impactful programs in
<strong>Health, Education, Agriculture, and Social Services</strong>,
helping create lasting positive change for children, families, and communities across Afghanistan.

</p>

</div>


<!-- =========================
PARTNERS TEXT
========================== -->

<div class="text-center mb-4">

<h3 class="fw-bold">
Our Valued Partners
</h3>

<p class="text-muted col-md-7 mx-auto">

These organizations and individuals support our mission to create
positive change for children and communities.

</p>

</div>



<!-- =========================
DONOR LOGOS
========================== -->

<div class="row g-4">

@foreach($donors as $donor)

<div class="col-lg-3 col-md-4 col-sm-6">

<div class="donor-card">

<img src="{{ asset('storage/'.$donor->photo) }}" class="img-fluid">

</div>

</div>

@endforeach

</div>



<!-- =========================
PARTNER WITH US
========================== -->

<div class="partner-box text-center mt-5" id="become-donor">

<h2 class="fw-bold mb-3">

🤝 Partner With Us

</h2>

<h4 class="fw-semibold mb-3">

Become a Donor

</h4>

<p class="text-muted col-md-7 mx-auto">

Join us in creating lasting change for children and communities across Afghanistan.
Your support enables us to expand our programs in health, education,
agriculture, and social development.

</p>

<div class="mt-4">

<a href="#become-donor" class="btn btn-success btn-lg px-4 me-3">
Donate Now
</a>

<a href="/contact" class="btn btn-outline-dark btn-lg px-4">
Contact Us
</a>

</div>

</div>



</div>



<style>
/* ===========================
DONORS PAGE STYLES
=========================== */

/* General page padding and container */
.container.py-5 {
    padding-top: 80px;
    padding-bottom: 80px;
}

/* Page headings */
h1.display-5 {
    font-weight: 700;
    color: #0d6efd; /* Primary color */
    margin-bottom: 1rem;
}

h3.fw-bold {
    font-weight: 700;
    color: #343a40;
    margin-bottom: 0.75rem;
}

/* Lead paragraphs */
p.lead, p.text-muted {
    font-size: 1.05rem;
    line-height: 1.7;
    color: #6c757d;
}

/* Donor Card */
.donor-card {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 150px;
    position: relative;
}

.donor-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
}

.donor-card img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Full cover, no cropping issues */
    transition: transform 0.4s ease;
}

.donor-card img:hover {
    transform: scale(1.05);
}

html {
    scroll-behavior: smooth;
}

/* Partner Box */
.partner-box {
    background: #f8fafc;
    padding: 60px;
    border-radius: 16px;
    text-align: center;
    margin-top: 80px;
}

.partner-box h2.fw-bold {
    color: #0d6efd;
    font-weight: 700;
}

.partner-box h4.fw-semibold {
    color: #495057;
    margin-bottom: 1rem;
}

.partner-box p {
    font-size: 1rem;
    line-height: 1.7;
    color: #6c757d;
    margin-bottom: 1.5rem;
}

/* Buttons */
.partner-box a.btn {
    padding: 12px 30px;
    font-size: 1.05rem;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.partner-box a.btn-success {
    background: #198754;
    border: none;
}

.partner-box a.btn-success:hover {
    background: #157347;
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.partner-box a.btn-outline-dark {
    border-width: 2px;
    color: #212529;
}

.partner-box a.btn-outline-dark:hover {
    background: #212529;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

/* Responsive adjustments */
@media (max-width: 768px){
    .donor-card {
        height: 120px;
    }
    .partner-box {
        padding: 40px 20px;
    }
}

@media (max-width: 576px){
    h1.display-5 {
        font-size: 2rem;
    }
    h3.fw-bold {
        font-size: 1.5rem;
    }
    .partner-box a.btn {
        width: 100%;
        margin-bottom: 10px;
    }
}

</style>

<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target){
            window.scrollTo({
                top: target.offsetTop - 70, // optional offset for fixed header
                behavior: 'smooth'
            });
        }
    });
});
</script>

@endsection