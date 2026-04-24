@extends('frontend.master')

@section('home')

<div class="project-page">

<div class="container py-5">


<!-- HERO SECTION -->
<div class="hero-wrapper">
    <div class="row align-items-center hero-section">
        <div class="col-lg-6 hero-text">
            <span class="category-badge">{{ $project->category->name }}</span>
            <h1 class="project-title display-4 fw-bold mt-3">{{ $project->title }}</h1>
            <div class="title-divider"></div>
            <p class="project-description lead">
                {{ $project->full_description }}
            </p>

            <div class="row stats g-3 mt-4">
                <div class="col-sm-6">
                    <div class="stat-box">
                        <div class="stat-icon bg-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="stat-info">
                            <h4 class="stat-number">{{ number_format($project->unique_beneficiaries) }}</h4>
                            <span class="stat-label">Beneficiaries</span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="stat-box">
                        <div class="stat-icon bg-success">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div class="stat-info">
                            <h4 class="stat-number">
                                {{ \Carbon\Carbon::parse($project->start_date)->format('Y') }}
                                -
                                {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y') : 'Ongoing' }}
                            </h4>
                            <span class="stat-label">Duration</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 hero-image">
            <div class="image-box">
                <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}">
                <div class="image-overlay"></div>
            </div>
        </div>
    </div>
</div>

<!-- DETAILS SECTION -->
<div class="row mt-5 g-4">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-custom">
                <i class="bi bi-file-text-fill"></i>
                <h3>Project Details</h3>
            </div>
            <div class="card-body-custom">
                <p>{{ $project->details_text }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="sidebar-sticky">
            <div class="info-box">
                <div class="info-icon">
                    <i class="bi bi-building"></i>
                </div>
                <div class="info-content">
                    <h6>Donor Organization</h6>
                    <p>{{ $project->donor->name }}</p>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="info-content">
                    <h6>Project Duration</h6>
                    <p>
                        {{ \Carbon\Carbon::parse($project->start_date)->format('F Y') }} - 
                        {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('F Y') : 'Present' }}
                    </p>
                    <div class="duration-days">
                        <i class="bi bi-calendar-range"></i>
                        <span>{{ \Carbon\Carbon::parse($project->start_date)->diffInDays($project->end_date ?? now()) }} Days Total</span>
                    </div>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div class="info-content">
                    <h6>Project Status</h6>
                    <span class="status-badge {{ $project->status }}">
                        @if($project->status == 'completed')
                            <i class="bi bi-check-circle-fill"></i>
                        @elseif($project->status == 'ongoing')
                            <i class="bi bi-play-circle-fill"></i>
                        @else
                            <i class="bi bi-clock-fill"></i>
                        @endif
                        {{ ucfirst($project->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- IMPLEMENTATION AREA & SUPPORT -->
<div class="row mt-4 g-4">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-custom">
                <i class="bi bi-geo-alt-fill"></i>
                <h4>Implementation Areas</h4>
            </div>
            <div class="card-body-custom">
                <div class="areas-wrapper">
                    @foreach($project->provinces as $province)
                        <span class="area-badge">
                            <i class="bi bi-pin-map-fill"></i>
                            {{ $province->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="support-box">
            <div class="support-icon">
                <i class="bi bi-heart-fill"></i>
            </div>
            <h5>Support This Project</h5>
            <p>
                Your contribution helps us reach more beneficiaries and create lasting impact across Afghanistan.
            </p>
            <div class="support-stats">
                <div class="support-stat">
                    <i class="bi bi-people-fill"></i>
                    <span>{{ number_format($project->unique_beneficiaries) }}+ Beneficiaries</span>
                </div>
                <div class="support-stat">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>{{ $project->provinces->count() }} Provinces</span>
                </div>
            </div>
            <a href="#" class="btn-donate">
                <i class="bi bi-gift-fill"></i>
                Donate Now
                <i class="bi bi-arrow-right-short"></i>
            </a>
        </div>
    </div>
</div>

<hr class="section-divider">

<!-- RELATED PROJECTS -->
<div class="related-section">
    <div class="section-header text-center">
        <span class="ellipse-title">Related Projects</span>
        <h3 class="related-title">
            <i class="bi bi-diagram-3-fill"></i>
            Explore More in {{ $project->category->name }}
        </h3>
        <p class="related-subtitle">
            Discover other impactful projects in the same thematic area
        </p>
        <div class="title-divider mx-auto"></div>
    </div>

    <div class="row g-4 mt-2">
        @foreach($relatedProjects as $rel)
        <div class="col-lg-4 col-md-6">
            <div class="project-card">
                <div class="card-image">
                    <img src="{{ asset('storage/'.$rel->image) }}" alt="{{ $rel->title }}">
                    <div class="card-category">{{ $rel->category->name }}</div>
                </div>
                <div class="card-content">
                    <h5 class="project-name">{{ $rel->title }}</h5>
                    <p class="project-desc">{{ Str::limit($rel->short_description, 100) }}</p>
                    <div class="project-info">
                        <div class="beneficiaries">
                            <i class="bi bi-people-fill"></i>
                            <div>
           <span class="beneficiary-count">{{ number_format($rel->beneficiaries->count()) }}</span>
                                <span class="beneficiary-label">Beneficiaries</span>
                            </div>
                        </div>
                        <a href="{{ route('project.details', $rel->slug) }}" class="view-btn">
                            View Project
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

</div>
</div>

<!-- ================= CUSTOM STYLES ================= -->
<style>
    /* ===== GLOBAL STYLES ===== */
    .project-page {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        overflow-x: hidden;
    }

    /* ===== BREADCRUMB ===== */
    .breadcrumb-box {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        padding: 12px 20px;
        background: white;
        border-radius: 50px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .breadcrumb-box a {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .breadcrumb-box a:hover {
        color: #0a58ca;
    }

    .breadcrumb-box span {
        color: #adb5bd;
    }

    .breadcrumb-box .active {
        color: #6c757d;
        font-weight: 500;
    }

    /* ===== HERO SECTION ===== */
    .hero-wrapper {
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .hero-wrapper {
            padding: 25px;
        }
    }

    .category-badge {
        display: inline-block;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .project-title {
        background: linear-gradient(135deg, #1e2a3a, #0d6efd);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
    }

    .title-divider {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #0d6efd, #86b7fe);
        margin: 15px 0;
        border-radius: 3px;
    }

    .project-description {
        color: #4a5568;
        line-height: 1.7;
    }

    /* Stats Boxes */
    .stat-box {
        background: #f8f9fa;
        border-radius: 20px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .stat-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        font-size: 1.5rem;
        color: white;
    }

    .stat-icon.bg-primary {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
    }

    .stat-icon.bg-success {
        background: linear-gradient(135deg, #198754, #157347);
    }

    .stat-info {
        flex: 1;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 800;
        margin: 0;
        color: #1e2a3a;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #6c757d;
    }

    /* Hero Image */
    .hero-image {
        position: relative;
    }

    .image-box {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 35px rgba(0,0,0,0.1);
    }

    .image-box img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.5s ease;
    }

    .image-box:hover img {
        transform: scale(1.03);
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(13,110,253,0.1), transparent);
        pointer-events: none;
    }

    /* ===== CARD BOX ===== */
    .card-box {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: 100%;
    }

    .card-header-custom {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 25px;
        background: linear-gradient(135deg, #f8f9fa, #ffffff);
        border-bottom: 2px solid #f0f0f0;
    }

    .card-header-custom i {
        font-size: 1.5rem;
        color: #0d6efd;
    }

    .card-header-custom h3, .card-header-custom h4 {
        margin: 0;
        font-weight: 700;
        color: #1e2a3a;
    }

    .card-body-custom {
        padding: 25px;
    }

    .card-body-custom p {
        color: #4a5568;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* ===== SIDEBAR ===== */
    .sidebar-sticky {
        position: sticky;
        top: 20px;
    }

    .info-box {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }

    .info-box:hover {
        transform: translateX(5px);
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background: rgba(13, 110, 253, 0.1);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .info-icon i {
        font-size: 1.5rem;
        color: #0d6efd;
    }

    .info-content {
        flex: 1;
    }

    .info-content h6 {
        font-weight: 700;
        color: #6c757d;
        font-size: 0.8rem;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-content p {
        margin-bottom: 8px;
        color: #1e2a3a;
        font-weight: 500;
    }

    .duration-days {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f8f9fa;
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 0.75rem;
        color: #6c757d;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-badge.completed {
        background: rgba(25, 135, 84, 0.1);
        color: #198754;
    }

    .status-badge.ongoing {
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }

    .status-badge.planned {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }

    /* ===== IMPLEMENTATION AREAS ===== */
    .areas-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .area-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, #f8f9fa, #ffffff);
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #1e2a3a;
        border: 1px solid #e0e4e8;
        transition: all 0.3s;
    }

    .area-badge:hover {
        background: #0d6efd;
        color: white;
        border-color: #0d6efd;
        transform: translateY(-2px);
    }

    .area-badge i {
        font-size: 0.8rem;
    }

    /* ===== SUPPORT BOX ===== */
    .support-box {
        background: linear-gradient(135deg, #0a2540, #1e3a5f);
        border-radius: 24px;
        padding: 30px 25px;
        text-align: center;
        color: white;
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        position: relative;
        overflow: hidden;
    }

    .support-box::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .support-icon {
        width: 70px;
        height: 70px;
        background: rgba(255,255,255,0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .support-icon i {
        font-size: 2rem;
        color: #ff6b6b;
    }

    .support-box h5 {
        font-weight: 800;
        margin-bottom: 15px;
    }

    .support-box p {
        color: rgba(255,255,255,0.8);
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .support-stats {
        text-align: left;
        margin-bottom: 25px;
        padding: 15px;
        background: rgba(255,255,255,0.08);
        border-radius: 16px;
    }

    .support-stat {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        color: rgba(255,255,255,0.9);
        font-size: 0.9rem;
    }

    .support-stat i {
        width: 25px;
        color: #ffc107;
    }

    .btn-donate {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #ffc107;
        color: #1e2a3a;
        padding: 12px 28px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s;
        width: 100%;
    }

    .btn-donate:hover {
        background: #ffca2c;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255,193,7,0.3);
        color: #1e2a3a;
    }

    /* ===== SECTION DIVIDER ===== */
    .section-divider {
        margin: 50px 0;
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, #dee2e6, transparent);
    }

    /* ===== RELATED PROJECTS ===== */
    .related-section {
        margin-top: 20px;
    }

    .section-header {
        margin-bottom: 30px;
    }

    .ellipse-title {
        display: inline-block;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .related-title {
        font-weight: 800;
        color: #1e2a3a;
        margin-bottom: 10px;
    }

    .related-title i {
        color: #0d6efd;
        margin-right: 8px;
    }

    .related-subtitle {
        color: #6c757d;
    }

    /* Project Cards */
    .project-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }

    .project-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .card-image {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .project-card:hover .card-image img {
        transform: scale(1.05);
    }

    .card-category {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: rgba(13, 110, 253, 0.9);
        color: white;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
        backdrop-filter: blur(4px);
    }

    .card-content {
        padding: 20px;
    }

    .project-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e2a3a;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .project-desc {
        color: #6c757d;
        font-size: 0.85rem;
        line-height: 1.5;
        margin-bottom: 15px;
    }

    .project-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .beneficiaries {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .beneficiaries i {
        color: #ffc107;
        font-size: 1.1rem;
    }

    .beneficiary-count {
        font-weight: 800;
        color: #1e2a3a;
        font-size: 0.9rem;
    }

    .beneficiary-label {
        font-size: 0.7rem;
        color: #6c757d;
        display: block;
    }

    .view-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: transparent;
        border: 1px solid #dee2e6;
        padding: 6px 14px;
        border-radius: 50px;
        color: #1e2a3a;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s;
    }

    .view-btn:hover {
        background: #0d6efd;
        border-color: #0d6efd;
        color: white;
    }

    .view-btn i {
        transition: transform 0.3s;
    }

    .view-btn:hover i {
        transform: translateX(3px);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .hero-text {
            margin-bottom: 30px;
        }
        
        .sidebar-sticky {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .hero-wrapper {
            padding: 20px;
        }
        
        .project-title {
            font-size: 1.8rem;
        }
        
        .stat-number {
            font-size: 1.2rem;
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            font-size: 1.2rem;
        }
        
        .card-header-custom {
            padding: 15px 20px;
        }
        
        .card-body-custom {
            padding: 20px;
        }
        
        .info-box {
            padding: 15px;
        }
        
        .support-box {
            padding: 25px 20px;
        }
    }

    @media (max-width: 576px) {
        .breadcrumb-box {
            padding: 10px 15px;
            font-size: 0.85rem;
        }
        
        .project-title {
            font-size: 1.5rem;
        }
        
        .stat-box {
            padding: 12px;
        }
        
        .stat-number {
            font-size: 1rem;
        }
        
        .stat-label {
            font-size: 0.75rem;
        }
        
        .project-name {
            font-size: 1rem;
        }
    }

    /* ===== ANIMATIONS ===== */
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

    .hero-wrapper, .card-box, .info-box, .support-box, .project-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
    }

    .hero-wrapper { animation-delay: 0.05s; }
    .card-box { animation-delay: 0.1s; }
    .info-box:nth-child(1) { animation-delay: 0.15s; }
    .info-box:nth-child(2) { animation-delay: 0.2s; }
    .info-box:nth-child(3) { animation-delay: 0.25s; }
    .support-box { animation-delay: 0.3s; }
    .project-card:nth-child(1) { animation-delay: 0.1s; }
    .project-card:nth-child(2) { animation-delay: 0.2s; }
    .project-card:nth-child(3) { animation-delay: 0.3s; }
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

@endsection