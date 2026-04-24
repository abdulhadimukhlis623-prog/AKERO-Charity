@extends('frontend.master')
@section('home')

@php
    $leader = optional($message)->leader;
@endphp

<style>
    /* ============================================ */
    /* DIRECTOR MESSAGE PAGE - COMPLETE STYLES */
    /* ============================================ */
    
    /* Hero Section */
    .director-hero {
        background: linear-gradient(135deg, #0B2B40 0%, #1A4A5F 100%);
        color: white;
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }
    
    .director-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='rgba(255,255,255,0.05)' fill-opacity='1' d='M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") no-repeat bottom;
        background-size: cover;
        opacity: 0.3;
        pointer-events: none;
    }
    
    .director-hero h1 {
        font-size: 3.2rem;
        letter-spacing: -0.5px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        position: relative;
        z-index: 1;
    }
    
    .director-hero .lead {
        font-size: 1.25rem;
        font-weight: 400;
        max-width: 700px;
        margin: 0 auto;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }
    
    /* Section Gap */
    .section-gap {
        padding: 60px 0;
    }
    
    /* Left Card - Director Profile Card */
    .director-card {
        border-radius: 28px;
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #ffffff;
        overflow: hidden;
        width: 100%;
    }
    
    .director-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.15) !important;
    }
    
    .director-img {
        width: 180px !important;
        height: 180px !important;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    
    .director-card:hover .director-img {
        transform: scale(1.02);
    }
    
    .director-name {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1a3c4a;
        letter-spacing: -0.3px;
    }
    
    .director-position {
        font-size: 1rem;
        font-weight: 500;
        color: #0d6efd;
        background: #e8f0fe;
        display: inline-block;
        padding: 5px 15px;
        border-radius: 40px;
    }
    
    /* Stats Section */
    .director-stats {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 20px;
        margin: 10px;
    }
    
    .director-stats h4 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 5px;
        color: #0d6efd;
    }
    
    .director-stats small {
        font-size: 0.7rem;
        font-weight: 500;
        color: #5a6e7a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Right Card - Message Content */
    .message-card {
        border-radius: 28px;
        background: #ffffff;
        transition: box-shadow 0.3s ease;
    }
    
    .message-card:hover {
        box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
    }
    
    .message-card h3 {
        font-size: 1.8rem;
        color: #1a3c4a;
        line-height: 1.3;
    }
    
    .message-card hr {
        border-top: 2px solid #eef2f6;
        width: 60px;
        margin: 20px 0;
        opacity: 1;
    }
    
    .message-body {
        font-size: 1.05rem;
        line-height: 1.7;
        color: #2c3e42;
    }
    
    .message-body p {
        margin-bottom: 1rem;
    }
    
    /* Signature Section */
    .message-card .mt-4 p {
        color: #5a6e7a;
    }
    
    .message-card .mt-4 h5 {
        font-size: 1.2rem;
        margin-top: 5px;
    }
    
    .message-card .mt-4 .text-primary {
        font-size: 0.85rem;
    }
    
    /* Connect Box */
    .connect-box {
        background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
        border-radius: 24px;
        transition: all 0.3s ease;
    }
    
    .connect-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px -12px rgba(0, 0, 0, 0.1);
    }
    
    .connect-box h5 {
        color: #1e3a4a;
        font-size: 1.25rem;
    }
    
    .connect-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .connect-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .connect-btn.email-btn {
        background: #0d6efd;
        color: white;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25);
    }
    
    .connect-btn.email-btn:hover {
        background: #0b5ed7;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
        color: white;
    }
    
    .connect-btn.contact-btn {
        background: white;
        color: #0d6efd;
        border: 1px solid #0d6efd;
    }
    
    .connect-btn.contact-btn:hover {
        background: #0d6efd;
        color: white;
        transform: translateY(-2px);
    }
    
    /* ============================================ */
    /* RESPONSIVE DESIGN */
    /* ============================================ */
    
    /* Tablet (768px - 991px) */
    @media (max-width: 991px) {
        .director-hero {
            padding: 60px 0 45px;
        }
        
        .director-hero h1 {
            font-size: 2.5rem;
        }
        
        .director-hero .lead {
            font-size: 1.1rem;
        }
        
        .section-gap {
            padding: 45px 0;
        }
        
        .director-img {
            width: 150px !important;
            height: 150px !important;
        }
        
        .director-name {
            font-size: 1.4rem;
        }
        
        .message-card {
            padding: 1.5rem !important;
        }
        
        .message-card h3 {
            font-size: 1.5rem;
        }
        
        .message-body {
            font-size: 1rem;
        }
    }
    
    /* Mobile Landscape (576px - 767px) */
    @media (max-width: 767px) {
        .director-hero {
            padding: 45px 0 35px;
        }
        
        .director-hero h1 {
            font-size: 2rem;
        }
        
        .director-hero .lead {
            font-size: 1rem;
            padding: 0 15px;
        }
        
        .section-gap {
            padding: 35px 0;
        }
        
        /* Left card adjustments */
        .director-card {
            max-width: 400px;
            margin: 0 auto 25px;
        }
        
        .director-img {
            width: 130px !important;
            height: 130px !important;
        }
        
        .director-name {
            font-size: 1.3rem;
        }
        
        .director-stats h4 {
            font-size: 1.4rem;
        }
        
        .director-stats small {
            font-size: 0.65rem;
        }
        
        /* Right card */
        .message-card {
            padding: 1.25rem !important;
        }
        
        .message-card h3 {
            font-size: 1.35rem;
        }
        
        .message-body {
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        /* Connect box */
        .connect-box {
            padding: 1.25rem !important;
        }
        
        .connect-btn {
            padding: 10px 20px;
            font-size: 0.85rem;
        }
    }
    
    /* Mobile Portrait (< 576px) */
    @media (max-width: 575px) {
        .director-hero {
            padding: 35px 0 25px;
        }
        
        .director-hero h1 {
            font-size: 1.7rem;
        }
        
        .director-hero .lead {
            font-size: 0.9rem;
        }
        
        .section-gap {
            padding: 25px 0;
        }
        
        .director-img {
            width: 100px !important;
            height: 100px !important;
        }
        
        .director-name {
            font-size: 1.2rem;
        }
        
        .director-position {
            font-size: 0.85rem;
            padding: 4px 12px;
        }
        
        .director-stats h4 {
            font-size: 1.3rem;
        }
        
        .director-stats small {
            font-size: 0.6rem;
        }
        
        .message-card {
            padding: 1rem !important;
        }
        
        .message-card h3 {
            font-size: 1.2rem;
        }
        
        .message-card hr {
            width: 40px;
            margin: 15px 0;
        }
        
        .message-body {
            font-size: 0.9rem;
        }
        
        .connect-buttons {
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
        
        .connect-btn {
            width: 100%;
            justify-content: center;
            padding: 10px 16px;
        }
        
        .message-card .mt-4 h5 {
            font-size: 1rem;
        }
        
        .message-card .mt-4 p {
            font-size: 0.85rem;
        }
    }
    
    /* Large Desktop (1200px+) */
    @media (min-width: 1200px) {
        .director-hero h1 {
            font-size: 3.8rem;
        }
        
        .director-hero .lead {
            font-size: 1.4rem;
        }
        
        .director-img {
            width: 200px !important;
            height: 200px !important;
        }
        
        .director-name {
            font-size: 1.8rem;
        }
        
        .message-card h3 {
            font-size: 2rem;
        }
        
        .message-body {
            font-size: 1.1rem;
        }
    }
    
    /* Animations */
    .director-card,
    .message-card,
    .connect-box {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    @media (hover: hover) {
        .director-card:hover,
        .message-card:hover,
        .connect-box:hover {
            transform: translateY(-5px);
        }
    }
    
    /* Print Styles */
    @media print {
        .director-hero {
            background: #f0f0f0;
            color: black;
            padding: 20px 0;
        }
        
        .connect-box,
        .connect-buttons {
            display: none;
        }
        
        .director-card,
        .message-card {
            box-shadow: none;
            border: 1px solid #ddd;
        }
        
        .director-img {
            filter: grayscale(100%);
        }
    }
    
    /* Additional spacing fixes */
    .director-content {
        background: #f8f9fa;
    }
    
    .card {
        margin-bottom: 0;
    }
    
    /* Ensure text is readable */
    .message-body {
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    /* Image fallback styling */
    .director-img[src*="default-avatar"] {
        object-fit: cover;
        background: #e9ecef;
    }
</style>

<!-- ================= HERO ================= -->
<section class="director-hero text-center">
    <div class="container">
        <h1 class="fw-bold mb-3">Message from the Director</h1>
        <p class="lead">
            A Message of Hope, Resilience, and Commitment to the People of Afghanistan
        </p>
    </div>
</section>

<!-- ================= CONTENT ================= -->
<section class="director-content section-gap pb-5">
    <div class="container">
        <div class="row g-4 align-items-start">

            <!-- LEFT CARD -->
            <div class="col-lg-4 d-flex">
                <div class="card director-card shadow mx-auto p-4">

                    <div class="text-center p-4">
                        @if($leader && $leader->image)
                            <img src="{{ asset('uploads/leaders/'.$leader->image) }}" class="director-img mb-3" alt="{{ $leader->name ?? 'Director' }}">
                        @else
                            <img src="https://ui-avatars.com/api/?background=0d6efd&color=fff&bold=true&size=200&name={{ urlencode($leader->name ?? 'Director') }}" class="director-img mb-3" alt="Avatar">
                        @endif

                        <div class="director-name mt-2">
                            {{ $leader->name ?? 'Director Name' }}
                        </div>

                        <div class="director-position mb-3">
                            {{ $leader->position ?? 'Executive Director' }}
                        </div>

                        <p class="text-muted small">
                            {{ Str::limit($leader->biography ?? 'Dedicated to serving the people of Afghanistan with integrity and compassion.', 170) }}
                        </p>
                    </div>

                    <div class="director-stats p-4">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <h4 class="text-primary">20+</h4>
                                <small>Years of Service</small>
                            </div>
                            <div class="col-6 mb-3">
                                <h4 class="text-primary">34</h4>
                                <small>Provinces Reached</small>
                            </div>
                            <div class="col-6">
                                <h4 class="text-primary">17M+</h4>
                                <small>Beneficiaries</small>
                            </div>
                            <div class="col-6">
                                <h4 class="text-primary">250+</h4>
                                <small>Projects</small>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT CARD -->
            <div class="col-lg-8">
                <div class="card message-card shadow border-0 p-5 h-100">

                    <h3 class="fw-bold mb-3">{{ $message->title ?? 'A Message of Hope and Resilience' }}</h3>
                    <hr>
                    <div class="message-body mb-4">
                        {!! nl2br(e($message->message ?? 'Dear Friends and Supporters,<br><br>It is with great honor and humility that I share this message with you. Our commitment to the people of Afghanistan remains unwavering as we continue our mission to bring hope, development, and sustainable change to communities across the nation.<br><br>Together with our dedicated team and generous partners, we have reached millions of lives, implemented hundreds of projects, and touched hearts in every province. This journey is far from over, and with your continued support, we will achieve even greater milestones.<br><br>Thank you for standing with us. Together, we are building a brighter future for Afghanistan.')) !!}
                    </div>
                    <hr>

                    <div class="mt-4">
                        <p class="mb-1">With gratitude and hope,</p>
                        <h5 class="fw-bold mb-0">{{ $leader->name ?? 'Director Name' }}</h5>
                        <p class="mb-0">{{ $leader->position ?? 'Executive Director' }}</p>
                        @if($leader && $leader->email)
                            <p class="text-primary">{{ $leader->email }}</p>
                        @endif
                    </div>

                    <div class="connect-box mt-5 p-4 text-center rounded-4">
                        <h5 class="fw-bold mb-2">Connect With Us</h5>
                        <p class="text-muted mb-3">
                            Have questions or want to collaborate? We are always ready.
                        </p>

                        <div class="connect-buttons">
                            @if($leader && $leader->email)
                                <a href="mailto:{{ $leader->email }}" class="connect-btn email-btn">
                                    ✉️ Email the Director
                                </a>
                            @endif
                            <a href="{{ url('/contact') }}" class="connect-btn contact-btn">
                                📝 Contact Form
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection