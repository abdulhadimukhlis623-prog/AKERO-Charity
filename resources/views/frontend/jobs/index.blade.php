@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Jobs Page -->
<div class="jobs-page-advanced">
    <!-- Hero Section -->
    <div class="jobs-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-briefcase-fill"></i> Careers
                    </div>
                    <h1 class="hero-title">Career Opportunities</h1>
                    <p class="hero-description">
                        Join our mission to create positive change across Afghanistan. 
                        Find your next role and grow with us in a dynamic and impactful environment.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $jobs->where('application_deadline', '>', now())->where('status', 'active')->count() }}</span>
                            <span class="stat-label">Open Positions</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $jobs->count() }}</span>
                            <span class="stat-label">Total Jobs</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $featuredJobs->count() }}</span>
                            <span class="stat-label">Featured Roles</span>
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
        <!-- Search & Filter Bar -->
        <div class="jobs-filter-bar">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">
                    <i class="bi bi-grid-3x3-gap-fill"></i> All Jobs
                </button>
                <button class="filter-btn" data-filter="open">
                    <i class="bi bi-check-circle-fill"></i> Open
                </button>
                <button class="filter-btn" data-filter="closed">
                    <i class="bi bi-lock-fill"></i> Closed
                </button>
            </div>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="jobSearch" placeholder="Search by title or location...">
            </div>
        </div>

        <!-- Featured Jobs Section -->
        @if($featuredJobs->count() > 0)
        <div class="featured-jobs-section">
            <div class="featured-label">
                <i class="bi bi-star-fill"></i> Featured Opportunities
            </div>
            <div class="featured-jobs-grid">
                <div class="row g-4">
                    @foreach($featuredJobs as $featured)
                    <div class="col-lg-4 col-md-6">
                        <div class="featured-job-card">
                            <div class="featured-job-badge">
                                <span class="featured-badge-icon">
                                    <i class="bi bi-star-fill"></i> Featured
                                </span>
                                <span class="job-type-badge">{{ $featured->employment_type_badge }}</span>
                            </div>
                            <h3>{{ $featured->title }}</h3>
                            <p>{{ Str::limit($featured->description, 120) }}</p>
                            <div class="featured-job-details">
                                <div class="detail">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <span>{{ $featured->province->name ?? 'Remote / Flexible' }}</span>
                                </div>
                                <div class="detail">
                                    <i class="bi bi-cash-stack"></i>
                                    <span>{{ $featured->salary_range }}</span>
                                </div>
                                <div class="detail">
                                    <i class="bi bi-calendar-event"></i>
                                    <span>Deadline: {{ $featured->application_deadline->format('M d, Y') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('jobs.show', $featured->slug) }}" class="btn-featured-job">
                                View Details <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Jobs Grid Header -->
        <div class="jobs-grid-header">
            <h3 class="section-title">
                <i class="bi bi-collection-fill"></i> All Job Openings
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

        <!-- Jobs Grid View -->
        <div class="jobs-container" id="jobsContainer">
            <div class="row g-4 jobs-grid-row" id="jobsGrid">
                @foreach($jobs as $job)
                <div class="col-lg-4 col-md-6 job-item" data-title="{{ strtolower($job->title) }}" data-status="{{ $job->application_deadline->isPast() ? 'closed' : 'open' }}" data-location="{{ strtolower($job->province->name ?? 'anywhere') }}" data-type="{{ strtolower($job->employment_type_badge) }}">
                    <div class="job-card-modern">
                        <div class="card-header-job">
                            <div class="card-badges">
                                <span class="job-type-badge-card">
                                    <i class="bi bi-briefcase-fill"></i> {{ $job->employment_type_badge }}
                                </span>
                                <span class="status-badge-job {{ $job->application_deadline->isPast() ? 'status-closed-job' : 'status-open-job' }}">
                                    @if(!$job->application_deadline->isPast())
                                        <i class="bi bi-circle-fill"></i> Open
                                    @else
                                        <i class="bi bi-lock-fill"></i> Closed
                                    @endif
                                </span>
                            </div>
                            <h4 class="job-title">{{ Str::limit($job->title, 60) }}</h4>
                            <p class="job-excerpt">{{ Str::limit($job->description, 90) }}</p>
                        </div>
                        <div class="card-details-job">
                            <div class="detail-row">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>{{ $job->province ? $job->province->name : 'Anywhere' }}</span>
                            </div>
                            @if($job->gender_preference != 'both')
                            <div class="detail-row">
                                <i class="bi bi-gender-ambiguous"></i>
                                <span>{{ ucfirst($job->gender_preference) }} only</span>
                            </div>
                            @endif
                            <div class="detail-row">
                                <i class="bi bi-cash-stack"></i>
                                <span>{{ $job->salary_range }}</span>
                            </div>
                            <div class="detail-row">
                                <i class="bi bi-calendar-event"></i>
                                <span class="{{ $job->application_deadline->isPast() ? 'text-danger' : '' }}">
                                    Deadline: {{ $job->application_deadline->format('M d, Y') }}
                                </span>
                            </div>
                            <div class="detail-row">
                                <i class="bi bi-bar-chart-steps"></i>
                                <span>{{ $job->experience_level_badge }}</span>
                            </div>
                        </div>
                        <div class="card-footer-job">
                            @if(!$job->application_deadline->isPast())
                                <a href="{{ route('jobs.show', $job->slug) }}" class="btn-job-primary">
                                    Apply Now <i class="bi bi-arrow-right-short"></i>
                                </a>
                            @else
                                <button class="btn-job-disabled" disabled>
                                    <i class="bi bi-x-circle"></i> Deadline Passed
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- List View -->
            <div class="jobs-list-view" id="jobsListView" style="display: none;">
                @foreach($jobs as $job)
                <div class="list-job-item" data-title="{{ strtolower($job->title) }}" data-status="{{ $job->application_deadline->isPast() ? 'closed' : 'open' }}">
                    <div class="list-job-content">
                        <div class="list-job-header">
                            <h4>{{ $job->title }}</h4>
                            <span class="status-badge-job-list {{ $job->application_deadline->isPast() ? 'status-closed-job' : 'status-open-job' }}">
                                @if(!$job->application_deadline->isPast())
                                    <i class="bi bi-circle-fill"></i> Open
                                @else
                                    <i class="bi bi-lock-fill"></i> Closed
                                @endif
                            </span>
                        </div>
                        <p>{{ Str::limit($job->description, 120) }}</p>
                        <div class="list-job-meta">
                            <span><i class="bi bi-briefcase-fill"></i> {{ $job->employment_type_badge }}</span>
                            <span><i class="bi bi-geo-alt-fill"></i> {{ $job->province ? $job->province->name : 'Anywhere' }}</span>
                            <span><i class="bi bi-cash-stack"></i> {{ $job->salary_range }}</span>
                            <span><i class="bi bi-calendar-event"></i> Deadline: {{ $job->application_deadline->format('M d, Y') }}</span>
                        </div>
                        <div class="list-job-actions">
                            @if(!$job->application_deadline->isPast())
                                <a href="{{ route('jobs.show', $job->slug) }}" class="btn-list-job">
                                    View Details <i class="bi bi-arrow-right-short"></i>
                                </a>
                            @else
                                <button class="btn-list-job-disabled" disabled>Closed</button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($jobs->count() == 0)
            <div class="empty-state-advanced">
                <i class="bi bi-inbox-fill"></i>
                <h5>No job openings found</h5>
                <p>Try adjusting your search or filter criteria</p>
                <button class="btn btn-outline-primary mt-3" onclick="window.location.reload();">Refresh</button>
            </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($jobs->hasPages())
        <div class="pagination-wrapper">
            {{ $jobs->appends(request()->query())->onEachSide(1)->links() }}
        </div>
        @endif

        <!-- Career Tips Section -->
        <div class="career-tips-section">
            <div class="tips-header">
                <i class="bi bi-lightbulb-fill"></i>
                <h4>Career Tips for Applicants</h4>
            </div>
            <div class="tips-grid">
                <div class="tip-item">
                    <i class="bi bi-file-text-fill"></i>
                    <span>Tailor your CV to the job description</span>
                </div>
                <div class="tip-item">
                    <i class="bi bi-envelope-fill"></i>
                    <span>Write a compelling cover letter</span>
                </div>
                <div class="tip-item">
                    <i class="bi bi-clock-fill"></i>
                    <span>Submit before the deadline</span>
                </div>
                <div class="tip-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Highlight relevant experience</span>
                </div>
            </div>
        </div>

        <!-- Newsletter CTA -->
        <div class="jobs-newsletter-cta">
            <div class="newsletter-content">
                <div class="newsletter-icon">
                    <i class="bi bi-envelope-paper-fill"></i>
                </div>
                <div class="newsletter-text">
                    <h4>Job Alerts</h4>
                    <p>Get notified when new positions open up</p>
                </div>
                <form class="newsletter-form" id="jobNewsletterForm">
                    <input type="email" placeholder="Enter your email address" required>
                    <button type="submit">Subscribe <i class="bi bi-arrow-right-short"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.jobs-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.jobs-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.jobs-hero::before {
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
.jobs-filter-bar {
    background: white;
    border-radius: 80px;
    padding: 8px 20px;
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

/* Featured Jobs Section */
.featured-jobs-section {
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

.featured-job-card {
    background: white;
    border-radius: 24px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    height: 100%;
    overflow: hidden;
}

.featured-job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
}

.featured-job-badge {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    flex-wrap: wrap;
    gap: 10px;
}

.featured-badge-icon {
    background: linear-gradient(135deg, #ffc107, #ffb300);
    color: #1e2a3a;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.job-type-badge {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.featured-job-card h3 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
    line-height: 1.4;
    word-wrap: break-word;
}

.featured-job-card p {
    font-size: 0.85rem;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 15px;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.featured-job-details {
    margin-bottom: 20px;
}

.featured-job-details .detail {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 0;
    font-size: 0.75rem;
    color: #475569;
    word-wrap: break-word;
}

.featured-job-details .detail i {
    width: 20px;
    color: #0d6efd;
    flex-shrink: 0;
}

.btn-featured-job {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #0d6efd;
    color: white;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-featured-job:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
    color: white;
}

/* Jobs Grid Header */
.jobs-grid-header {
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

/* FIX: Grid row spacing - CRITICAL */
.jobs-grid-row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -12px;
}

.jobs-grid-row > [class*="col-"] {
    padding: 0 12px;
    margin-bottom: 24px;
}

/* Job Card */
.job-card-modern {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.job-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(0, 0, 0, 0.12);
}

.card-header-job {
    padding: 20px 20px 0;
}

.card-badges {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    flex-wrap: wrap;
    gap: 8px;
}

.job-type-badge-card {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.status-badge-job {
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.status-open-job {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-closed-job {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.job-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
    line-height: 1.4;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.job-excerpt {
    font-size: 0.8rem;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 15px;
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: normal;
}

.card-details-job {
    padding: 0 20px;
    margin-bottom: 20px;
}

.detail-row {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 0;
    font-size: 0.75rem;
    color: #475569;
    border-bottom: 1px dashed #eef2f6;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-row i {
    width: 20px;
    color: #0d6efd;
    flex-shrink: 0;
}

.detail-row span {
    word-break: break-word;
}

.text-danger {
    color: #dc3545 !important;
}

.card-footer-job {
    padding: 15px 20px 20px;
    margin-top: auto;
}

.btn-job-primary {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    padding: 10px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-job-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    color: white;
}

.btn-job-disabled {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: #eef2f6;
    color: #94a3b8;
    padding: 10px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.85rem;
    border: none;
    cursor: not-allowed;
    width: 100%;
}

/* List View */
.jobs-list-view {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.list-job-item {
    background: white;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    margin-bottom: 20px;
}

.list-job-item:last-child {
    margin-bottom: 0;
}

.list-job-item:hover {
    transform: translateX(5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.list-job-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
}

.list-job-header h4 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    word-wrap: break-word;
}

.status-badge-job-list {
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.list-job-item p {
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 12px;
    line-height: 1.5;
    word-wrap: break-word;
}

.list-job-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
    font-size: 0.7rem;
    color: #64748b;
}

.list-job-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
    word-wrap: break-word;
}

.list-job-meta i {
    color: #0d6efd;
    flex-shrink: 0;
}

.btn-list-job {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #0d6efd;
    color: white;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-list-job:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
    color: white;
}

.btn-list-job-disabled {
    background: #eef2f6;
    color: #94a3b8;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    border: none;
    cursor: not-allowed;
}

/* Empty State */
.empty-state-advanced {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 24px;
}

.empty-state-advanced i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-state-advanced h5 {
    color: #475569;
    margin-bottom: 8px;
}

.empty-state-advanced p {
    color: #94a3b8;
}

/* Pagination */
.pagination-wrapper {
    margin-top: 40px;
    display: flex;
    justify-content: center;
}

.pagination-wrapper .pagination {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.pagination-wrapper .page-link {
    color: #0d6efd;
    border-radius: 50px;
    padding: 8px 16px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.pagination-wrapper .page-item.active .page-link {
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    border-color: #0d6efd;
    color: white;
}

.pagination-wrapper .page-link:hover {
    background: #eef2ff;
    transform: translateY(-1px);
}

/* Career Tips Section */
.career-tips-section {
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    border-radius: 24px;
    padding: 30px;
    margin: 50px 0 40px;
    border: 1px solid #eef2f6;
}

.tips-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.tips-header i {
    font-size: 1.5rem;
    color: #ffc107;
}

.tips-header h4 {
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.tips-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.tip-item {
    display: flex;
    align-items: center;
    gap: 8px;
    background: white;
    padding: 10px 20px;
    border-radius: 50px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    border: 1px solid #eef2f6;
}

.tip-item i {
    color: #0d6efd;
    font-size: 1rem;
    flex-shrink: 0;
}

.tip-item span {
    font-size: 0.85rem;
    color: #475569;
    word-wrap: break-word;
}

/* Newsletter CTA */
.jobs-newsletter-cta {
    margin-top: 40px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 28px;
    padding: 40px;
}

.newsletter-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}

.newsletter-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.newsletter-icon i {
    font-size: 2rem;
    color: #ffc107;
}

.newsletter-text {
    flex: 1;
}

.newsletter-text h4 {
    color: white;
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.newsletter-text p {
    color: #94a3b8;
    margin: 0;
}

.newsletter-form {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.newsletter-form input {
    padding: 12px 20px;
    border-radius: 50px;
    border: none;
    width: 250px;
    font-size: 0.9rem;
    outline: none;
}

.newsletter-form button {
    background: #ffc107;
    color: #1e2a3a;
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 5px;
}

.newsletter-form button:hover {
    background: #ffca2c;
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(255, 193, 7, 0.3);
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .featured-job-card h3 {
        font-size: 1.1rem;
    }
    
    .jobs-filter-bar {
        flex-direction: column;
        border-radius: 30px;
        padding: 20px;
    }
    
    .search-box input {
        width: 100%;
    }
    
    .newsletter-content {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 768px) {
    .jobs-hero {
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
    
    .featured-jobs-grid .row {
        row-gap: 20px;
    }
    
    .list-job-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .list-job-meta {
        gap: 10px;
    }
    
    .tips-grid {
        justify-content: center;
    }
    
    .newsletter-form {
        width: 100%;
        flex-direction: column;
    }
    
    .newsletter-form input,
    .newsletter-form button {
        width: 100%;
        justify-content: center;
    }
    
    .jobs-grid-row > [class*="col-"] {
        margin-bottom: 20px;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
    }
    
    .filter-btn {
        padding: 6px 16px;
        font-size: 0.8rem;
    }
    
    .job-title {
        font-size: 1rem;
    }
    
    .tip-item {
        width: 100%;
        justify-content: center;
    }
    
    .featured-job-details .detail {
        font-size: 0.7rem;
    }
    
    .jobs-grid-row > [class*="col-"] {
        margin-bottom: 16px;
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
            $('.job-item').show();
            $('.list-job-item').show();
        } else if (filter === 'open') {
            $('.job-item').hide();
            $('.job-item').each(function() {
                if ($(this).data('status') === 'open') {
                    $(this).show();
                }
            });
            $('.list-job-item').hide();
            $('.list-job-item').each(function() {
                if ($(this).data('status') === 'open') {
                    $(this).show();
                }
            });
        } else if (filter === 'closed') {
            $('.job-item').hide();
            $('.job-item').each(function() {
                if ($(this).data('status') === 'closed') {
                    $(this).show();
                }
            });
            $('.list-job-item').hide();
            $('.list-job-item').each(function() {
                if ($(this).data('status') === 'closed') {
                    $(this).show();
                }
            });
        }
        
        updateEmptyState();
    });
    
    // Search functionality - FIXED
    $('#jobSearch').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        
        $('.job-item').each(function() {
            var title = $(this).data('title') || '';
            var location = $(this).data('location') || '';
            if (title.indexOf(value) > -1 || location.indexOf(value) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        
        $('.list-job-item').each(function() {
            var title = $(this).data('title') || '';
            if (title.indexOf(value) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        
        updateEmptyState();
    });
    
    // Function to show/hide empty state
    function updateEmptyState() {
        var visibleGridItems = $('.job-item:visible').length;
        var visibleListItems = $('.list-job-item:visible').length;
        var currentView = $('.toggle-btn.active').data('view');
        
        if (currentView === 'grid') {
            if (visibleGridItems === 0) {
                $('.empty-state-advanced').show();
                $('#jobsGrid').hide();
            } else {
                $('.empty-state-advanced').hide();
                $('#jobsGrid').show();
            }
        } else {
            if (visibleListItems === 0) {
                $('.empty-state-advanced').show();
                $('#jobsListView').hide();
            } else {
                $('.empty-state-advanced').hide();
                $('#jobsListView').show();
            }
        }
    }
    
    // Grid/List view toggle
    $('.toggle-btn[data-view="grid"]').click(function() {
        $('.toggle-btn').removeClass('active');
        $(this).addClass('active');
        $('#jobsGrid').show();
        $('#jobsListView').hide();
        $('.empty-state-advanced').hide();
        updateEmptyState();
    });
    
    $('.toggle-btn[data-view="list"]').click(function() {
        $('.toggle-btn').removeClass('active');
        $(this).addClass('active');
        $('#jobsGrid').hide();
        $('#jobsListView').show();
        $('.empty-state-advanced').hide();
        updateEmptyState();
    });
    
    // Newsletter form submit
    $('#jobNewsletterForm').submit(function(e) {
        e.preventDefault();
        var email = $(this).find('input').val();
        if(email) {
            alert('Thank you for subscribing! You will receive job alerts from us.');
            $(this).find('input').val('');
        }
    });
    
    // Initial empty state check
    updateEmptyState();
});
</script>

@endsection