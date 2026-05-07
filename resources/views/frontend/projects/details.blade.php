@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Project Details Page -->
<div class="project-details-page-advanced">
    <!-- Hero Section -->
    <div class="project-hero-advanced">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <i class="bi bi-grid-fill"></i> {{ $project->category->name }}
                    </div>
                    <h1 class="hero-title">{{ $project->title }}</h1>
                    <div class="hero-description-wrapper">
                        <p class="hero-description">
                            {{ $project->full_description }}
                        </p>
                    </div>
                    <div class="hero-stats-mini">
                        <div class="mini-stat">
                            <i class="bi bi-people-fill"></i>
                            <span>
                                @php
                                    if($project->beneficiary_selection_type == 'number') {
                                        $beneficiaryCount = $project->expected_beneficiary_count ?? 0;
                                    } else {
                                        $beneficiaryCount = $project->unique_beneficiaries ?? 0;
                                    }
                                @endphp
                                {{ number_format($beneficiaryCount) }} Beneficiaries
                            </span>
                        </div>
                        <div class="mini-stat">
                            <i class="bi bi-calendar3"></i>
                            <span>
                                {{ \Carbon\Carbon::parse($project->start_date)->format('Y') }}
                                -
                                {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y') : 'Ongoing' }}
                            </span>
                        </div>
                        <div class="mini-stat">
                            <i class="bi bi-building"></i>
                            <span>{{ $project->donor->name }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image-wrapper">
                        <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" class="hero-image-advanced">
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-wave-bottom">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path fill="#f8f9fa" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
            </svg>
        </div>
    </div>

    <div class="container py-5">
        <!-- Section Header -->
        <div class="section-header-advanced text-center">
            <span class="section-badge-advanced">
                <i class="bi bi-info-circle-fill"></i> Project Information
            </span>
            <h2 class="section-title-advanced">About This Project</h2>
            <p class="section-description-advanced">
                Detailed information about the project's implementation, goals, and impact
            </p>
            <div class="title-decoration">
                <span></span>
                <i class="bi bi-folder2-open"></i>
                <span></span>
            </div>
        </div>

        <div class="row g-5 mt-2" id="mainContentRow">
            <!-- LEFT COLUMN - Main Content (Project Details) -->
            <div class="col-lg-8" id="leftColumn">
                <!-- Project Details Card -->
                <div class="detail-card-advanced">
                    <div class="detail-card-header">
                        <div class="header-icon">
                            <i class="bi bi-file-text-fill"></i>
                        </div>
                        <h3>Project Details</h3>
                    </div>
                    <div class="detail-card-body">
                        <div class="project-details-content">
                            {!! nl2br(e($project->details_text)) !!}
                        </div>
                    </div>
                </div>

                <!-- Implementation Areas Card -->
                <div class="detail-card-advanced mt-4">
                    <div class="detail-card-header">
                        <div class="header-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h4>Implementation Areas</h4>
                    </div>
                    <div class="detail-card-body">
                        <div class="row g-2">
                            @foreach($project->provinces as $province)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <span class="area-badge-advanced">
                                        <i class="bi bi-pin-map-fill"></i>
                                        {{ $province->name }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

               

            </div>

            <!-- RIGHT COLUMN - Sticky Sidebar -->
            <div class="col-lg-4" id="rightColumn">
                <div class="sidebar-advanced" id="stickyCard">
                    <!-- Donor Info -->
                    <div class="info-card-advanced">
                        <div class="info-card-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <div class="info-card-content">
                            <h6>Donor Organization</h6>
                            <p>{{ $project->donor->name }}</p>
                        </div>
                    </div>

                    <!-- Duration Info -->
                    <div class="info-card-advanced">
                        <div class="info-card-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="info-card-content">
                            <h6>Project Duration</h6>
                            <p>
                                {{ \Carbon\Carbon::parse($project->start_date)->format('F Y') }} - 
                                {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('F Y') : 'Present' }}
                            </p>
                            <div class="duration-badge">
                                <i class="bi bi-calendar-range"></i>
                                <span>{{ \Carbon\Carbon::parse($project->start_date)->diffInDays($project->end_date ?? now()) }} Days Total</span>
                            </div>
                        </div>
                    </div>

                    <!-- Status Info -->
                    <div class="info-card-advanced">
                        <div class="info-card-icon">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <div class="info-card-content">
                            <h6>Project Status</h6>
                            <span class="status-badge-advanced {{ $project->status }}">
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

                    <!-- Support Card -->
                    <div class="support-card-advanced">
                        <div class="support-icon-wrapper">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                        <h5 style="color: white;">Support This Project</h5>
                        <p>
                            Your contribution helps us reach more beneficiaries and create lasting impact across Afghanistan.
                        </p>
                        <div class="support-stats-advanced">
                            <div class="support-stat-item">
                                <i class="bi bi-people-fill"></i>
                                <span>{{ number_format($beneficiaryCount) }}+ Beneficiaries</span>
                            </div>
                            <div class="support-stat-item">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>{{ $project->provinces->count() }} Provinces</span>
                            </div>
                        </div>
                        <a href="{{ route('donation.index') }}" class="btn-donate-advanced">
                            <i class="bi bi-gift-fill"></i>
                            Donate Now
                            <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Projects Section -->
        @if($relatedProjects->count() > 0)
        <div class="related-section-advanced mt-5">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-diagram-3-fill"></i> Related Projects
                </span>
                <h2 class="section-title-advanced">More in {{ $project->category->name }}</h2>
                <p class="section-description-advanced">
                    Discover other impactful projects in the same thematic area
                </p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                    <span></span>
                </div>
            </div>

            <div class="row g-4">
                @foreach($relatedProjects as $rel)
                @php
                    if($rel->beneficiary_selection_type == 'number') {
                        $relBeneficiaryCount = $rel->expected_beneficiary_count ?? 0;
                    } else {
                        $relBeneficiaryCount = $rel->unique_beneficiaries ?? 0;
                    }
                @endphp
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('project.details', $rel->slug) }}" class="related-card-link">
                        <div class="related-card-advanced">
                            <div class="related-card-image">
                                <img src="{{ asset('storage/'.$rel->image) }}" alt="{{ $rel->title }}">
                                <div class="related-card-category">{{ $rel->category->name }}</div>
                            </div>
                            <div class="related-card-content">
                                <h5 class="related-card-title">{{ Str::limit($rel->title, 50) }}</h5>
                                <p class="related-card-desc">{{ Str::limit($rel->short_description, 80) }}</p>
                                <div class="related-card-footer">
                                    <div class="beneficiary-info">
                                        <i class="bi bi-people-fill"></i>
                                        <span>{{ number_format($relBeneficiaryCount) }}</span>
                                    </div>
                                    <div class="view-link">
                                        View Project <i class="bi bi-arrow-right-short"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Advanced Styling -->
<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.project-details-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.project-hero-advanced {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.project-hero-advanced::before {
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
    color: white;
}

.hero-title {
    font-size: 3rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 20px;
    word-wrap: break-word;
    word-break: break-word;
}

.hero-description-wrapper {
    margin-bottom: 25px;
}

.hero-description {
    font-size: 1.1rem;
    color: #cbd5e1;
    line-height: 1.6;
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
    overflow-wrap: break-word;
}

.hero-stats-mini {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.mini-stat {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.1);
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 0.85rem;
}

.mini-stat i {
    color: #ffc107;
}

.hero-image-wrapper {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 40px -15px rgba(0, 0, 0, 0.3);
}

.hero-image-advanced {
    width: 100%;
    border-radius: 24px;
    transition: transform 0.5s ease;
}

.hero-image-wrapper:hover .hero-image-advanced {
    transform: scale(1.03);
}

.hero-image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.2), transparent);
    pointer-events: none;
}

.hero-wave-bottom {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    line-height: 0;
}

/* Section Header */
.section-header-advanced {
    margin-bottom: 40px;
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
    font-size: 2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 12px;
    word-wrap: break-word;
    word-break: break-word;
}

.section-description-advanced {
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
    font-size: 0.95rem;
    word-wrap: break-word;
    word-break: break-word;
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

/* Detail Cards */
.detail-card-advanced {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

.detail-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px 25px;
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    border-bottom: 2px solid #eef2f6;
}

.header-icon {
    width: 45px;
    height: 45px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.3rem;
    color: #0d6efd;
}

.detail-card-header h3, .detail-card-header h4 {
    margin: 0;
    font-weight: 700;
    color: #0f172a;
}

.detail-card-body {
    padding: 25px;
}

.project-details-content {
    color: #334155;
    line-height: 1.8;
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
    overflow-wrap: break-word;
}

.project-details-content p {
    margin-bottom: 15px;
}

.project-details-content ul, 
.project-details-content ol {
    margin-bottom: 15px;
    padding-left: 20px;
}

.project-details-content li {
    margin-bottom: 8px;
}

/* Area Badge */
.area-badge-advanced {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    background: #f8fafc;
    padding: 10px 16px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
    color: #0f172a;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.area-badge-advanced:hover {
    background: #0d6efd;
    color: white;
    border-color: #0d6efd;
    transform: translateY(-2px);
}

.area-badge-advanced i {
    font-size: 0.8rem;
    flex-shrink: 0;
}

/* Gallery */
.gallery-image-wrapper {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
    aspect-ratio: 1;
}

.gallery-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-image-wrapper:hover .gallery-image {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(13, 110, 253, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-image-wrapper:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay i {
    font-size: 2rem;
    color: white;
}

/* Sidebar - Sticky Card */
.sidebar-advanced {
    /* No default positioning - handled by JS */
}

.info-card-advanced {
    background: white;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: flex-start;
    gap: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.info-card-advanced:hover {
    transform: translateX(5px);
}

.info-card-icon {
    width: 50px;
    height: 50px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.info-card-icon i {
    font-size: 1.5rem;
    color: #0d6efd;
}

.info-card-content {
    flex: 1;
    min-width: 0;
}

.info-card-content h6 {
    font-size: 0.7rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.info-card-content p {
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 8px;
    word-wrap: break-word;
    word-break: break-word;
    overflow-wrap: break-word;
}

.duration-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f1f5f9;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    color: #64748b;
}

.status-badge-advanced {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-badge-advanced.completed {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-badge-advanced.ongoing {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.status-badge-advanced.planned {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

/* Support Card */
.support-card-advanced {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 24px;
    padding: 30px 25px;
    text-align: center;
    color: white;
    margin-top: 0;
    position: relative;
    overflow: hidden;
}

.support-card-advanced::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 100%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    pointer-events: none;
}

.support-icon-wrapper {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.support-icon-wrapper i {
    font-size: 2rem;
    color: #ff6b6b;
}

.support-card-advanced h5 {
    font-weight: 800;
    margin-bottom: 12px;
    word-wrap: break-word;
    word-break: break-word;
}

.support-card-advanced p {
    color: #94a3b8;
    font-size: 0.85rem;
    line-height: 1.6;
    margin-bottom: 20px;
    word-wrap: break-word;
    word-break: break-word;
}

.support-stats-advanced {
    text-align: left;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 15px;
    margin-bottom: 25px;
}

.support-stat-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 0;
    color: #cbd5e1;
    font-size: 0.85rem;
}

.support-stat-item i {
    width: 25px;
    color: #ffc107;
    flex-shrink: 0;
}

.btn-donate-advanced {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #ffc107;
    color: #1e2a3a;
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-donate-advanced:hover {
    background: #ffca2c;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
}

/* Related Section */
.related-section-advanced {
    margin-top: 60px;
}

.related-card-link {
    text-decoration: none;
    display: block;
    height: 100%;
}

.related-card-advanced {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    height: 100%;
}

.related-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 35px rgba(13, 110, 253, 0.12);
}

.related-card-image {
    position: relative;
    height: 180px;
    overflow: hidden;
}

.related-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.related-card-advanced:hover .related-card-image img {
    transform: scale(1.05);
}

.related-card-category {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: rgba(13, 110, 253, 0.9);
    color: white;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.related-card-content {
    padding: 18px;
}

.related-card-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
    line-height: 1.4;
    word-wrap: break-word;
    word-break: break-word;
}

.related-card-desc {
    font-size: 0.75rem;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 15px;
    word-wrap: break-word;
    word-break: break-word;
}

.related-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.beneficiary-info {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.7rem;
    color: #ffc107;
    font-weight: 600;
}

.view-link {
    font-size: 0.7rem;
    color: #0d6efd;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    transition: all 0.3s ease;
}

.related-card-advanced:hover .view-link i {
    transform: translateX(3px);
}

/* Container */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Row Gap */
.row.g-5 {
    --bs-gutter-x: 3rem;
    row-gap: 2rem;
}

/* Additional text wrapping utilities */
.text-wrap-normal {
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
    overflow-wrap: break-word;
}

/* For long URLs or text without spaces */
.break-all {
    word-break: break-all;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.2rem;
    }
    
    .hero-description {
        font-size: 1rem;
    }
    
    .section-title-advanced {
        font-size: 1.8rem;
    }
    
    .hero-image-wrapper {
        margin-top: 30px;
    }
    
    #stickyCard {
        position: relative !important;
        top: 0 !important;
        width: 100% !important;
    }
}

@media (max-width: 768px) {
    .project-hero-advanced {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-description {
        font-size: 0.9rem;
    }
    
    .hero-stats-mini {
        gap: 12px;
    }
    
    .mini-stat {
        font-size: 0.7rem;
        padding: 6px 14px;
    }
    
    .section-title-advanced {
        font-size: 1.5rem;
    }
    
    .detail-card-header {
        padding: 15px 20px;
    }
    
    .detail-card-body {
        padding: 20px;
    }
    
    .project-details-content {
        font-size: 0.9rem;
        line-height: 1.7;
    }
    
    .related-card-image {
        height: 160px;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
        padding: 6px 14px;
    }
    
    .hero-title {
        font-size: 1.5rem;
    }
    
    .section-badge-advanced {
        font-size: 0.7rem;
    }
    
    .section-title-advanced {
        font-size: 1.3rem;
    }
    
    .detail-card-header h3, .detail-card-header h4 {
        font-size: 1.1rem;
    }
    
    .area-badge-advanced {
        font-size: 0.7rem;
        padding: 8px 12px;
        white-space: normal;
        word-break: break-word;
    }
    
    .support-card-advanced {
        padding: 25px 20px;
    }
    
    .related-card-title {
        font-size: 0.9rem;
    }
    
    .info-card-advanced {
        flex-direction: column;
        text-align: center;
    }
    
    .info-card-icon {
        margin: 0 auto;
    }
}
</style>

<!-- Sticky Sidebar JavaScript (Now for RIGHT column) -->
<script>
(function() {
    'use strict';
    
    function initSticky() {
        // Only run on desktop (992px and above)
        if (window.innerWidth < 992) return;
        
        const stickyElement = document.getElementById('stickyCard');
        const rightColumn = document.getElementById('rightColumn');
        const leftColumn = document.getElementById('leftColumn');
        
        if (!stickyElement || !rightColumn || !leftColumn) return;
        
        // Try to get fixed navbar height - adjust selector as needed
        let headerHeight = 90;
        const header = document.getElementById('ftco-navbar');
        if (header) {
            headerHeight = header.offsetHeight;
        } else if (document.querySelector('.navbar')) {
            headerHeight = document.querySelector('.navbar').offsetHeight;
        } else if (document.querySelector('header')) {
            headerHeight = document.querySelector('header').offsetHeight;
        }
        
        const stickyTopOffset = 20; // Extra offset from header
        
        // Reset styles
        stickyElement.style.position = '';
        stickyElement.style.top = '';
        stickyElement.style.width = '';
        stickyElement.style.left = '';
        
        // Set initial width
        stickyElement.style.width = rightColumn.offsetWidth + 'px';
        
        // Make right column relative for absolute positioning when needed
        rightColumn.style.position = 'relative';
        rightColumn.style.height = 'auto';
        
        function handleScroll() {
            const currentScroll = window.scrollY;
            
            // Get positions relative to document
            const rightColumnRect = rightColumn.getBoundingClientRect();
            const parentTop = rightColumn.parentElement.getBoundingClientRect().top + currentScroll;
            const leftBottom = leftColumn.getBoundingClientRect().bottom + currentScroll;
            const stickyElementHeight = stickyElement.offsetHeight;
            
            // Calculate start position (when card should become sticky)
            const startSticky = parentTop - headerHeight - stickyTopOffset;
            
            // Calculate end position (when to stop sticking to avoid footer)
            const endSticky = leftBottom - stickyElementHeight;
            
            if (currentScroll >= startSticky && currentScroll <= endSticky) {
                // STICKY ZONE - card becomes fixed
                const rightPos = rightColumn.getBoundingClientRect().left;
                stickyElement.style.position = 'fixed';
                stickyElement.style.top = headerHeight + stickyTopOffset + 'px';
                stickyElement.style.left = rightPos + 'px';
                stickyElement.style.width = rightColumn.offsetWidth + 'px';
                stickyElement.style.zIndex = '999';
                stickyElement.style.bottom = 'auto';
            } 
            else if (currentScroll < startSticky) {
                // ABOVE STICKY ZONE - normal relative position
                stickyElement.style.position = 'relative';
                stickyElement.style.top = '0';
                stickyElement.style.left = '0';
                stickyElement.style.width = 'auto';
                stickyElement.style.bottom = 'auto';
            } 
            else if (currentScroll > endSticky) {
                // BELOW STICKY ZONE - absolute at bottom of container
                const bottomOffset = leftColumn.offsetHeight - stickyElementHeight;
                stickyElement.style.position = 'absolute';
                stickyElement.style.top = bottomOffset + 'px';
                stickyElement.style.left = '0';
                stickyElement.style.width = '100%';
                stickyElement.style.bottom = 'auto';
            }
        }
        
        function handleResize() {
            // Reset for mobile
            if (window.innerWidth < 992) {
                stickyElement.style.position = '';
                stickyElement.style.top = '';
                stickyElement.style.width = '';
                stickyElement.style.left = '';
                return;
            }
            // Update width on resize
            stickyElement.style.width = rightColumn.offsetWidth + 'px';
            handleScroll();
        }
        
        // Add event listeners
        window.addEventListener('scroll', handleScroll);
        window.addEventListener('resize', handleResize);
        
        // Initial call
        handleScroll();
        
        // Observe left column content changes to re-calculate positioning
        const observer = new MutationObserver(function() {
            handleResize();
        });
        observer.observe(leftColumn, { childList: true, subtree: true, attributes: true });
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSticky);
    } else {
        initSticky();
    }
    
    // Re-run on window load and orientation change
    window.addEventListener('load', function() {
        setTimeout(initSticky, 100);
    });
    window.addEventListener('orientationchange', function() {
        setTimeout(initSticky, 200);
    });
})();

// Gallery Modal JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('galleryModal');
    if (modal) {
        const fullSizeImage = document.getElementById('fullSizeImage');
        const prevBtn = document.getElementById('prevImageBtn');
        const nextBtn = document.getElementById('nextImageBtn');
        let currentIndex = 0;
        let images = [];
        
        // Collect all gallery image paths
        document.querySelectorAll('.gallery-image-wrapper').forEach((wrapper, idx) => {
            const img = wrapper.querySelector('img');
            if (img) {
                images.push(img.src);
                wrapper.addEventListener('click', () => {
                    currentIndex = idx;
                    fullSizeImage.src = images[currentIndex];
                });
            }
        });
        
        // Previous button
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + images.length) % images.length;
                fullSizeImage.src = images[currentIndex];
            });
        }
        
        // Next button
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % images.length;
                fullSizeImage.src = images[currentIndex];
            });
        }
        
        // Keyboard navigation
        modal.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft' && prevBtn) {
                prevBtn.click();
            } else if (e.key === 'ArrowRight' && nextBtn) {
                nextBtn.click();
            }
        });
    }
});
</script>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

@endsection