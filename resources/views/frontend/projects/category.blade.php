@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Category Projects Page -->
<div class="category-projects-page">
    <!-- Hero Section -->
    <section class="category-hero-advanced">
        <div class="container">
            <div class="hero-content text-center">
                <div class="hero-badge">
                    <i class="bi bi-grid-fill"></i> Our Programs
                </div>
                <h1 class="hero-title-advanced">{{ $category->name }}</h1>
                <p class="hero-description-advanced">
                    {{ $category->description }}
                </p>
                <div class="hero-stats-mini">
                    <div class="mini-stat">
                        <i class="bi bi-folder2-open"></i>
                        <span>{{ $categoryProjectsCount }} Projects</span>
                    </div>
                    <div class="mini-stat">
                        <i class="bi bi-people-fill"></i>
                        <span>{{ number_format($totalBeneficiaries) }} Beneficiaries</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-wave-bottom">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path fill="#f8f9fa" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
            </svg>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics-section-advanced">
        <div class="container">
            <div class="stats-wrapper">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="stat-card-advanced stat-card-primary">
                            <div class="stat-card-inner">
                                <div class="stat-icon-circle">
                                    <i class="bi bi-briefcase-fill"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="stat-number-advanced">{{ $totalProjects }}+</h3>
                                    <p class="stat-label-advanced">Total Projects Implemented</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="stat-card-advanced stat-card-success">
                            <div class="stat-card-inner">
                                <div class="stat-icon-circle">
                                    <i class="bi bi-folder2-open"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="stat-number-advanced">{{ $categoryProjectsCount }}</h3>
                                    <p class="stat-label-advanced">Projects in {{ $category->name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="stat-card-advanced stat-card-warning">
                            <div class="stat-card-inner">
                                <div class="stat-icon-circle">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="stat-number-advanced">{{ number_format($totalBeneficiaries) }}</h3>
                                    <p class="stat-label-advanced">Beneficiaries Reached</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section with Sticky Filter -->
    <section class="projects-section-advanced">
        <div class="container">
            <div class="section-header-advanced">
                <span class="section-badge-advanced">
                    <i class="bi bi-grid-3x3-gap-fill"></i> Project Gallery
                </span>
                <h2 class="section-title-advanced">Explore Our Initiatives</h2>
                <p class="section-description-advanced">
                    Discover the impactful projects we've implemented under the {{ $category->name }} program
                </p>
            </div>

            <!-- Sticky Filter Bar - This will stick to top when scrolling -->
            <div class="sticky-filter-bar" id="stickyFilterBar">
                <div class="container">
                    <div class="filter-bar-content">
                        <div class="filter-bar-left">
                            <div class="filter-icon">
                                <i class="bi bi-funnel-fill"></i>
                                <span>Filter Projects</span>
                            </div>
                            <div class="search-box-sticky">
                                <i class="bi bi-search"></i>
                                <input type="text" id="searchInputSticky" class="search-input-sticky" placeholder="Search by title...">
                            </div>
                        </div>
                        <div class="filter-bar-right">
                            <div class="status-filters-sticky">
                                <button class="status-filter-sticky active" data-status="all">
                                    <i class="bi bi-grid-fill"></i> All
                                </button>
                                <button class="status-filter-sticky" data-status="completed">
                                    <i class="bi bi-check-circle-fill"></i> Completed
                                </button>
                                <button class="status-filter-sticky" data-status="ongoing">
                                    <i class="bi bi-play-circle-fill"></i> Ongoing
                                </button>
                                <button class="status-filter-sticky" data-status="planned">
                                    <i class="bi bi-clock-fill"></i> Planned
                                </button>
                            </div>
                            <div class="view-toggle-sticky">
                                <button class="view-btn-sticky active" data-view="grid">
                                    <i class="bi bi-grid-fill"></i>
                                </button>
                                <button class="view-btn-sticky" data-view="list">
                                    <i class="bi bi-list-ul"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Projects Content - Full Width 12 Columns -->
            <div class="projects-content-wrapper">
                <div class="projects-header-info">
                    <div class="header-title">
                        <i class="bi bi-table"></i>
                        <span>Projects List</span>
                    </div>
                    <div class="project-count-info">
                        <i class="bi bi-info-circle"></i>
                        <span id="projectCountSticky">{{ $projects->count() }} projects found</span>
                    </div>
                </div>

                <!-- Grid View - 12 Columns (4 cards per row on desktop) -->
                <div class="projects-grid-view" id="projectsGridView">
                    <div class="row g-4" id="projectsGrid">
                        @foreach($projects as $project)
                        <div class="col-lg-3 col-md-6 col-sm-12 project-card-item" data-title="{{ strtolower($project->title) }}" data-status="{{ $project->status }}">
                            <div class="project-card-advanced">
                                <div class="project-card-image">
                                    @if($project->image)
                                    <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}">
                                    @else
                                    <div class="image-placeholder">
                                        <i class="bi bi-image-fill"></i>
                                    </div>
                                    @endif
                                    <div class="project-status-badge {{ $project->status }}">
                                        @if($project->status == 'completed')
                                            <i class="bi bi-check-circle-fill"></i>
                                        @elseif($project->status == 'ongoing')
                                            <i class="bi bi-play-circle-fill"></i>
                                        @else
                                            <i class="bi bi-clock-fill"></i>
                                        @endif
                                        {{ ucfirst($project->status) }}
                                    </div>
                                </div>
                                <div class="project-card-content">
                                    <h4 class="project-card-title">{{ Str::limit($project->title, 50) }}</h4>
                                    <div class="project-meta">
                                        <div class="meta-item">
                                            <i class="bi bi-building"></i>
                                            <span>{{ $project->donor->name }}</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="bi bi-calendar3"></i>
                                            <span>{{ \Carbon\Carbon::parse($project->start_date)->format('M Y') }}</span>
                                        </div>
                                    </div>
                                    <div class="project-stats">
                                        <div class="stat">
                                            <i class="bi bi-people-fill"></i>
                                            <span>
                                                @php
                                                    if($project->beneficiary_selection_type == 'number') {
                                                        $beneficiaryCount = $project->expected_beneficiary_count ?? 0;
                                                    } else {
                                                        $beneficiaryCount = $project->beneficiaries->count();
                                                    }
                                                @endphp
                                                {{ number_format($beneficiaryCount) }}
                                            </span>
                                        </div>
                                    </div>
                                    <a href="{{ route('project.details', $project->slug) }}" class="project-link">
                                        View Details <i class="bi bi-arrow-right-short"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- List View -->
                <div class="projects-list-view" id="projectsListView" style="display: none;">
                    @foreach($projects as $project)
                    <div class="project-list-item" data-title="{{ strtolower($project->title) }}" data-status="{{ $project->status }}">
                        <div class="list-item-image">
                            @if($project->image)
                            <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}">
                            @else
                            <div class="image-placeholder-small">
                                <i class="bi bi-image-fill"></i>
                            </div>
                            @endif
                        </div>
                        <div class="list-item-content">
                            <h4>{{ $project->title }}</h4>
                            <div class="list-item-meta">
                                <span><i class="bi bi-building"></i> {{ $project->donor->name }}</span>
                                <span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($project->start_date)->format('M Y') }} - {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M Y') : 'Ongoing' }}</span>
                                <span class="status-badge-list {{ $project->status }}">{{ ucfirst($project->status) }}</span>
                            </div>
                            <p>{{ Str::limit(strip_tags($project->description), 120) }}</p>
                            <div class="list-item-footer">
                                <div class="beneficiary-stat">
                                    <i class="bi bi-people-fill"></i>
                                    <span>{{ number_format($beneficiaryCount) }} Beneficiaries</span>
                                </div>
                                <a href="{{ route('project.details', $project->slug) }}" class="btn-view-list">
                                    View Details <i class="bi bi-arrow-right-short"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($projects->count() == 0)
                <div class="empty-state-advanced">
                    <i class="bi bi-inbox-fill"></i>
                    <h5>No projects found</h5>
                    <p>Try adjusting your search or filter criteria</p>
                </div>
                @endif
            </div>
        </div>
    </section>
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

.category-projects-page {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.category-hero-advanced {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.category-hero-advanced::before {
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

.hero-stats-mini {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.mini-stat {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.1);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.9rem;
}

.mini-stat i {
    color: #ffc107;
}

.hero-wave-bottom {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    line-height: 0;
}

/* Statistics Section */
.statistics-section-advanced {
    padding: 60px 0 40px;
}

.stats-wrapper {
    margin-top: -40px;
    position: relative;
    z-index: 10;
}

.stat-card-advanced {
    background: white;
    border-radius: 24px;
    padding: 25px;
    box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.stat-card-advanced:hover {
    transform: translateY(-5px);
}

.stat-card-inner {
    display: flex;
    align-items: center;
    gap: 20px;
}

.stat-icon-circle {
    width: 70px;
    height: 70px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.stat-card-primary .stat-icon-circle {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
}

.stat-card-success .stat-icon-circle {
    background: linear-gradient(135deg, #198754, #157347);
}

.stat-card-warning .stat-icon-circle {
    background: linear-gradient(135deg, #ffc107, #ff9f00);
}

.stat-info {
    flex: 1;
}

.stat-number-advanced {
    font-size: 2rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 5px;
}

.stat-label-advanced {
    color: #64748b;
    margin-bottom: 0;
    font-size: 0.85rem;
}

/* Section Header */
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

/* Sticky Filter Bar - This is the key component */
.sticky-filter-bar {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    padding: 15px 0;
    margin-bottom: 30px;
    position: sticky;
    top: 20px;
    z-index: 1000;
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95);
    transition: all 0.3s ease;
}

.sticky-filter-bar.sticky-shadow {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.filter-bar-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.filter-bar-left {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.filter-icon {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #0f172a;
    padding: 8px 16px;
    background: #f1f5f9;
    border-radius: 12px;
}

.filter-icon i {
    color: #0d6efd;
    font-size: 1.2rem;
}

.search-box-sticky {
    position: relative;
    min-width: 250px;
}

.search-box-sticky i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
}

.search-input-sticky {
    width: 100%;
    padding: 10px 15px 10px 45px;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    background: #f8fafc;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.search-input-sticky:focus {
    outline: none;
    border-color: #0d6efd;
    background: white;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.filter-bar-right {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.status-filters-sticky {
    display: flex;
    gap: 8px;
    background: #f1f5f9;
    padding: 5px;
    border-radius: 12px;
}

.status-filter-sticky {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: transparent;
    border: none;
    border-radius: 8px;
    font-weight: 500;
    color: #475569;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.85rem;
}

.status-filter-sticky i {
    font-size: 0.9rem;
}

.status-filter-sticky:hover {
    background: white;
    color: #0d6efd;
}

.status-filter-sticky.active {
    background: white;
    color: #0d6efd;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.view-toggle-sticky {
    display: flex;
    gap: 8px;
    background: #f1f5f9;
    padding: 5px;
    border-radius: 12px;
}

.view-btn-sticky {
    background: transparent;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #64748b;
}

.view-btn-sticky.active {
    background: white;
    color: #0d6efd;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

/* Projects Content */
.projects-content-wrapper {
    background: white;
    border-radius: 24px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.projects-header-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.header-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    color: #0f172a;
}

.header-title i {
    color: #0d6efd;
    font-size: 1.2rem;
}

.project-count-info {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: #64748b;
    background: #f8fafc;
    padding: 5px 12px;
    border-radius: 50px;
}

/* Project Card Grid - 12 columns (4 cards per row) */
.project-card-advanced {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    height: 100%;
    border: 1px solid #eef2f6;
}

.project-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 30px rgba(0, 0, 0, 0.1);
}

.project-card-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.project-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.project-card-advanced:hover .project-card-image img {
    transform: scale(1.05);
}

.image-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-placeholder i {
    font-size: 3rem;
    color: #94a3b8;
}

.project-status-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

.project-status-badge.completed {
    background: rgba(25, 135, 84, 0.9);
    color: white;
}

.project-status-badge.ongoing {
    background: rgba(13, 110, 253, 0.9);
    color: white;
}

.project-status-badge.planned {
    background: rgba(255, 193, 7, 0.9);
    color: #1e2a3a;
}

.project-card-content {
    padding: 18px;
}

.project-card-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 12px;
    line-height: 1.4;
    min-height: 45px;
}

.project-meta {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 12px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    color: #64748b;
}

.meta-item i {
    width: 16px;
}

.project-stats {
    margin-bottom: 15px;
}

.project-stats .stat {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    color: #ffc107;
    font-weight: 500;
}

.project-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 8px 16px;
    background: #f8fafc;
    border-radius: 50px;
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.project-link:hover {
    background: #0d6efd;
    color: white;
}

.project-link:hover i {
    transform: translateX(3px);
}

.project-link i {
    transition: transform 0.3s ease;
}

/* List View */
.project-list-item {
    display: flex;
    gap: 20px;
    background: white;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 15px;
    border: 1px solid #eef2f6;
    transition: all 0.3s ease;
}

.project-list-item:hover {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    transform: translateX(5px);
}

.list-item-image {
    width: 120px;
    flex-shrink: 0;
}

.list-item-image img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 12px;
}

.image-placeholder-small {
    width: 100%;
    height: 100px;
    background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-placeholder-small i {
    font-size: 2rem;
    color: #94a3b8;
}

.list-item-content {
    flex: 1;
}

.list-item-content h4 {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 10px;
    color: #0f172a;
}

.list-item-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 10px;
    font-size: 0.75rem;
    color: #64748b;
}

.list-item-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.status-badge-list {
    padding: 3px 10px;
    border-radius: 50px;
    font-weight: 600;
}

.status-badge-list.completed {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-badge-list.ongoing {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.status-badge-list.planned {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.list-item-content p {
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 12px;
    line-height: 1.5;
}

.list-item-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.beneficiary-stat {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    color: #ffc107;
    font-weight: 500;
}

.btn-view-list {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 16px;
    background: #f8fafc;
    border-radius: 50px;
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-view-list:hover {
    background: #0d6efd;
    color: white;
}

/* Empty State */
.empty-state-advanced {
    text-align: center;
    padding: 60px 20px;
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

/* Responsive Design */
@media (max-width: 1200px) {
    .project-card-image {
        height: 180px;
    }
}

@media (max-width: 992px) {
    .hero-title-advanced {
        font-size: 2.5rem;
    }
    
    .section-title-advanced {
        font-size: 1.8rem;
    }
    
    .stat-card-inner {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-number-advanced {
        font-size: 1.8rem;
    }
    
    .filter-bar-content {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-bar-left {
        justify-content: space-between;
    }
    
    .filter-bar-right {
        justify-content: space-between;
    }
}

@media (max-width: 768px) {
    .category-hero-advanced {
        padding: 50px 0 70px;
    }
    
    .hero-title-advanced {
        font-size: 1.8rem;
    }
    
    .hero-description-advanced {
        font-size: 1rem;
        padding: 0 20px;
    }
    
    .stat-number-advanced {
        font-size: 1.5rem;
    }
    
    .project-list-item {
        flex-direction: column;
    }
    
    .list-item-image {
        width: 100%;
    }
    
    .list-item-image img,
    .image-placeholder-small {
        height: 150px;
    }
    
    .projects-content-wrapper {
        padding: 20px;
    }
    
    .filter-bar-left {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box-sticky {
        width: 100%;
    }
    
    .filter-bar-right {
        flex-direction: column;
        align-items: stretch;
    }
    
    .status-filters-sticky {
        justify-content: center;
    }
    
    .view-toggle-sticky {
        align-self: center;
    }
    
    .sticky-filter-bar {
        top: 0;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.75rem;
        padding: 6px 16px;
    }
    
    .section-title-advanced {
        font-size: 1.5rem;
    }
    
    .hero-stats-mini {
        gap: 15px;
    }
    
    .mini-stat {
        font-size: 0.75rem;
        padding: 5px 12px;
    }
    
    .project-card-image {
        height: 150px;
    }
    
    .status-filters-sticky {
        flex-wrap: wrap;
    }
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Search and Filter Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInputSticky');
    const filterButtons = document.querySelectorAll('.status-filter-sticky');
    const gridView = document.getElementById('projectsGridView');
    const listView = document.getElementById('projectsListView');
    const viewButtons = document.querySelectorAll('.view-btn-sticky');
    const projectCountSpan = document.getElementById('projectCountSticky');
    const stickyFilterBar = document.getElementById('stickyFilterBar');
    
    let currentStatus = 'all';
    let currentView = 'grid';
    let currentSearch = '';
    
    function filterProjects() {
        const projectCards = document.querySelectorAll('#projectsGrid .project-card-item');
        const projectListItems = document.querySelectorAll('#projectsListView .project-list-item');
        let visibleCount = 0;
        
        // Filter Grid Items
        projectCards.forEach(card => {
            const title = card.getAttribute('data-title') || '';
            const status = card.getAttribute('data-status');
            const matchesSearch = title.includes(currentSearch.toLowerCase());
            const matchesStatus = currentStatus === 'all' || status === currentStatus;
            
            if (matchesSearch && matchesStatus) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Filter List Items
        projectListItems.forEach(item => {
            const title = item.getAttribute('data-title') || '';
            const status = item.getAttribute('data-status');
            const matchesSearch = title.includes(currentSearch.toLowerCase());
            const matchesStatus = currentStatus === 'all' || status === currentStatus;
            
            if (matchesSearch && matchesStatus) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
        
        projectCountSpan.textContent = visibleCount + ' projects found';
        
        // Show/hide empty state
        const emptyState = document.querySelector('.empty-state-advanced');
        if (emptyState) {
            const gridVisible = Array.from(projectCards).some(card => card.style.display !== 'none');
            const listVisible = Array.from(projectListItems).some(item => item.style.display !== 'none');
            
            if (!gridVisible && !listVisible) {
                emptyState.style.display = 'block';
            } else {
                emptyState.style.display = 'none';
            }
        }
    }
    
    // Add shadow effect when sticky bar becomes sticky
    function handleStickyShadow() {
        if (stickyFilterBar) {
            const rect = stickyFilterBar.getBoundingClientRect();
            const isStickyActive = rect.top <= 20;
            
            if (isStickyActive) {
                stickyFilterBar.classList.add('sticky-shadow');
            } else {
                stickyFilterBar.classList.remove('sticky-shadow');
            }
        }
    }
    
    // Search input handler
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            currentSearch = this.value;
            filterProjects();
        });
    }
    
    // Filter button handlers
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentStatus = this.getAttribute('data-status');
            filterProjects();
        });
    });
    
    // View toggle handlers
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            viewButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentView = this.getAttribute('data-view');
            
            if (currentView === 'grid') {
                gridView.style.display = 'block';
                listView.style.display = 'none';
            } else {
                gridView.style.display = 'none';
                listView.style.display = 'block';
            }
        });
    });
    
    // Add scroll event for sticky shadow effect
    let ticking = false;
    window.addEventListener('scroll', function() {
        if (!ticking) {
            requestAnimationFrame(function() {
                handleStickyShadow();
                ticking = false;
            });
            ticking = true;
        }
    });
    
    window.addEventListener('resize', function() {
        handleStickyShadow();
    });
    
    // Initial calls
    filterProjects();
    handleStickyShadow();
    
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