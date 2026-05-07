@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Reports Page Design -->
<div class="reports-page">
    <!-- Hero Section with Background -->
    <div class="reports-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-file-text-fill"></i> Knowledge Hub
                    </div>
                    <h1 class="hero-title">Reports & Publications</h1>
                    <p class="hero-description">
                        Explore our comprehensive collection of reports detailing program impacts, 
                        financial transparency, research findings, and organizational milestones.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $others->count() + 1 }}</span>
                            <span class="stat-label">Reports Published</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $reportsTotal ?? $others->sum('views') + ($featured->views ?? 0) }}</span>
                            <span class="stat-label">Total Views</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ date('Y') }}</span>
                            <span class="stat-label">Latest Updates</span>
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
        <!-- Category Filter Bar -->
        <div class="filter-bar">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">
                    <i class="bi bi-grid-3x3-gap-fill"></i> All Reports
                </button>
                <button class="filter-btn" data-filter="featured">
                    <i class="bi bi-star-fill"></i> Featured
                </button>
                <button class="filter-btn" data-filter="latest">
                    <i class="bi bi-clock-history"></i> Latest
                </button>
            </div>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="reportSearch" placeholder="Search reports...">
            </div>
        </div>

        <!-- Featured Report - Modern Carousel Style -->
        @if($featured)
        <div class="featured-section">
            <div class="featured-label">
                <i class="bi bi-trophy-fill"></i> Featured Report
            </div>
            <div class="featured-report">
                <div class="featured-image">
                    <img src="{{ asset('storage/'.$featured->image) }}" alt="{{ $featured->title }}">
                    <div class="featured-overlay">
                        <div class="featured-stats">
                            <span><i class="bi bi-calendar3"></i> {{ $featured->published_at }}</span>
                            <span><i class="bi bi-eye-fill"></i> {{ number_format($featured->views) }} views</span>
                            <span><i class="bi bi-person-circle"></i> {{ $featured->user->name }}</span>
                        </div>
                    </div>
                </div>
                <div class="featured-content">
                    <h2>{{ $featured->title }}</h2>
                    <p>{{ Str::limit($featured->description, 180) }}</p>
                    <div class="featured-actions">
                        <a href="{{ route('reports.show', $featured->id) }}" class="btn-featured-primary">
                            <i class="bi bi-eye-fill"></i> Read Full Report
                        </a>
                        <a href="{{ route('reports.download', $featured->id) }}" class="btn-featured-secondary">
                            <i class="bi bi-download"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Reports Grid -->
        <div class="reports-grid-header">
            <h3 class="section-title">
                <i class="bi bi-collection-fill"></i> All Reports
            </h3>
            <div class="view-toggle">
                <button class="toggle-btn active" data-view="grid">
                    <i class="bi bi-grid-fill"></i>
                </button>
                <button class="toggle-btn" data-view="list">
                    <i class="bi bi-list-ul"></i>
                </button>
            </div>
        </div>

        <div class="reports-container" id="reportsContainer">
            <div class="row g-4" id="reportsGrid">
                @foreach($others as $report)
                <div class="col-lg-4 col-md-6 report-item" data-title="{{ strtolower($report->title) }}" data-type="{{ $loop->first ? 'featured' : 'normal' }}">
                    <div class="report-card-modern">
                        <div class="card-image-wrapper">
                            <img src="{{ asset('storage/'.$report->image) }}" alt="{{ $report->title }}">
                            <div class="card-hover-overlay">
                                <a href="{{ route('reports.show', $report->id) }}" class="quick-view">
                                    <i class="bi bi-eye-fill"></i> Quick View
                                </a>
                            </div>
                            <div class="card-badge">
                                @if($loop->first)
                                <span class="badge-featured"><i class="bi bi-star-fill"></i> Featured</span>
                                @else
                                <span class="badge-new"><i class="bi bi-newspaper"></i> Latest</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-content">
                            <div class="card-meta">
                                <span class="meta-date">
                                    <i class="bi bi-calendar-check"></i> {{ \Carbon\Carbon::parse($report->published_at)->format('M d, Y') }}
                                </span>
                                <span class="meta-views">
                                    <i class="bi bi-eye"></i> {{ number_format($report->views) }}
                                </span>
                            </div>
                            <h4 class="card-title">{{ Str::limit($report->title, 60) }}</h4>
                            <p class="card-excerpt">{{ Str::limit($report->description, 100) }}</p>
                            <div class="card-footer">
                                <div class="author-info">
                                    <i class="bi bi-person-badge"></i>
                                    <span>{{ $report->user->name }}</span>
                                </div>
                                <div class="card-actions">
                                    <a href="{{ route('reports.show', $report->id) }}" class="action-icon" title="Read More">
                                        <i class="bi bi-arrow-right-circle-fill"></i>
                                    </a>
                                    <a href="{{ route('reports.download', $report->id) }}" class="action-icon download" title="Download">
                                        <i class="bi bi-cloud-arrow-down-fill"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- List View (Hidden by default) -->
            <div class="reports-list-view" id="reportsListView" style="display: none;">
                @foreach($others as $report)
                <div class="list-report-item">
                    <div class="list-report-image">
                        <img src="{{ asset('storage/'.$report->image) }}" alt="{{ $report->title }}">
                    </div>
                    <div class="list-report-content">
                        <div class="list-report-meta">
                            <span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($report->published_at)->format('M d, Y') }}</span>
                            <span><i class="bi bi-eye"></i> {{ number_format($report->views) }} views</span>
                            <span><i class="bi bi-person"></i> {{ $report->user->name }}</span>
                        </div>
                        <h4>{{ $report->title }}</h4>
                        <p>{{ Str::limit($report->description, 150) }}</p>
                        <div class="list-report-actions">
                            <a href="{{ route('reports.show', $report->id) }}" class="btn-list-primary">
                                <i class="bi bi-eye-fill"></i> Read Report
                            </a>
                            <a href="{{ route('reports.download', $report->id) }}" class="btn-list-secondary">
                                <i class="bi bi-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Newsletter CTA -->
        <div class="newsletter-cta">
            <div class="newsletter-content">
                <div class="newsletter-icon">
                    <i class="bi bi-envelope-paper-fill"></i>
                </div>
                <h4>Subscribe to Our Newsletter</h4>
                <p>Get the latest reports and updates delivered directly to your inbox</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email address">
                    <button type="submit">Subscribe <i class="bi bi-arrow-right-short"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Styling -->
<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.reports-page {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
}

/* Hero Section */
.reports-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.reports-hero::before {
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
    letter-spacing: 0.5px;
    margin-bottom: 25px;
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
    max-width: 600px;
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

/* Filter Bar */
.filter-bar {
    background: white;
    border-radius: 80px;
    padding: 8px 15px;
    margin-top: -30px;
    margin-bottom: 50px;
    box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    position: relative;
    z-index: 10;
}

.filter-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-btn {
    background: transparent;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    font-weight: 500;
    color: #64748b;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.filter-btn i {
    font-size: 1rem;
}

.filter-btn.active {
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
}

.search-box {
    display: flex;
    align-items: center;
    background: #f1f5f9;
    border-radius: 50px;
    padding: 8px 18px;
    gap: 10px;
}

.search-box i {
    color: #94a3b8;
}

.search-box input {
    border: none;
    background: transparent;
    outline: none;
    width: 200px;
    font-size: 0.9rem;
}

/* Featured Report Section */
.featured-section {
    margin-bottom: 60px;
}

.featured-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #ffc107, #ffb300);
    color: #1e2a3a;
    padding: 8px 24px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.85rem;
    margin-bottom: 25px;
}

.featured-report {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    display: flex;
    flex-wrap: wrap;
    transition: transform 0.4s ease;
}

.featured-report:hover {
    transform: translateY(-8px);
}

.featured-image {
    flex: 1.2;
    position: relative;
    min-width: 280px;
    overflow: hidden;
}

.featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.featured-report:hover .featured-image img {
    transform: scale(1.05);
}

.featured-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
}

.featured-stats {
    display: flex;
    gap: 25px;
    color: white;
    font-size: 0.8rem;
}

.featured-stats span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.featured-content {
    flex: 1;
    padding: 40px;
    background: white;
}

.featured-content h2 {
    font-size: 1.8rem;
    font-weight: 800;
    margin-bottom: 15px;
    line-height: 1.3;
}

.featured-content p {
    color: #475569;
    line-height: 1.7;
    margin-bottom: 25px;
}

.featured-actions {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-featured-primary,
.btn-featured-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 28px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-featured-primary {
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
}

.btn-featured-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(13, 110, 253, 0.4);
    color: white;
}

.btn-featured-secondary {
    background: #f1f5f9;
    color: #1e293b;
    border: 1px solid #e2e8f0;
}

.btn-featured-secondary:hover {
    background: #e2e8f0;
    transform: translateY(-3px);
}

/* Reports Grid Header */
.reports-grid-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.section-title {
    font-size: 1.6rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}

.view-toggle {
    display: flex;
    gap: 8px;
    background: #f1f5f9;
    padding: 5px;
    border-radius: 12px;
}

.toggle-btn {
    background: transparent;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #64748b;
}

.toggle-btn.active {
    background: white;
    color: #0d6efd;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

/* Modern Report Card */
.report-card-modern {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.report-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(0, 0, 0, 0.12);
}

.card-image-wrapper {
    position: relative;
    overflow: hidden;
    height: 220px;
}

.card-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.report-card-modern:hover .card-image-wrapper img {
    transform: scale(1.08);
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

.report-card-modern:hover .card-hover-overlay {
    opacity: 1;
}

.quick-view {
    background: white;
    color: #0d6efd;
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transform: translateY(20px);
    transition: transform 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.report-card-modern:hover .quick-view {
    transform: translateY(0);
}

.card-badge {
    position: absolute;
    top: 15px;
    right: 15px;
}

.badge-featured,
.badge-new {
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

.badge-new {
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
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

.card-meta span {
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
    color: #64748b;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    text-decoration: none;
}

.action-icon:hover {
    color: #0d6efd;
    transform: translateY(-2px);
}

.action-icon.download:hover {
    color: #20c997;
}

/* List View */
.reports-list-view {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.list-report-item {
    display: flex;
    gap: 25px;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    flex-wrap: wrap;
}

.list-report-item:hover {
    transform: translateX(5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.list-report-image {
    width: 200px;
    flex-shrink: 0;
}

.list-report-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.list-report-content {
    flex: 1;
    padding: 20px 20px 20px 0;
}

.list-report-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 12px;
    font-size: 0.75rem;
    color: #64748b;
}

.list-report-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.list-report-content h4 {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.list-report-content p {
    color: #64748b;
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 15px;
}

.list-report-actions {
    display: flex;
    gap: 12px;
}

.btn-list-primary,
.btn-list-secondary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-list-primary {
    background: #0d6efd;
    color: white;
}

.btn-list-primary:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
}

.btn-list-secondary {
    background: #f1f5f9;
    color: #1e293b;
}

.btn-list-secondary:hover {
    background: #e2e8f0;
    transform: translateY(-2px);
}

/* Newsletter CTA */
.newsletter-cta {
    margin-top: 60px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 28px;
    padding: 50px 40px;
    text-align: center;
}

.newsletter-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #ffc107, #ffb300);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.newsletter-icon i {
    font-size: 2rem;
    color: #1e2a3a;
}

.newsletter-cta h4 {
    color: white;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.newsletter-cta p {
    color: #94a3b8;
    margin-bottom: 25px;
}

.newsletter-form {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

.newsletter-form input {
    padding: 14px 24px;
    border-radius: 50px;
    border: none;
    width: 300px;
    font-size: 0.9rem;
    outline: none;
}

.newsletter-form button {
    background: linear-gradient(135deg, #ffc107, #ffb300);
    border: none;
    padding: 14px 32px;
    border-radius: 50px;
    font-weight: 700;
    color: #1e2a3a;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.newsletter-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(255, 193, 7, 0.3);
}

/* Responsive Design */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .featured-report {
        flex-direction: column;
    }
    
    .featured-image {
        height: 280px;
    }
    
    .featured-content {
        padding: 30px;
    }
    
    .filter-bar {
        flex-direction: column;
        border-radius: 30px;
        padding: 20px;
    }
    
    .search-box input {
        width: 100%;
    }
    
    .list-report-image {
        width: 100%;
        height: 200px;
    }
    
    .list-report-content {
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .reports-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-description {
        font-size: 1rem;
        padding: 0 20px;
    }
    
    .hero-stats {
        gap: 25px;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .section-title {
        font-size: 1.3rem;
    }
    
    .featured-content h2 {
        font-size: 1.4rem;
    }
    
    .featured-actions {
        flex-direction: column;
    }
    
    .featured-actions a {
        text-align: center;
        justify-content: center;
    }
    
    .newsletter-cta {
        padding: 40px 25px;
    }
    
    .newsletter-form input {
        width: 100%;
    }
    
    .newsletter-form button {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .filter-btn {
        padding: 6px 16px;
        font-size: 0.8rem;
    }
    
    .card-image-wrapper {
        height: 180px;
    }
    
    .list-report-meta {
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .list-report-actions {
        flex-direction: column;
    }
    
    .list-report-actions a {
        text-align: center;
        justify-content: center;
    }
}
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- jQuery for Search and Filter -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Filter functionality
    $('.filter-btn').click(function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        var filter = $(this).data('filter');
        
        if (filter === 'all') {
            $('.report-item').show();
        } else if (filter === 'featured') {
            $('.report-item').hide();
            $('.report-item').each(function() {
                if ($(this).data('type') === 'featured') {
                    $(this).show();
                }
            });
        } else if (filter === 'latest') {
            $('.report-item').show();
            // Just show all for latest
        }
    });
    
    // Search functionality
    $('#reportSearch').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('.report-item').filter(function() {
            $(this).toggle($(this).data('title').indexOf(value) > -1);
        });
    });
    
    // Grid/List view toggle
    $('.toggle-btn[data-view="grid"]').click(function() {
        $('.toggle-btn').removeClass('active');
        $(this).addClass('active');
        $('#reportsGrid').show();
        $('#reportsListView').hide();
    });
    
    $('.toggle-btn[data-view="list"]').click(function() {
        $('.toggle-btn').removeClass('active');
        $(this).addClass('active');
        $('#reportsGrid').hide();
        $('#reportsListView').show();
    });
    
    // Newsletter form submit
    $('.newsletter-form').submit(function(e) {
        e.preventDefault();
        var email = $(this).find('input').val();
        if(email) {
            alert('Thank you for subscribing! You will receive updates from us.');
            $(this).find('input').val('');
        }
    });
});
</script>

@endsection