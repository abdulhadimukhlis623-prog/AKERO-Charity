@extends('frontend.master')

@section('home')
<link rel="stylesheet" href="{{ asset('frontend/css/about.css') }}">
<!-- ================= HERO SECTION ================= -->
<section class="about-hero">
    <div class="container">
        <div class="hero-content text-center">
            <span class="ellipse-title">Our Story</span>
            <h1 class="hero-title display-3 fw-bold mt-3">{{ $about->title }}</h1>
            <p class="about-description lead mx-auto">{{ $about->description }}</p>

            @if($about->video)
            <div class="about-video-wrapper mt-5">
                <div class="video-container">
                    <video controls poster="{{ asset('uploads/about/'.$about->video_thumbnail ?? '') }}">
                        <source src="{{ asset('uploads/about/'.$about->video) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- ================= FOUNDATION SECTION ================= -->
<section class="foundation-section">
    <div class="container">
        <div class="text-center section-heading">
            <span class="ellipse-title">Our Foundation</span>
            <h2 class="display-5 fw-semibold">What Drives Our Mission</h2>
            <p class="text-muted">The core elements that guide our organization</p>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-lg-6">
                <div class="mv-card h-100" style="background-image:url('{{ asset('uploads/about/'.$about->mission_image) }}')">
                    <div class="mv-overlay"></div>
                    <div class="mv-content">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-bullseye fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-white">{{ $about->mission_title }}</h3>
                        <p class="text-white-50">{{ $about->mission_description }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mv-card h-100" style="background-image:url('{{ asset('uploads/about/'.$about->vision_image) }}')">
                    <div class="mv-overlay"></div>
                    <div class="mv-content">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-eye fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-white">{{ $about->vision_title }}</h3>
                        <p class="text-white-50">{{ $about->vision_description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- GOAL CARD -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="goal-card" style="background-image:url('{{ asset('uploads/about/'.$about->goal_image) }}')">
                    <div class="goal-overlay"></div>
                    <div class="goal-content text-center">
                        <span class="ellipse-title bg-white text-dark px-3 py-1 rounded-pill">Our Goal</span>
                        <h3 class="fw-bold mt-4 display-6 text-white">{{ $about->goal_title }}</h3>
                        <p class="lead mx-auto text-white-50">{{ $about->goal_description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= PRINCIPLES SECTION ================= -->
<section class="principles-section">
    <div class="container">
        <div class="text-center section-heading">
            <span class="ellipse-title">Our Principles</span>
            <h2 class="display-5 fw-semibold">Core Values</h2>
            <p class="text-muted">The principles that guide everything we do</p>
        </div>

        <div class="row g-4 mt-4">
            @foreach($about->principles as $p)
            <div class="col-md-4">
                <div class="principle-card h-100 text-center">
                    <div class="principle-icon mb-3">
                        <i class="bi bi-check-circle-fill fs-1 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">{{ $p->name }}</h5>
                    <p class="text-muted">{{ $p->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= PROGRAMS SECTION ================= -->
<section class="programs-section bg-light">
    <div class="container">
        <div class="text-center section-heading">
            <span class="ellipse-title">Our Programs</span>
            <h2 class="display-5 fw-semibold">What We Do</h2>
            <p class="text-muted">Comprehensive services across multiple sectors</p>
        </div>

        <div class="program-card-wrapper mt-5">
            <div class="program-card text-center p-5">
                <i class="bi bi-heart-hand fs-1 mb-3 text-primary"></i>
                <p class="lead mb-0">
                    We deliver integrated humanitarian, educational, healthcare,
                    and development programs designed to uplift communities
                    and create sustainable impact across Afghanistan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ================= IMPACT SECTION ================= -->
<section class="impact-section">
    <div class="container">
        <div class="text-center section-heading">
            <span class="ellipse-title">Our Impact</span>
            <h2 class="display-5 fw-semibold">Key Achievements in {{ $currentYear }}</h2>
            <p class="text-muted">Remarkable milestones that solidify our reputation as a leading humanitarian organization</p>
        </div>

        <div class="row g-4 mt-4">
            @foreach($achievements as $a)
            <div class="col-md-6">
                <div class="impact-card h-100">
                    <div class="impact-icon mb-3">
                        <i class="bi bi-trophy-fill fs-2 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">{{ $a->title }}</h5>
                    <p class="text-muted">{{ $a->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= NUMBERS SECTION ================= -->
<section class="numbers-section">
    <div class="container">
        <div class="text-center section-heading">
            <span class="ellipse-title bg-white text-dark px-3 py-1 rounded-pill d-inline-block">By the Numbers</span>
            <p class="lead mt-3 text-white">Our impact in numbers</p>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-3 col-6">
                <div class="number-card text-center">
                    <h2 class="display-3 fw-bold counter">19</h2>
                    <p class="mb-0 text-white-50">Years of Service</p>
                    <span class="plus-sign">+</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="number-card text-center">
                    <h2 class="display-3 fw-bold counter">34</h2>
                    <p class="mb-0 text-white-50">Provinces</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="number-card text-center">
                    <h2 class="display-3 fw-bold counter">17</h2>
                    <p class="mb-0 text-white-50">Beneficiaries</p>
                    <span class="plus-sign">M+</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="number-card text-center">
                    <h2 class="display-3 fw-bold counter">500</h2>
                    <p class="mb-0 text-white-50">Volunteers</p>
                    <span class="plus-sign">K+</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA SECTION ================= -->
<section class="cta-section">
    <div class="container">
        <div class="cta-wrapper text-center p-5 rounded-4">
            <h2 class="display-5 fw-bold mb-3">Join Our Mission</h2>
            <p class="lead mb-4">
                Together, we can create a brighter future for children and communities across Afghanistan
            </p>
            <div class="cta-buttons">
                <a href="#" class="btn btn-primary btn-lg me-3 px-4">Get Involved</a>
                <a href="{{ url('/contact-us') }}" class="btn btn-outline-light btn-lg px-4">Contact Us</a>
            </div>
        </div>
    </div>
</section>



<!-- Counter Animation Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.counter');
        const speed = 200;
        
        const animateCounter = (counter) => {
            const target = parseInt(counter.innerText);
            let current = 0;
            counter.innerText = current;
            
            const updateCount = () => {
                const increment = Math.ceil(target / speed);
                if (current < target) {
                    current += increment;
                    if (current > target) current = target;
                    counter.innerText = current;
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(counter => observer.observe(counter));
    });
</script>
@endsection