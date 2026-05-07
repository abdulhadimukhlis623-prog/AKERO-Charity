@extends('frontend.master')

@section('home')
@php
    use App\Models\SiteSetting;
    use App\Models\ProjectProvince;
    use App\Models\Province;
    $setting = SiteSetting::first();
    $currentYear = date('Y');
    $startYear = $setting->start_year ?? 2015; // Default to 2015 if not set
    $yearsOfService = $startYear ? $currentYear - $startYear : 0;
    // Get unique provinces covered from project_province table
$provincesCovered = DB::table('project_province')
    ->join('provinces', 'project_province.province_id', '=', 'provinces.id')
    ->distinct('project_province.province_id')
    ->count('project_province.province_id');
@endphp
<!-- Professional & Advanced About Us Page -->
<div class="about-page-advanced">
    <!-- Hero Section -->
    <section class="about-hero-advanced">
        <div class="container">
            <div class="hero-content text-center">
                <div class="hero-badge">
                    <i class="bi bi-book-heart-fill"></i> Our Story
                </div>
                <h1 class="hero-title-advanced">{{ $about->title }}</h1>
                <p class="hero-description-advanced">
                    {{ $about->description }}
                </p>

                @if($about->video)
                <div class="video-wrapper-advanced mt-5">
                    <div class="video-container-advanced">
                        <video controls poster="{{ asset('uploads/about/'.$about->video_thumbnail ?? '') }}">
                            <source src="{{ asset('uploads/about/'.$about->video) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div class="hero-wave-bottom">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#f8f9fa" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
            </svg>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="mission-vision-section">
        <div class="container">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-compass-fill"></i> Our Foundation
                </span>
                <h2 class="section-title-advanced">What Drives Our Mission</h2>
                <p class="section-description-advanced">The core elements that guide our organization</p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-arrow-through-heart"></i>
                    <span></span>
                </div>
            </div>

            <div class="row g-4 mt-4">
                <div class="col-lg-6">
                    <div class="mv-card-advanced" style="background-image:url('{{ asset('uploads/about/'.$about->mission_image) }}')">
                        <div class="mv-overlay-advanced"></div>
                        <div class="mv-content-advanced">
                            <div class="mv-icon">
                                <i class="bi bi-bullseye"></i>
                            </div>
                            <h3>{{ $about->mission_title }}</h3>
                            <p>{{ $about->mission_description }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mv-card-advanced" style="background-image:url('{{ asset('uploads/about/'.$about->vision_image) }}')">
                        <div class="mv-overlay-advanced"></div>
                        <div class="mv-content-advanced">
                            <div class="mv-icon">
                                <i class="bi bi-eye"></i>
                            </div>
                            <h3>{{ $about->vision_title }}</h3>
                            <p>{{ $about->vision_description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Goal Card -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="goal-card-advanced" style="background-image:url('{{ asset('uploads/about/'.$about->goal_image) }}')">
                        <div class="goal-overlay-advanced"></div>
                        <div class="goal-content-advanced">
                            <span class="goal-badge">
                                <i class="bi bi-trophy-fill"></i> Our Goal
                            </span>
                            <h3>{{ $about->goal_title }}</h3>
                            <p>{{ $about->goal_description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-gem-fill"></i> Our Principles
                </span>
                <h2 class="section-title-advanced">Core Values</h2>
                <p class="section-description-advanced">The principles that guide everything we do</p>
            </div>

            <div class="row g-4 mt-4">
                @foreach($about->principles as $index => $p)
                <div class="col-lg-4 col-md-6">
                    <div class="value-card-advanced">
                        <div class="value-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <h4>{{ $p->name }}</h4>
                        <p>{{ $p->description }}</p>
                        <div class="value-hover-effect"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs-section-advanced">
        <div class="container">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-grid-fill"></i> Our Programs
                </span>
                <h2 class="section-title-advanced">What We Do</h2>
                <p class="section-description-advanced">Comprehensive services across multiple sectors</p>
            </div>

            <div class="program-card-advanced">
                <div class="program-icon">
                    <i class="bi bi-heart-hand"></i>
                </div>
                <p class="program-text">
                    We deliver integrated humanitarian, educational, healthcare,
                    and development programs designed to uplift communities
                    and create sustainable impact across Afghanistan.
                </p>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section class="impact-section-advanced">
        <div class="container">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-graph-up"></i> Our Impact
                </span>
                <h2 class="section-title-advanced">Key Achievements in {{ $currentYear }}</h2>
                <p class="section-description-advanced">Remarkable milestones that solidify our reputation as a leading humanitarian organization</p>
            </div>

            <div class="row g-4 mt-4">
                @foreach($achievements as $index => $a)
                <div class="col-md-6 col-lg-4">
                    <div class="impact-card-advanced">
                        <div class="impact-icon-advanced">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <h5>{{ $a->title }}</h5>
                        <p>{{ $a->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics-section-about">
        <div class="container">
            <div class="section-header-advanced text-center">
                <span class="section-badge-white">
                    <i class="bi bi-bar-chart-steps"></i> By the Numbers
                </span>
                <h2 class="section-title-white">Our Impact in Numbers</h2>
                <p class="section-description-white">The scale of our humanitarian efforts across Afghanistan</p>
            </div>

            <div class="stats-grid-advanced">
                <div class="row g-4">
   

<div class="col-md-3 col-6">
    <div class="stat-card-about">
        <div class="stat-number-wrapper">
            <span class="stat-number-about counter" data-target="{{ $yearsOfService }}">0</span>
            <span class="stat-plus">+</span>
        </div>
        <p class="stat-label-about">Years of Service</p>
    </div>
</div>
                <div class="col-md-3 col-6">
    <div class="stat-card-about">
        <div class="stat-number-wrapper">
            <span class="stat-number-about counter" data-target="{{ $provincesCovered }}">0</span>
        </div>
        <p class="stat-label-about">Provinces Covered</p>
    </div>
</div>
 


<div class="col-md-3 col-6">
    <div class="stat-card-about">
        <div class="stat-number-wrapper">
            <span class="stat-number-about counter" data-target="{{ $totalBeneficiaries }}">0</span>
            <span class="stat-plus">+</span>
        </div>
        <p class="stat-label-about">Beneficiaries Reached</p>
    </div>
</div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card-about">
                            <div class="stat-number-wrapper">
                                <span class="stat-number-about counter" data-target="500">0</span>
                                <span class="stat-plus">K+</span>
                            </div>
                            <p class="stat-label-about">Active Volunteers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section-advanced">
        <div class="container">
            <div class="cta-card-advanced">
                <div class="cta-content text-center">
                    <div class="cta-icon">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                    <h2>Join Our Mission</h2>
                    <p>Together, we can create a brighter future for children and communities across Afghanistan</p>
                    <div class="cta-buttons-advanced">
                        <a href="#" class="btn-cta-primary">
                            <i class="bi bi-person-plus-fill"></i> Get Involved
                            <i class="bi bi-arrow-right-short"></i>
                        </a>
                        <a href="{{ url('/contact-us') }}" class="btn-cta-secondary">
                            <i class="bi bi-envelope-fill"></i> Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.about-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Container */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Hero Section */
.about-hero-advanced {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.about-hero-advanced::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    opacity: 0.1;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 25px;
}

.hero-title-advanced {
    font-size: 3.5rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 20px;
}

.hero-description-advanced {
    font-size: 1.2rem;
    color: #cbd5e1;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.6;
}

/* Video Wrapper */
.video-wrapper-advanced {
    max-width: 800px;
    margin: 0 auto;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.video-container-advanced video {
    width: 100%;
    display: block;
}

.hero-wave-bottom {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    line-height: 0;
}

.hero-wave-bottom svg {
    width: 100%;
    height: auto;
}

/* Section Headers */
.section-header-advanced {
    text-align: center;
    margin-bottom: 50px;
}

.section-badge-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.section-title-advanced {
    font-size: 2.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
}

.section-description-advanced {
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
}

.title-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 20px;
}

.title-decoration span {
    width: 50px;
    height: 2px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    border-radius: 2px;
}

.title-decoration i {
    color: #0d6efd;
    font-size: 1.2rem;
}

/* Mission & Vision Cards */
.mission-vision-section {
    padding: 60px 0;
}

.mv-card-advanced {
    position: relative;
    background-size: cover;
    background-position: center;
    border-radius: 28px;
    overflow: hidden;
    min-height: 350px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease;
}

.mv-card-advanced:hover {
    transform: translateY(-8px);
}

.mv-overlay-advanced {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.85), rgba(10, 88, 202, 0.9));
}

.mv-content-advanced {
    position: relative;
    z-index: 2;
    text-align: center;
    padding: 40px;
    color: white;
}

.mv-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 2rem;
}

.mv-content-advanced h3 {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.mv-content-advanced p {
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.7;
}

/* Goal Card */
.goal-card-advanced {
    position: relative;
    background-size: cover;
    background-position: center;
    border-radius: 28px;
    overflow: hidden;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.goal-overlay-advanced {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.8));
}

.goal-content-advanced {
    position: relative;
    z-index: 2;
    text-align: center;
    padding: 50px;
    color: white;
}

.goal-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 20px;
}

.goal-content-advanced h3 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.goal-content-advanced p {
    max-width: 700px;
    margin: 0 auto;
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.1rem;
    line-height: 1.7;
}

/* Core Values Section */
.values-section {
    padding: 60px 0;
    background: #f8fafc;
}

.value-card-advanced {
    background: white;
    border-radius: 24px;
    padding: 35px 25px;
    text-align: center;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    height: 100%;
}

.value-card-advanced:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(13, 110, 253, 0.15);
}

.value-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.value-icon i {
    font-size: 2.5rem;
    color: #0d6efd;
}

.value-card-advanced h4 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 12px;
    color: #0f172a;
}

.value-card-advanced p {
    color: #64748b;
    line-height: 1.6;
}

.value-hover-effect {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.value-card-advanced:hover .value-hover-effect {
    transform: scaleX(1);
}

/* Programs Section */
.programs-section-advanced {
    padding: 60px 0;
}

.program-card-advanced {
    background: linear-gradient(135deg, #ffffff, #f8fafc);
    border-radius: 28px;
    padding: 50px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(0, 0, 0, 0.03);
}

.program-icon {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
}

.program-icon i {
    font-size: 2.5rem;
    color: white;
}

.program-text {
    font-size: 1.2rem;
    line-height: 1.7;
    color: #334155;
    max-width: 800px;
    margin: 0 auto;
}

/* Impact Section */
.impact-section-advanced {
    padding: 60px 0;
    background: #f8fafc;
}

.impact-card-advanced {
    background: white;
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
    height: 100%;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

.impact-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.impact-icon-advanced {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.impact-icon-advanced i {
    font-size: 2rem;
    color: #0d6efd;
}

.impact-card-advanced h5 {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 12px;
    color: #0f172a;
}

.impact-card-advanced p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 0;
}

/* Statistics Section */
.statistics-section-about {
    padding: 80px 0;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    position: relative;
    overflow: hidden;
}

.statistics-section-about::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
}

.section-badge-white {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.15);
    color: #ffc107;
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.section-title-white {
    font-size: 2.2rem;
    font-weight: 700;
    color: white;
    margin-bottom: 15px;
}

.section-description-white {
    color: #94a3b8;
    max-width: 600px;
    margin: 0 auto;
}

.stat-card-about {
    text-align: center;
    padding: 20px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.stat-card-about:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-5px);
}

.stat-number-wrapper {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 5px;
}

.stat-number-about {
    font-size: 2.5rem;
    font-weight: 800;
    color: #ffc107;
}

.stat-plus {
    font-size: 1.5rem;
    font-weight: 700;
    color: #ffc107;
}

.stat-label-about {
    color: #cbd5e1;
    margin-top: 10px;
    margin-bottom: 0;
    font-size: 0.9rem;
}

/* CTA Section */
.cta-section-advanced {
    padding: 80px 0 60px;
}

.cta-card-advanced {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-radius: 32px;
    padding: 60px 40px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.cta-card-advanced::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 80%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    pointer-events: none;
}

.cta-icon {
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.cta-icon i {
    font-size: 2.5rem;
    color: #ffc107;
}

.cta-card-advanced h2 {
    font-size: 2rem;
    font-weight: 800;
    color: white;
    margin-bottom: 15px;
}

.cta-card-advanced p {
    color: rgba(255, 255, 255, 0.9);
    max-width: 500px;
    margin: 0 auto 30px;
    font-size: 1.1rem;
}

.cta-buttons-advanced {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-cta-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffc107;
    color: #1e2a3a;
    padding: 14px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
}

.btn-cta-primary:hover {
    background: #ffca2c;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
}

.btn-cta-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 14px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-cta-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: white;
    transform: translateY(-3px);
    color: white;
}

/* ============================================ */
/* RESPONSIVE DESIGN - COMPLETE FIXES */
/* ============================================ */

/* Tablet (768px - 991px) */
@media (max-width: 991px) {
    .about-hero-advanced {
        padding: 60px 0 80px;
    }
    
    .hero-title-advanced {
        font-size: 2.5rem;
    }
    
    .hero-description-advanced {
        font-size: 1rem;
        padding: 0 20px;
    }
    
    .section-title-advanced,
    .section-title-white {
        font-size: 1.8rem;
    }
    
    .mv-card-advanced {
        min-height: 320px;
    }
    
    .mv-content-advanced h3 {
        font-size: 1.5rem;
    }
    
    .mv-content-advanced p {
        font-size: 0.9rem;
    }
    
    .goal-content-advanced h3 {
        font-size: 1.6rem;
    }
    
    .goal-content-advanced p {
        font-size: 1rem;
    }
    
    .value-card-advanced {
        padding: 30px 20px;
    }
    
    .value-icon {
        width: 70px;
        height: 70px;
    }
    
    .value-icon i {
        font-size: 2rem;
    }
    
    .value-card-advanced h4 {
        font-size: 1.2rem;
    }
    
    .program-card-advanced {
        padding: 40px 30px;
    }
    
    .program-text {
        font-size: 1rem;
    }
    
    .program-icon {
        width: 80px;
        height: 80px;
    }
    
    .program-icon i {
        font-size: 2rem;
    }
    
    .cta-card-advanced {
        padding: 50px 30px;
    }
    
    .cta-card-advanced h2 {
        font-size: 1.8rem;
    }
    
    .stat-number-about {
        font-size: 2rem;
    }
}

/* Mobile Landscape (576px - 767px) */
@media (max-width: 767px) {
    .about-hero-advanced {
        padding: 50px 0 60px;
    }
    
    .hero-title-advanced {
        font-size: 2rem;
    }
    
    .hero-description-advanced {
        font-size: 0.95rem;
        padding: 0 15px;
    }
    
    .hero-badge {
        font-size: 0.75rem;
        padding: 6px 16px;
    }
    
    .section-header-advanced {
        margin-bottom: 35px;
    }
    
    .section-title-advanced,
    .section-title-white {
        font-size: 1.5rem;
    }
    
    .section-description-advanced,
    .section-description-white {
        font-size: 0.9rem;
        padding: 0 15px;
    }
    
    .title-decoration span {
        width: 30px;
    }
    
    .title-decoration i {
        font-size: 1rem;
    }
    
    .mission-vision-section,
    .values-section,
    .programs-section-advanced,
    .impact-section-advanced {
        padding: 40px 0;
    }
    
    .mv-card-advanced {
        min-height: 280px;
    }
    
    .mv-content-advanced {
        padding: 25px;
    }
    
    .mv-content-advanced h3 {
        font-size: 1.3rem;
    }
    
    .mv-content-advanced p {
        font-size: 0.85rem;
    }
    
    .mv-icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }
    
    .goal-card-advanced {
        min-height: 250px;
    }
    
    .goal-content-advanced {
        padding: 30px 20px;
    }
    
    .goal-content-advanced h3 {
        font-size: 1.3rem;
    }
    
    .goal-content-advanced p {
        font-size: 0.9rem;
    }
    
    .goal-badge {
        font-size: 0.7rem;
        padding: 5px 15px;
        margin-bottom: 15px;
    }
    
    .value-card-advanced {
        padding: 25px 20px;
    }
    
    .value-icon {
        width: 60px;
        height: 60px;
        margin-bottom: 15px;
    }
    
    .value-icon i {
        font-size: 1.8rem;
    }
    
    .value-card-advanced h4 {
        font-size: 1.1rem;
    }
    
    .value-card-advanced p {
        font-size: 0.85rem;
    }
    
    .program-card-advanced {
        padding: 30px 25px;
    }
    
    .program-icon {
        width: 70px;
        height: 70px;
        margin-bottom: 20px;
    }
    
    .program-icon i {
        font-size: 1.8rem;
    }
    
    .program-text {
        font-size: 0.95rem;
    }
    
    .impact-card-advanced {
        padding: 25px;
    }
    
    .impact-icon-advanced {
        width: 60px;
        height: 60px;
        margin-bottom: 15px;
    }
    
    .impact-icon-advanced i {
        font-size: 1.5rem;
    }
    
    .impact-card-advanced h5 {
        font-size: 1rem;
    }
    
    .impact-card-advanced p {
        font-size: 0.85rem;
    }
    
    .statistics-section-about {
        padding: 50px 0;
    }
    
    .stat-card-about {
        padding: 15px;
    }
    
    .stat-number-about {
        font-size: 1.5rem;
    }
    
    .stat-plus {
        font-size: 1rem;
    }
    
    .stat-label-about {
        font-size: 0.75rem;
    }
    
    .cta-section-advanced {
        padding: 50px 0 40px;
    }
    
    .cta-card-advanced {
        padding: 40px 25px;
    }
    
    .cta-icon {
        width: 65px;
        height: 65px;
    }
    
    .cta-icon i {
        font-size: 2rem;
    }
    
    .cta-card-advanced h2 {
        font-size: 1.4rem;
    }
    
    .cta-card-advanced p {
        font-size: 0.9rem;
        padding: 0 15px;
    }
    
    .btn-cta-primary,
    .btn-cta-secondary {
        padding: 12px 25px;
        font-size: 0.9rem;
    }
}

/* Mobile Portrait (320px - 575px) */
@media (max-width: 575px) {
    .about-hero-advanced {
        padding: 40px 0 50px;
    }
    
    .hero-title-advanced {
        font-size: 1.6rem;
    }
    
    .hero-description-advanced {
        font-size: 0.85rem;
    }
    
    .hero-badge {
        font-size: 0.7rem;
        padding: 5px 14px;
    }
    
    .video-wrapper-advanced {
        margin-top: 20px;
    }
    
    .section-title-advanced,
    .section-title-white {
        font-size: 1.3rem;
    }
    
    .section-badge-advanced,
    .section-badge-white {
        font-size: 0.7rem;
        padding: 4px 12px;
    }
    
    .title-decoration {
        margin-top: 15px;
    }
    
    .title-decoration span {
        width: 25px;
    }
    
    .mv-card-advanced {
        min-height: 250px;
    }
    
    .mv-content-advanced {
        padding: 20px;
    }
    
    .mv-content-advanced h3 {
        font-size: 1.1rem;
    }
    
    .mv-content-advanced p {
        font-size: 0.8rem;
    }
    
    .mv-icon {
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
    }
    
    .goal-content-advanced h3 {
        font-size: 1.1rem;
    }
    
    .goal-content-advanced p {
        font-size: 0.8rem;
    }
    
    .value-icon {
        width: 55px;
        height: 55px;
    }
    
    .value-icon i {
        font-size: 1.6rem;
    }
    
    .value-card-advanced h4 {
        font-size: 1rem;
    }
    
    .value-card-advanced p {
        font-size: 0.8rem;
    }
    
    .program-icon {
        width: 60px;
        height: 60px;
    }
    
    .program-icon i {
        font-size: 1.6rem;
    }
    
    .program-text {
        font-size: 0.85rem;
    }
    
    .impact-icon-advanced {
        width: 55px;
        height: 55px;
    }
    
    .impact-icon-advanced i {
        font-size: 1.3rem;
    }
    
    .impact-card-advanced h5 {
        font-size: 0.95rem;
    }
    
    .impact-card-advanced p {
        font-size: 0.8rem;
    }
    
    .stat-card-about {
        padding: 12px;
    }
    
    .stat-number-about {
        font-size: 1.3rem;
    }
    
    .stat-label-about {
        font-size: 0.7rem;
    }
    
    .cta-card-advanced {
        padding: 30px 20px;
    }
    
    .cta-icon {
        width: 55px;
        height: 55px;
    }
    
    .cta-icon i {
        font-size: 1.6rem;
    }
    
    .cta-card-advanced h2 {
        font-size: 1.2rem;
    }
    
    .cta-card-advanced p {
        font-size: 0.85rem;
    }
    
    .btn-cta-primary,
    .btn-cta-secondary {
        padding: 10px 20px;
        font-size: 0.8rem;
        width: 100%;
    }
    
    .cta-buttons-advanced {
        gap: 10px;
    }
    
    .row.g-4 {
        row-gap: 1rem;
    }
}

/* Extra Small Devices (below 320px) */
@media (max-width: 320px) {
    .hero-title-advanced {
        font-size: 1.4rem;
    }
    
    .section-title-advanced,
    .section-title-white {
        font-size: 1.1rem;
    }
    
    .hero-description-advanced {
        font-size: 0.8rem;
    }
    
    .mv-card-advanced {
        min-height: 220px;
    }
    
    .mv-content-advanced h3 {
        font-size: 1rem;
    }
    
    .value-card-advanced {
        padding: 20px 15px;
    }
    
    .program-card-advanced {
        padding: 25px 20px;
    }
}

/* Row Gap Fix */
.row.g-4 {
    row-gap: 1.5rem;
}

.row.g-4 > [class*="col-"] {
    margin-bottom: 0;
}

/* Ensure all images are responsive */
img {
    max-width: 100%;
    height: auto;
}

/* Fix for counter numbers on mobile */
.counter {
    display: inline-block;
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Counter Animation Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-target'));
        let current = 0;
        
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
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                window.scrollTo({
                    top: target.offsetTop - 70,
                    behavior: 'smooth'
                });
            }
        });
    });
});
</script>

@endsection