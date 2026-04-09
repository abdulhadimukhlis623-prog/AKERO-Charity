@extends('frontend.master')

@section('home')

<link rel="stylesheet" href="{{ asset('frontend/css/about.css') }}">
<!-- ================= HERO ================= -->
<section class="about-hero">
<div class="container">
    <span class="ellipse-title">Our Story</span>
    <h1 class="hero-title">{{ $about->title }}</h1>
    <p class="about-description">{{ $about->description }}</p>

    @if($about->video)
    <div class="about-video mt-4">
        <video controls>
            <source src="{{ asset('uploads/about/'.$about->video) }}">
        </video>
    </div>
    @endif
</div>
</section>

<!-- ================= FOUNDATION ================= -->
<section>
<div class="container text-center section-heading" >
    <span class="ellipse-title">Our Foundation</span>
    <h2>What Drives Our Mission</h2>
    <p>The principles that drive our mission forward</p>

    <div class="row mt-5" style="color: #fff;">
        <div class="col-md-6 mb-4">
            <div class="mv-card" style="background-image:url('{{ asset('uploads/about/'.$about->mission_image) }}')">
                <div class="mv-content">
                    <h4>{{ $about->mission_title }}</h4>
                    <p>{{ $about->mission_description }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="mv-card" style="background-image:url('{{ asset('uploads/about/'.$about->vision_image) }}')">
                <div class="mv-content">
                    <h4>{{ $about->vision_title }}</h4>
                    <p>{{ $about->vision_description }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- GOAL -->
    <div class="row mt-5">
        <div class="col-12">
            <span class="ellipse-title">Our Goal</span>
            <div class="goal-card mt-4" style="background-image:url('{{ asset('uploads/about/'.$about->goal_image) }}')">
                <div class="goal-content">
                    <h4>{{ $about->goal_title }}</h4>
                    <p>{{ $about->goal_description }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<!-- ================= PRINCIPLES ================= -->
<section class="bg-light">
<div class="container text-center section-heading">
    <span class="ellipse-title">Our Principles</span>
    <h2>Core Values</h2>
    <p>The principles that guide everything we do</p>

    <div class="row mt-5">
        @foreach($about->principles as $p)
        <div class="col-md-4 mb-4">
            <div class="principle-card">
                <h5>✔ {{ $p->name }}</h5>
                <p>{{ $p->description }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
</section>

<!-- ================= PROGRAMS ================= -->
<section>
<div class="container text-center section-heading">
    <span class="ellipse-title">Our Programs</span>
    <h2>What We Do</h2>
    <p>Comprehensive services across multiple sectors</p>

    <div class="program-card mt-4">
        <p>
            We deliver integrated humanitarian, educational, healthcare,
            and development programs designed to uplift communities
            and create sustainable impact across Afghanistan.
        </p>
    </div>
</div>
</section>

<!-- ================= IMPACT ================= -->
<section class="bg-light">
<div class="container text-center section-heading">
    <span class="ellipse-title">Our Impact</span>
    <h2>Key Achievements in {{ $currentYear }}</h2>
    <p>Remarkable milestones that solidify our reputation as a leading humanitarian organization</p>

    <div class="row mt-5">
        @foreach($achievements as $a)
        <div class="col-md-6 mb-4">
            <div class="impact-card">
                <h5>{{ $a->title }}</h5>
                <p>{{ $a->description }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
</section>

<!-- ================= NUMBERS ================= -->
<section class="numbers text-center">
<div class="container section-heading">
    <span class="ellipse-title">By the Numbers</span>
    <p>Our impact in numbers</p>

    <div class="row mt-4">
        <div class="col-md-3 col-6 mb-4"><h2>19+</h2><p>Years of Service</p></div>
        <div class="col-md-3 col-6 mb-4"><h2>34</h2><p>Provinces</p></div>
        <div class="col-md-3 col-6 mb-4"><h2>17M+</h2><p>Beneficiaries</p></div>
        <div class="col-md-3 col-6 mb-4"><h2>500K+</h2><p>Volunteers</p></div>
    </div>
</div>
</section>

<!-- ================= CTA ================= -->
<section class="cta-section">
<div class="container">
    <h2 class="fw-bold">Join Our Mission</h2>
    <p class="mt-3">
        Together, we can create a brighter future for children and communities across Afghanistan
    </p>

    <a href="#" class="btn btn-primary me-3">Get Involved</a>
    <a href="{{ url('/contact-us') }}" class="btn btn-outline-light">Contact Us</a>
</div>
</section>

@endsection