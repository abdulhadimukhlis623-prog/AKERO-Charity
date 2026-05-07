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
               $totalBeneficiaries = \App\Models\Project::selectRaw('
    SUM(
        CASE 
            WHEN beneficiary_selection_type = "number" THEN COALESCE(expected_beneficiary_count, 0)
            ELSE COALESCE(
                (SELECT COUNT(DISTINCT beneficiary_id) 
                 FROM beneficiary_project 
                 WHERE beneficiary_project.project_id = projects.id), 0
            )
        END
    ) as total
')->value('total') ?? 0;

@endphp
<!-- Professional & Advanced Donors Page Design -->
<div class="donors-page-advanced">
    <!-- Hero Section -->
    <div class="donors-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-heart-fill"></i> Our Supporters
                    </div>
                    <h1 class="hero-title">Donors & Partners</h1>
                    <p class="hero-description">
                        We are deeply grateful to our partners and donors who make our work possible.
                        Through their generous support, our organization delivers impactful programs in
                        <strong>Health, Education, Agriculture, and Social Services</strong>.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $donors->count() }}+</span>
                            <span class="stat-label">Active Partners</span>
                        </div>

                        <div class="stat-item">
                            <span class="stat-number">{{ date('Y') }}</span>
                            <span class="stat-label">Year of Impact</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path fill="#f8f9fa" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
            </svg>
        </div>
    </div>

    <div class="container py-5">
        <!-- Section Header -->
        <div class="section-header text-center">
            <span class="section-badge">Our Network</span>
            <h2 class="section-title">Our Valued Partners</h2>
            <p class="section-description">
                These organizations and individuals support our mission to create positive change for children and communities across Afghanistan.
            </p>
            <div class="title-decoration">
                <span></span>
                <i class="bi bi-handshake"></i>
                <span></span>
            </div>
        </div>

        <!-- Donor Logos Grid -->
        <div class="donors-grid">
            <div class="row g-4">
                @foreach($donors as $index => $donor)
                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                    <div class="donor-card-advanced" data-delay="{{ $index * 0.05 }}">
                        <div class="donor-card-inner">
                            <div class="donor-front">
                                <div class="donor-image-wrapper">
                                    <img src="{{ asset('storage/'.$donor->photo) }}" alt="{{ $donor->name ?? 'Donor' }}" class="donor-img-advanced">
                                </div>
                            </div>
                            <div class="donor-back">
                                <div class="donor-back-content">
                                    <i class="bi bi-quote"></i>
                                    <h5>{{ $donor->name ?? 'Partner' }}</h5>
                                    <p>Supporting positive change in Afghanistan</p>
                                    <div class="donor-social">
                                        <a href="#"><i class="bi bi-globe"></i></a>
                                        <a href="#"><i class="bi bi-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="donor-name-tag-advanced">
                            {{ $donor->name ?? 'Partner' }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Impact Numbers Section -->
        <div class="impact-numbers">
            <div class="row g-4">
                <div class="col-md-4 col-6">
                    <div class="impact-number-card">
                        <div class="impact-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h3 class="counter-num" data-target="{{$totalBeneficiaries}}">0</h3>
                        <p>Beneficiaries Served</p>
                    </div>
                </div>
                <div class="col-md-4 col-6">
                    <div class="impact-number-card">
                        <div class="impact-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <h3 class="counter-num" data-target="{{$provincesCovered}}">0</h3>
                        <p>Provinces Covered</p>
                    </div>
                </div>
               
                <div class="col-md-4 col-6">
                    <div class="impact-number-card">
                        <div class="impact-icon">
                            <i class="bi bi-calendar-heart"></i>
                        </div>
                        <h3 class="counter-num" data-target="{{$yearsOfService}}">0</h3>
                        <p>Years of Service</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonial Section -->
        <div class="testimonial-section">
            <div class="testimonial-card">
                <div class="testimonial-icon">
                    <i class="bi bi-chat-quote-fill"></i>
                </div>
                <p class="testimonial-text">
                    "Working with this organization has been an incredible experience. Their transparency, 
                    dedication, and impact on the ground are truly remarkable. We are proud to support 
                    their mission of creating lasting change in Afghanistan."
                </p>
                <div class="testimonial-author">
                    <div class="author-img">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="author-info">
                        <h6>Sarah Ahmed</h6>
                        <span>International Development Partner</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Partner With Us Section -->
        <div class="partner-section" id="become-donor">
            <div class="partner-card">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="partner-content-advanced">
                            <span class="partner-badge">Join Our Mission</span>
                            <h2 style="color: white;">Partner With Us</h2>
                            <h4>Become a Donor Today</h4>
                            <p>
                                Join us in creating lasting change for children and communities across Afghanistan.
                                Your support enables us to expand our programs in health, education,
                                agriculture, and social development. Together, we can build a brighter future.
                            </p>
                            <div class="partner-features">
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>100% Transparent Donations</span>
                                </div>
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Direct Impact Reporting</span>
                                </div>
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Tax-Deductible Contributions</span>
                                </div>
                            </div>
                            <div class="partner-buttons-advanced">
                                <a href="{{ route('donation.index') }}" class="btn-donate-advanced">
                                    <i class="bi bi-gift-fill"></i>
                                    Donate Now
                                    <i class="bi bi-arrow-right-short"></i>
                                </a>
                                <a href="/contact" class="btn-contact-advanced">
                                    <i class="bi bi-envelope-fill"></i>
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="partner-image">
                            <div class="floating-elements">
                                <div class="float-element element-1">
                                    <i class="bi bi-heart-fill"></i>
                                </div>
                                <div class="float-element element-2">
                                    <i class="bi bi-stars"></i>
                                </div>
                                <div class="float-element element-3">
                                    <i class="bi bi-hand-thumbs-up-fill"></i>
                                </div>
                            </div>
                            <img src="data:image/jpeg;base64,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" alt="Partner With Us">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Styling -->
<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.donors-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
    width: 100%;
}

/* Hero Section */
.donors-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
    width: 100%;
}

.donors-hero::before {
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

.hero-title {
    font-size: clamp(1.8rem, 5vw, 3.5rem);
    font-weight: 800;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 20px;
}

.hero-description {
    font-size: clamp(0.95rem, 3vw, 1.2rem);
    color: #cbd5e1;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.6;
    padding: 0 20px;
}

.hero-description strong {
    color: #ffc107;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: clamp(20px, 5vw, 50px);
    margin-top: 40px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: clamp(1.5rem, 4vw, 2rem);
    font-weight: 800;
    color: #ffc107;
}

.stat-label {
    font-size: clamp(0.7rem, 2vw, 0.85rem);
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    line-height: 0;
}

.hero-wave svg {
    width: 100%;
    height: auto;
}

/* Section Header */
.section-header {
    margin-bottom: 50px;
    padding: 0 20px;
}

.section-badge {
    display: inline-block;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.section-title {
    font-size: clamp(1.5rem, 4vw, 2.2rem);
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
}

.section-description {
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
    font-size: clamp(0.85rem, 2.5vw, 1rem);
    padding: 0 15px;
}

.title-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 20px;
}

.title-decoration span {
    width: 40px;
    height: 2px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    border-radius: 2px;
}

.title-decoration i {
    color: #0d6efd;
    font-size: 1.2rem;
}

/* Donor Card Advanced */
.donors-grid {
    margin-bottom: 60px;
    padding: 0 12px;
}

.donor-card-advanced {
    perspective: 1000px;
    cursor: pointer;
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
    animation-delay: calc(var(--delay, 0) * 1s);
}

.donor-card-advanced:nth-child(1) { --delay: 0.05s; }
.donor-card-advanced:nth-child(2) { --delay: 0.1s; }
.donor-card-advanced:nth-child(3) { --delay: 0.15s; }
.donor-card-advanced:nth-child(4) { --delay: 0.2s; }
.donor-card-advanced:nth-child(5) { --delay: 0.25s; }
.donor-card-advanced:nth-child(6) { --delay: 0.3s; }
.donor-card-advanced:nth-child(7) { --delay: 0.35s; }
.donor-card-advanced:nth-child(8) { --delay: 0.4s; }

.donor-card-inner {
    position: relative;
    width: 100%;
    text-align: center;
    transition: transform 0.6s;
    transform-style: preserve-3d;
    border-radius: 20px;
}

.donor-card-advanced:hover .donor-card-inner {
    transform: rotateY(180deg);
}

.donor-front, .donor-back {
    position: relative;
    width: 100%;
    backface-visibility: hidden;
    border-radius: 20px;
    overflow: hidden;
}

.donor-front {
    background: white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.donor-back {
    position: absolute;
    top: 0;
    left: 0;
    transform: rotateY(180deg);
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.donor-image-wrapper {
    padding: 0;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    height: auto;
    min-height: 120px;
    max-height: 180px;
    overflow: hidden;
}

.donor-img-advanced {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.3s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .donor-image-wrapper {
        min-height: 100px;
        max-height: 140px;
    }
}

@media (max-width: 576px) {
    .donor-image-wrapper {
        min-height: 80px;
        max-height: 120px;
    }
}

.donor-card-advanced:hover .donor-img-advanced {
    transform: scale(1.05);
}

.donor-back-content {
    text-align: center;
    padding: 20px;
    color: white;
}

.donor-back-content i.bi-quote {
    font-size: 2rem;
    opacity: 0.3;
    margin-bottom: 15px;
}

.donor-back-content h5 {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 8px;
    word-break: break-word;
}

.donor-back-content p {
    font-size: 0.75rem;
    opacity: 0.9;
    margin-bottom: 15px;
}

.donor-social {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.donor-social a {
    color: white;
    font-size: 0.9rem;
    transition: transform 0.3s ease;
}

.donor-social a:hover {
    transform: translateY(-2px);
}

.donor-name-tag-advanced {
    text-align: center;
    margin-top: 12px;
    font-size: clamp(0.75rem, 2.5vw, 0.85rem);
    font-weight: 600;
    color: #1e293b;
    word-break: break-word;
    padding: 0 8px;
}

/* Impact Numbers Section */
.impact-numbers {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 28px;
    padding: clamp(30px, 5vw, 50px) clamp(20px, 4vw, 30px);
    margin-bottom: 60px;
    margin: 0 20px 60px 20px;
}

.impact-number-card {
    text-align: center;
    color: white;
}

.impact-icon {
    width: clamp(45px, 8vw, 60px);
    height: clamp(45px, 8vw, 60px);
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.impact-icon i {
    font-size: clamp(1.2rem, 4vw, 1.5rem);
    color: #ffc107;
}

.impact-number-card h3 {
    font-size: clamp(1.2rem, 4vw, 2rem);
    font-weight: 800;
    margin-bottom: 8px;
}

.impact-number-card .plus {
    font-size: 1rem;
}

.impact-number-card p {
    color: #94a3b8;
    font-size: clamp(0.7rem, 2.5vw, 0.85rem);
    margin: 0;
}

/* Testimonial Section */
.testimonial-section {
    margin-bottom: 60px;
    padding: 0 20px;
}

.testimonial-card {
    background: white;
    border-radius: 28px;
    padding: clamp(30px, 5vw, 40px) clamp(20px, 4vw, 40px);
    text-align: center;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    position: relative;
    border: 1px solid rgba(0, 0, 0, 0.03);
}

.testimonial-icon {
    position: absolute;
    top: -20px;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #ffc107, #ffb300);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.testimonial-icon i {
    font-size: 1.5rem;
    color: #1e2a3a;
}

.testimonial-text {
    font-size: clamp(0.9rem, 3vw, 1.1rem);
    line-height: 1.7;
    color: #334155;
    margin-top: 20px;
    margin-bottom: 25px;
    font-style: italic;
}

.testimonial-author {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.author-img i {
    font-size: clamp(1.5rem, 4vw, 2rem);
    color: #0d6efd;
}

.author-info h6 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
    font-size: clamp(0.85rem, 2.5vw, 1rem);
}

.author-info span {
    font-size: clamp(0.65rem, 2vw, 0.75rem);
    color: #64748b;
}

/* Partner Section */
.partner-section {
    margin-bottom: 20px;
    padding: 0 20px;
}

.partner-card {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 32px;
    overflow: hidden;
    padding: clamp(30px, 6vw, 50px) clamp(20px, 5vw, 50px);
    position: relative;
}

.partner-content-advanced {
    color: white;
}

.partner-badge {
    display: inline-block;
    background: rgba(255, 255, 255, 0.15);
    padding: 6px 18px;
    border-radius: 50px;
    font-size: clamp(0.65rem, 2vw, 0.75rem);
    font-weight: 600;
    margin-bottom: 20px;
}

.partner-content-advanced h2 {
    font-size: clamp(1.5rem, 5vw, 2.2rem);
    font-weight: 700;
    margin-bottom: 10px;
    color: white;
}

.partner-content-advanced h4 {
    font-size: clamp(1rem, 4vw, 1.3rem);
    font-weight: 500;
    margin-bottom: 20px;
    color: #ffc107;
}

.partner-content-advanced p {
    color: #cbd5e1;
    line-height: 1.7;
    margin-bottom: 25px;
    font-size: clamp(0.85rem, 2.5vw, 1rem);
}

.partner-features {
    margin-bottom: 30px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.feature-item i {
    color: #ffc107;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.feature-item span {
    color: #e2e8f0;
    font-size: clamp(0.8rem, 2.5vw, 0.9rem);
}

.partner-buttons-advanced {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-donate-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #ffc107, #ffb300);
    color: #1e2a3a;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
    font-size: clamp(0.85rem, 2.5vw, 1rem);
}

.btn-donate-advanced:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
}

.btn-contact-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    font-size: clamp(0.85rem, 2.5vw, 1rem);
}

.btn-contact-advanced:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: white;
    transform: translateY(-3px);
    color: white;
}

.partner-image {
    position: relative;
    text-align: center;
    margin-top: 30px;
}

.partner-image img {
    max-width: 100%;
    border-radius: 24px;
    height: auto;
}

.floating-elements {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
}

.float-element {
    position: absolute;
    width: 45px;
    height: 45px;
    background: rgba(255, 193, 7, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(5px);
    animation: float 3s ease-in-out infinite;
}

.float-element i {
    font-size: 1.2rem;
    color: #ffc107;
}

.element-1 {
    top: 10%;
    left: 0;
    animation-delay: 0s;
}

.element-2 {
    bottom: 15%;
    right: 0;
    animation-delay: 1s;
}

.element-3 {
    top: 40%;
    right: 10%;
    animation-delay: 0.5s;
    width: 35px;
    height: 35px;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-15px);
    }
}

/* Counter Animation */
.counter-num {
    transition: all 0.3s ease;
}

/* Responsive Design - Large Screens */
@media (max-width: 1200px) {
    .donor-image-wrapper {
        aspect-ratio: 16 / 11;
    }
}

/* Tablet Screens */
@media (max-width: 992px) {
    .donors-hero {
        padding: 60px 0 80px;
    }
    
    .donor-image-wrapper {
        aspect-ratio: 4 / 3;
    }
    
    .partner-card {
        text-align: center;
    }
    
    .partner-features {
        text-align: left;
    }
    
    .partner-buttons-advanced {
        justify-content: center;
    }
    
    .hero-stats {
        gap: 30px;
    }
}

/* Mobile Landscape */
@media (max-width: 768px) {
    .donors-hero {
        padding: 50px 0 70px;
    }
    
    .hero-stats {
        gap: 25px;
    }
    
    .impact-numbers {
        margin: 0 15px 40px 15px;
        padding: 30px 20px;
    }
    
    .donor-image-wrapper {
        aspect-ratio: 1 / 0.9;
        padding: 15px;
    }
    
    .testimonial-section {
        margin-bottom: 40px;
    }
    
    .partner-section {
        margin-bottom: 0;
    }
    
    .floating-elements {
        display: none;
    }
    
    .partner-buttons-advanced {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn-donate-advanced,
    .btn-contact-advanced {
        justify-content: center;
    }
}

/* Mobile Portrait */
@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.75rem;
        padding: 6px 16px;
    }
    
    .hero-description {
        padding: 0 15px;
    }
    
    .hero-stats {
        gap: 20px;
    }
    
    .stat-number {
        font-size: 1.3rem;
    }
    
    .stat-label {
        font-size: 0.65rem;
    }
    
    .section-header {
        margin-bottom: 30px;
    }
    
    .section-badge {
        font-size: 0.7rem;
    }
    
    .title-decoration span {
        width: 30px;
    }
    
    .donors-grid {
        margin-bottom: 40px;
    }
    
    .donor-image-wrapper {
        aspect-ratio: 1 / 0.8;
        padding: 12px;
    }
    
    .donor-img-advanced {
        object-fit: contain;
    }
    
    .impact-number-card h3 {
        font-size: 1.1rem;
    }
    
    .impact-number-card .plus {
        font-size: 0.8rem;
    }
    
    .impact-number-card p {
        font-size: 0.65rem;
    }
    
    .testimonial-text {
        font-size: 0.85rem;
    }
    
    .partner-card {
        padding: 25px 15px;
    }
}

/* Extra Small Devices */
@media (max-width: 480px) {
    .hero-title {
        font-size: 1.5rem;
    }
    
    .hero-stats {
        gap: 15px;
    }
    
    .stat-number {
        font-size: 1.1rem;
    }
    
    .stat-label {
        font-size: 0.6rem;
    }
    
    .donor-image-wrapper {
        aspect-ratio: 1 / 0.7;
        padding: 10px;
    }
    
    .donor-name-tag-advanced {
        font-size: 0.7rem;
    }
    
    .donor-back-content h5 {
        font-size: 0.85rem;
    }
    
    .donor-back-content p {
        font-size: 0.65rem;
    }
    
    .impact-icon {
        width: 40px;
        height: 40px;
    }
    
    .impact-icon i {
        font-size: 1rem;
    }
    
    .testimonial-card {
        padding: 25px 15px;
    }
    
    .feature-item span {
        font-size: 0.75rem;
    }
}

/* Row Gap Fix */
.row.g-4 {
    row-gap: 1.75rem;
}

/* Container Fix */
.container {
    width: 100%;
    padding-right: 15px;
    padding-left: 15px;
    margin-right: auto;
    margin-left: auto;
}

@media (min-width: 576px) {
    .container {
        max-width: 540px;
    }
}

@media (min-width: 768px) {
    .container {
        max-width: 720px;
    }
}

@media (min-width: 992px) {
    .container {
        max-width: 960px;
    }
}

@media (min-width: 1200px) {
    .container {
        max-width: 1140px;
    }
}

@media (min-width: 1400px) {
    .container {
        max-width: 1320px;
    }
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Counter Animation Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Counter animation for impact numbers
    const counters = document.querySelectorAll('.counter-num');
    const speed = 200;
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-target'));
        const hasPlus = counter.querySelector('.plus');
        let current = 0;
        
        const updateCount = () => {
            const increment = Math.ceil(target / speed);
            if (current < target) {
                current += increment;
                if (current > target) current = target;
                if (hasPlus) {
                    counter.innerHTML = current + '<span class="plus">+</span>';
                } else {
                    counter.innerText = current;
                }
                setTimeout(updateCount, 20);
            } else {
                if (hasPlus) {
                    counter.innerHTML = target + '<span class="plus">+</span>';
                } else {
                    counter.innerText = target;
                }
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

// Add delay styles to donor cards
document.querySelectorAll('.donor-card-advanced').forEach((card, index) => {
    card.style.setProperty('--delay', 0.05 * (index + 1));
});
</script>

@endsection