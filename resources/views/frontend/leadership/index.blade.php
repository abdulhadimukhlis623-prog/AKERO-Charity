@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Leadership Page -->
<div class="leadership-page-advanced">
    <!-- Hero Section -->
    <div class="leadership-hero-advanced">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-people-fill"></i> Our Team
                    </div>
                    <h1 class="hero-title">Our Leadership</h1>
                    <p class="hero-description">
                        Guided by experienced professionals dedicated to creating positive change across Afghanistan.
                        Our leadership team brings decades of expertise in humanitarian action, development,
                        and organizational excellence.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $groups->sum(function($g) { return $g->leaders->count(); }) }}</span>
                            <span class="stat-label">Leadership Team</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $groups->count() }}</span>
                            <span class="stat-label">Departments</span>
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
        @foreach($groups as $groupIndex => $group)
        <!-- Section Header for each group -->
        <div class="group-section">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-people-fill"></i> {{ $group->name }}
                </span>
                <h2 class="section-title-advanced">{{ $group->name }}</h2>
                <p class="section-description-advanced">
                    {{ $group->description ?? 'Dedicated professionals committed to excellence and impactful humanitarian work.' }}
                </p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-person-bounding-box"></i>
                    <span></span>
                </div>
            </div>

            <!-- Leaders Grid -->
            <div class="leaders-grid">
                <div class="row g-4">
                    @foreach($group->leaders as $leaderIndex => $leader)
                    <div class="col-lg-4 col-md-6">
                        <a href="{{ route('leadership.show', $leader->id) }}" class="leader-card-link">
                            <div class="leader-card-modern">
                                <div class="card-image-wrapper">
                                    @php
                                        $imageUrl = $leader->image ? asset('uploads/leaders/'.$leader->image) : null;
                                    @endphp
                                    @if($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $leader->name }}" class="leader-image">
                                    @else
                                        <div class="leader-image-placeholder">
                                            <i class="bi bi-person-circle"></i>
                                        </div>
                                    @endif
                                    <div class="card-hover-overlay">
                                        <div class="overlay-content">
                                            <i class="bi bi-eye-fill"></i>
                                            <span>View Profile</span>
                                        </div>
                                    </div>
                                    <div class="card-badge">
                                        <span class="badge-leader">Leadership</span>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="card-meta">
                                        <span class="meta-position">
                                            <i class="bi bi-briefcase-fill"></i> {{ $leader->position }}
                                        </span>
                                    </div>
                                    <h4 class="card-title">{{ $leader->name }}</h4>
                                    <p class="card-excerpt">{{ Str::limit($leader->quote ?? 'Making a difference through dedicated service', 80) }}</p>
                                    <div class="card-footer">
                                        <div class="author-info">
                                            <i class="bi bi-person-badge"></i>
                                            <span>{{ $leader->group->name }}</span>
                                        </div>
                                        <div class="card-actions">
                                            <div class="action-icon">
                                                <i class="bi bi-arrow-right-circle-fill"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach

        <!-- Join Our Team CTA -->
        <div class="join-team-cta">
            <div class="cta-content">
                <div class="cta-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div class="cta-text">
                    <h3>Join Our Team</h3>
                    <p>We're always looking for passionate individuals to join our mission. 
                       Be part of a team that's making a real difference in communities across Afghanistan.</p>
                </div>
                <div class="cta-button">
                    <a href="/careers" class="btn-cta">
                        View Open Positions <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.leadership-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.leadership-hero-advanced {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.leadership-hero-advanced::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    opacity: 0.1;
    pointer-events: none;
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
    font-size: 3.5rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 20px;
}

.hero-description {
    font-size: 1.2rem;
    color: #cbd5e1;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.6;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 50px;
    margin-top: 40px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 800;
    color: #ffc107;
}

.stat-label {
    font-size: 0.85rem;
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

/* Container */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Group Section */
.group-section {
    margin-bottom: 70px;
    clear: both;
    overflow: hidden;
    background: transparent;
}

.group-section:last-of-type {
    margin-bottom: 50px;
}

/* Section Header */
.section-header-advanced {
    margin-bottom: 40px;
    text-align: center;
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
}

.section-description-advanced {
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
    font-size: 0.95rem;
    line-height: 1.6;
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

/* Leaders Grid */
.leaders-grid {
    clear: both;
    overflow: hidden;
    width: 100%;
}

.leaders-grid .row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -12px;
}

.leaders-grid .row > [class*="col-"] {
    display: flex;
    padding: 0 12px;
    margin-bottom: 24px;
}

/* Leader Card Link */
.leader-card-link {
    text-decoration: none;
    display: block;
    width: 100%;
    height: 100%;
}

/* Modern Leader Card - Same as Blog Card */
.leader-card-modern {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.leader-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(13, 110, 253, 0.12);
}

.card-image-wrapper {
    position: relative;
    overflow: hidden;
    height: 350px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
}

.leader-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.leader-card-modern:hover .leader-image {
    transform: scale(1.08);
}

.leader-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
}

.leader-image-placeholder i {
    font-size: 4rem;
}

.card-hover-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(13, 110, 253, 0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.leader-card-modern:hover .card-hover-overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
    color: white;
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.leader-card-modern:hover .overlay-content {
    transform: translateY(0);
}

.overlay-content i {
    font-size: 2rem;
    margin-bottom: 8px;
    display: block;
}

.overlay-content span {
    font-size: 0.85rem;
    font-weight: 500;
}

.card-badge {
    position: absolute;
    top: 15px;
    right: 15px;
}

.badge-leader {
    background: linear-gradient(135deg, #ffc107, #ffb300);
    color: #1e2a3a;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.card-content {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.card-meta {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 0.75rem;
    color: #64748b;
}

.meta-position {
    display: flex;
    align-items: center;
    gap: 5px;
}

.card-title {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 10px;
    line-height: 1.4;
    color: #0f172a;
}

.card-excerpt {
    font-size: 0.85rem;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 15px;
    flex: 1;
}

.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px solid #eef2f6;
}

.author-info {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    color: #64748b;
}

.card-actions {
    display: flex;
    gap: 10px;
}

.action-icon {
    color: #0d6efd;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.leader-card-modern:hover .action-icon {
    transform: translateX(5px);
}

/* Join Team CTA - Same as Newsletter CTA */
.join-team-cta {
    margin-top: 40px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 28px;
    padding: 50px 40px;
    transition: transform 0.3s ease;
}

.join-team-cta:hover {
    transform: translateY(-3px);
}

.cta-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 25px;
}

.cta-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cta-icon i {
    font-size: 2rem;
    color: #ffc107;
}

.cta-text {
    flex: 1;
}

.cta-text h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: white;
    margin-bottom: 8px;
}

.cta-text p {
    color: #94a3b8;
    margin-bottom: 0;
    font-size: 0.9rem;
    line-height: 1.5;
}

.btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffc107;
    color: #1e2a3a;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-cta:hover {
    background: #ffca2c;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-description {
        font-size: 1rem;
    }
    
    .section-title-advanced {
        font-size: 1.8rem;
    }
    
    .card-image-wrapper {
        height: 240px;
    }
    
    .join-team-cta {
        padding: 35px 30px;
    }
}

@media (max-width: 768px) {
    .leadership-hero-advanced {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-description {
        font-size: 0.9rem;
        padding: 0 20px;
    }
    
    .hero-stats {
        gap: 25px;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .section-title-advanced {
        font-size: 1.5rem;
    }
    
    .section-description-advanced {
        font-size: 0.85rem;
        padding: 0 15px;
    }
    
    .card-image-wrapper {
        height: 220px;
    }
    
    .card-title {
        font-size: 1rem;
    }
    
    .join-team-cta {
        text-align: center;
    }
    
    .cta-content {
        flex-direction: column;
        text-align: center;
    }
    
    .cta-text h3 {
        font-size: 1.3rem;
    }
    
    .btn-cta {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.75rem;
        padding: 6px 16px;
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
    
    .card-image-wrapper {
        height: 200px;
    }
    
    .card-content {
        padding: 15px;
    }
    
    .card-excerpt {
        font-size: 0.75rem;
    }
    
    .action-icon {
        font-size: 1rem;
    }
    
    .btn-cta {
        padding: 10px 20px;
        font-size: 0.85rem;
    }
    
    .cta-icon {
        width: 55px;
        height: 55px;
    }
    
    .cta-icon i {
        font-size: 1.5rem;
    }
}

/* Row Gap Fix */
.row.g-4 {
    row-gap: 0;
    margin: 0 -12px;
}

.row.g-4 > [class*="col-"] {
    padding: 0 12px;
    margin-bottom: 24px;
}

/* Ensure cards are fully visible */
.leader-card-link {
    width: 100%;
    text-decoration: none;
}

.leader-card-modern {
    width: 100%;
}

.leader-card-modern .card-excerpt {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

@endsection