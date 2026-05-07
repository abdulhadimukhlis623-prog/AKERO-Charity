@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Procurement Page -->
<div class="procurement-page-advanced">
    <!-- Hero Section -->
    <div class="procurement-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-briefcase-fill"></i> Procurement
                    </div>
                    <h1 class="hero-title">Procurement Opportunities</h1>
                    <p class="hero-description">
                        Browse open tenders, requests for proposals, and procurement notices.
                        Join us in our mission to create positive change across Afghanistan.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $items->where('status', 'published')->where('deadline', '>', now())->count() }}</span>
                            <span class="stat-label">Open Opportunities</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $items->count() }}</span>
                            <span class="stat-label">Total Procurements</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $items->where('status', 'published')->where('deadline', '>', now())->sum('estimated_budget') ?? '0' }}+</span>
                            <span class="stat-label">Est. Budget (USD)</span>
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
        <div class="procurement-filter-bar">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">
                    <i class="bi bi-grid-3x3-gap-fill"></i> All Opportunities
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
                <input type="text" id="procurementSearch" placeholder="Search by title or category...">
            </div>
        </div>

        <!-- Featured Procurement Section -->
        @if($featured = $items->where('is_featured', true)->where('deadline', '>', now())->first())
        <div class="featured-procurement-section">
            <div class="featured-label">
                <i class="bi bi-star-fill"></i> Featured Opportunity
            </div>
            <div class="featured-procurement">
                <div class="featured-content">
                    <div class="featured-badge">
                        <span class="category-badge-featured">{{ $featured->category }}</span>
                        <span class="status-badge-featured status-open-featured">
                            <i class="bi bi-circle-fill"></i> Open for Proposals
                        </span>
                    </div>
                    <h2>{{ $featured->title }}</h2>
                    <p>{{ Str::limit($featured->description, 200) }}</p>
                    <div class="featured-details">
                        <div class="detail-item">
                            <i class="bi bi-cube"></i>
                            <span>Quantity: {{ number_format($featured->quantity_required) }} {{ $featured->unit }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-calendar-event"></i>
                            <span>Deadline: {{ $featured->deadline->format('F d, Y') }}</span>
                        </div>
                        @if($featured->estimated_budget)
                        <div class="detail-item">
                            <i class="bi bi-currency-dollar"></i>
                            <span>Est. Budget: ${{ number_format($featured->estimated_budget, 2) }}</span>
                        </div>
                        @endif
                        @if($featured->delivery_location)
                        <div class="detail-item">
                            <i class="bi bi-geo-alt"></i>
                            <span>Location: {{ Str::limit($featured->delivery_location, 30) }}</span>
                        </div>
                        @endif
                    </div>
                    <div class="featured-actions">
                        <a href="{{ route('frontend.procurement.show', $featured) }}" class="btn-featured-primary">
                            <i class="bi bi-send-fill"></i> Submit Proposal
                        </a>
                        <a href="#" class="btn-featured-secondary">
                            <i class="bi bi-download"></i> Download TOR
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Procurement Grid Header -->
        <div class="procurement-grid-header">
            <h3 class="section-title">
                <i class="bi bi-collection-fill"></i> All Procurement Opportunities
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

        <!-- Procurement Grid View -->
        <div class="procurement-container" id="procurementContainer">
            <div class="row g-4" id="procurementGrid">
                @foreach($items as $item)
                <div class="col-lg-4 col-md-6 procurement-item" data-title="{{ strtolower($item->title) }}" data-status="{{ $item->deadline->isPast() || $item->status != 'published' ? 'closed' : 'open' }}" data-category="{{ strtolower($item->category) }}">
                    <div class="procurement-card-modern">
                        <div class="card-header-procurement">
                            <div class="card-badges">
                                <span class="category-badge-procurement">
                                    <i class="bi bi-tag-fill"></i> {{ $item->category }}
                                </span>
                                <span class="status-badge-procurement {{ $item->deadline->isPast() || $item->status != 'published' ? 'status-closed-procurement' : 'status-open-procurement' }}">
                                    @if(!$item->deadline->isPast() && $item->status == 'published')
                                        <i class="bi bi-circle-fill"></i> Open
                                    @else
                                        <i class="bi bi-lock-fill"></i> Closed
                                    @endif
                                </span>
                            </div>
                            <h4 class="procurement-title">{{ Str::limit($item->title, 60) }}</h4>
                            <p class="procurement-excerpt">{{ Str::limit($item->description, 90) }}</p>
                        </div>
                        <div class="card-details-procurement">
                            <div class="detail-row">
                                <i class="bi bi-cube"></i>
                                <span>{{ number_format($item->quantity_required) }} {{ $item->unit }}</span>
                            </div>
                            <div class="detail-row">
                                <i class="bi bi-calendar-event"></i>
                                <span class="{{ $item->deadline->isPast() ? 'text-danger' : '' }}">
                                    {{ $item->deadline->format('M d, Y') }}
                                </span>
                            </div>
                            @if($item->estimated_budget)
                            <div class="detail-row">
                                <i class="bi bi-currency-dollar"></i>
                                <span>${{ number_format($item->estimated_budget, 2) }}</span>
                            </div>
                            @endif
                            @if($item->delivery_location)
                            <div class="detail-row">
                                <i class="bi bi-geo-alt"></i>
                                <span>{{ Str::limit($item->delivery_location, 20) }}</span>
                            </div>
                            @endif
                        </div>
                        <div class="card-footer-procurement">
                            @if(!$item->deadline->isPast() && $item->status == 'published')
                                <a href="{{ route('frontend.procurement.show', $item) }}" class="btn-procurement-primary">
                                    Submit Proposal <i class="bi bi-arrow-right-short"></i>
                                </a>
                            @else
                                <button class="btn-procurement-disabled" disabled>
                                    <i class="bi bi-x-circle"></i> Closed
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- List View -->
            <div class="procurement-list-view" id="procurementListView" style="display: none;">
                @foreach($items as $item)
                <div class="list-procurement-item" data-title="{{ strtolower($item->title) }}" data-status="{{ $item->deadline->isPast() || $item->status != 'published' ? 'closed' : 'open' }}">
                    <div class="list-procurement-content">
                        <div class="list-procurement-header">
                            <h4>{{ $item->title }}</h4>
                            <span class="status-badge-procurement-list {{ $item->deadline->isPast() || $item->status != 'published' ? 'status-closed-procurement' : 'status-open-procurement' }}">
                                @if(!$item->deadline->isPast() && $item->status == 'published')
                                    <i class="bi bi-circle-fill"></i> Open
                                @else
                                    <i class="bi bi-lock-fill"></i> Closed
                                @endif
                            </span>
                        </div>
                        <p>{{ Str::limit($item->description, 120) }}</p>
                        <div class="list-procurement-meta">
                            <span><i class="bi bi-tag-fill"></i> {{ $item->category }}</span>
                            <span><i class="bi bi-cube"></i> {{ number_format($item->quantity_required) }} {{ $item->unit }}</span>
                            <span><i class="bi bi-calendar-event"></i> Deadline: {{ $item->deadline->format('M d, Y') }}</span>
                            @if($item->estimated_budget)
                            <span><i class="bi bi-currency-dollar"></i> ${{ number_format($item->estimated_budget, 2) }}</span>
                            @endif
                        </div>
                        <div class="list-procurement-actions">
                            @if(!$item->deadline->isPast() && $item->status == 'published')
                                <a href="{{ route('frontend.procurement.show', $item) }}" class="btn-list-procurement">
                                    View Details <i class="bi bi-arrow-right-short"></i>
                                </a>
                            @else
                                <button class="btn-list-procurement-disabled" disabled>Closed</button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Categories Section -->
        <div class="categories-section">
            <h4 class="categories-title">
                <i class="bi bi-tags-fill"></i> Browse by Category
            </h4>
            <div class="categories-cloud">
                @php
                    $categories = $items->pluck('category')->unique();
                @endphp
                @foreach($categories as $category)
                    <a href="#" class="category-tag" data-category="{{ strtolower($category) }}">#{{ $category }}</a>
                @endforeach
            </div>
        </div>

        <!-- Vendor Registration CTA -->
        <div class="vendor-cta">
            <div class="vendor-content">
                <div class="vendor-icon">
                    <i class="bi bi-building-add"></i>
                </div>
                <div class="vendor-text">
                    <h4>Register as a Vendor</h4>
                    <p>Get notified about new procurement opportunities that match your expertise</p>
                </div>
                <a href="#" class="btn-vendor">
                    Register Now <i class="bi bi-arrow-right-short"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Styling -->
<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.procurement-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.procurement-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.procurement-hero::before {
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
.procurement-filter-bar {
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

/* Featured Procurement Section */
.featured-procurement-section {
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

.featured-procurement {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    transition: transform 0.4s ease;
}

.featured-procurement:hover {
    transform: translateY(-8px);
}

.featured-content {
    padding: 40px;
}

.featured-badge {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.category-badge-featured {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 5px 15px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-badge-featured {
    padding: 5px 15px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.status-open-featured {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.featured-content h2 {
    font-size: 1.8rem;
    font-weight: 800;
    margin-bottom: 15px;
    color: #0f172a;
}

.featured-content p {
    color: #475569;
    line-height: 1.7;
    margin-bottom: 25px;
}

.featured-details {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    margin-bottom: 30px;
    padding: 20px;
    background: #f8fafc;
    border-radius: 20px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: #475569;
}

.detail-item i {
    color: #0d6efd;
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

/* Procurement Grid Header */
.procurement-grid-header {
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

/* Procurement Card */
.procurement-card-modern {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.procurement-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(0, 0, 0, 0.12);
}

.card-header-procurement {
    padding: 20px 20px 0;
}

.card-badges {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
}

.category-badge-procurement {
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

.status-badge-procurement {
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.status-open-procurement {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-closed-procurement {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.procurement-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
    line-height: 1.4;
}

.procurement-excerpt {
    font-size: 0.8rem;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 15px;
}

.card-details-procurement {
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
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-row i {
    width: 20px;
    color: #0d6efd;
}

.text-danger {
    color: #dc3545 !important;
}

.card-footer-procurement {
    padding: 15px 20px 20px;
    margin-top: auto;
}

.btn-procurement-primary {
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

.btn-procurement-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    color: white;
}

.btn-procurement-disabled {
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
.procurement-list-view {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.list-procurement-item {
    background: white;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.list-procurement-item:hover {
    transform: translateX(5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.list-procurement-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
}

.list-procurement-header h4 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.status-badge-procurement-list {
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.list-procurement-item p {
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 12px;
    line-height: 1.5;
}

.list-procurement-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
    font-size: 0.7rem;
    color: #64748b;
}

.list-procurement-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.list-procurement-meta i {
    color: #0d6efd;
}

.btn-list-procurement {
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

.btn-list-procurement:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
    color: white;
}

.btn-list-procurement-disabled {
    background: #eef2f6;
    color: #94a3b8;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    border: none;
    cursor: not-allowed;
}

/* Categories Section */
.categories-section {
    margin: 60px 0 40px;
    text-align: center;
}

.categories-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 25px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.categories-cloud {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
}

.category-tag {
    background: #f1f5f9;
    color: #475569;
    padding: 8px 20px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
}

.category-tag:hover {
    background: #0d6efd;
    color: white;
    transform: translateY(-2px);
}

/* Vendor CTA */
.vendor-cta {
    margin-top: 40px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 28px;
    padding: 40px;
}

.vendor-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}

.vendor-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.vendor-icon i {
    font-size: 2rem;
    color: #ffc107;
}

.vendor-text {
    flex: 1;
}

.vendor-text h4 {
    color: white;
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.vendor-text p {
    color: #94a3b8;
    margin: 0;
}

.btn-vendor {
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
}

.btn-vendor:hover {
    background: #ffca2c;
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .featured-content {
        padding: 30px;
    }
    
    .featured-content h2 {
        font-size: 1.5rem;
    }
    
    .featured-details {
        flex-direction: column;
        gap: 12px;
    }
    
    .procurement-filter-bar {
        flex-direction: column;
        border-radius: 30px;
        padding: 20px;
    }
    
    .search-box input {
        width: 100%;
    }
    
    .vendor-content {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 768px) {
    .procurement-hero {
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
    
    .featured-actions {
        flex-direction: column;
    }
    
    .featured-actions a {
        text-align: center;
        justify-content: center;
    }
    
    .list-procurement-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .list-procurement-meta {
        gap: 10px;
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
    
    .procurement-title {
        font-size: 1rem;
    }
    
    .category-tag {
        padding: 6px 14px;
        font-size: 0.7rem;
    }
    
    .btn-vendor {
        width: 100%;
        justify-content: center;
    }
    
    .vendor-icon {
        width: 55px;
        height: 55px;
    }
    
    .vendor-icon i {
        font-size: 1.5rem;
    }
}
/* Fix for row spacing between cards - ADD THIS */
.row.g-4 > [class*="col-"] {
    margin-bottom: 1.5rem;
}

/* Make cards equal height in same row */
.procurement-card-modern {
    height: 100%;
    display: flex;
    flex-direction: column;
}

/* Responsive spacing for different screen sizes */
@media (max-width: 992px) {
    .row.g-4 > [class*="col-"] {
        margin-bottom: 1.25rem;
    }
}

@media (max-width: 768px) {
    .row.g-4 > [class*="col-"] {
        margin-bottom: 1rem;
    }
}

@media (max-width: 576px) {
    .row.g-4 > [class*="col-"] {
        margin-bottom: 0.875rem;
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
            $('.procurement-item').show();
        } else if (filter === 'open') {
            $('.procurement-item').hide();
            $('.procurement-item').each(function() {
                if ($(this).data('status') === 'open') {
                    $(this).show();
                }
            });
        } else if (filter === 'closed') {
            $('.procurement-item').hide();
            $('.procurement-item').each(function() {
                if ($(this).data('status') === 'closed') {
                    $(this).show();
                }
            });
        }
        
        // Also filter list view
        $('.list-procurement-item').hide();
        if (filter === 'all') {
            $('.list-procurement-item').show();
        } else {
            $('.list-procurement-item').each(function() {
                if ($(this).data('status') === filter) {
                    $(this).show();
                }
            });
        }
    });
    
    // Category filter
    $('.category-tag').click(function(e) {
        e.preventDefault();
        var category = $(this).data('category');
        
        $('.category-tag').removeClass('active');
        $(this).addClass('active');
        
        if (category === 'all' || !category) {
            $('.procurement-item').show();
            $('.list-procurement-item').show();
        } else {
            $('.procurement-item').hide();
            $('.procurement-item').each(function() {
                if ($(this).data('category') === category) {
                    $(this).show();
                }
            });
            $('.list-procurement-item').hide();
            $('.list-procurement-item').each(function() {
                if ($(this).data('category') === category) {
                    $(this).show();
                }
            });
        }
    });
    
    // Search functionality
    $('#procurementSearch').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('.procurement-item').filter(function() {
            $(this).toggle($(this).data('title').indexOf(value) > -1);
        });
        $('.list-procurement-item').filter(function() {
            $(this).toggle($(this).data('title').indexOf(value) > -1);
        });
    });
    
    // Grid/List view toggle
    $('.toggle-btn[data-view="grid"]').click(function() {
        $('.toggle-btn').removeClass('active');
        $(this).addClass('active');
        $('#procurementGrid').show();
        $('#procurementListView').hide();
    });
    
    $('.toggle-btn[data-view="list"]').click(function() {
        $('.toggle-btn').removeClass('active');
        $(this).addClass('active');
        $('#procurementGrid').hide();
        $('#procurementListView').show();
    });
    
    // Reset active category on filter click
    $('.filter-btn').click(function() {
        $('.category-tag').removeClass('active');
    });
});
</script>

@endsection