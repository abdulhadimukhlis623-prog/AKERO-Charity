@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Report Details Page -->
<div class="report-details-page-advanced">
    <!-- Hero Section -->
    <div class="report-details-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-file-text-fill"></i> {{ $report->type ?? 'Annual Report' }}
                    </div>
                    <h1 class="hero-title">{{ $report->title }}</h1>
                    <div class="hero-meta">
                        <span><i class="bi bi-person-circle"></i> {{ $report->user->name ?? 'Admin' }}</span>
                        <span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($report->published_at)->format('M d, Y') }}</span>
                        <span><i class="bi bi-eye"></i> {{ number_format($report->views) }} views</span>
                        <span><i class="bi bi-download"></i> {{ number_format($report->downloads ?? 0) }} downloads</span>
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
        <div class="row g-5" id="mainContentRow">
            <!-- Main Content - Left Column -->
            <div class="col-lg-8" id="leftColumn">
                <!-- Back Button -->
                <a href="{{ route('reports.index') }}" class="back-btn-advanced">
                    <i class="bi bi-arrow-left-short"></i> Back to Reports
                </a>

                <!-- Featured Image -->
                <div class="featured-image-wrapper">
                    @if($report->image)
                        <img src="{{ asset('storage/'.$report->image) }}" alt="{{ $report->title }}" class="featured-image-advanced">
                    @else
                        <div class="featured-image-placeholder">
                            <i class="bi bi-file-pdf-fill"></i>
                            <span>{{ $report->title }}</span>
                        </div>
                    @endif
                </div>

                <!-- Report Description -->
                <div class="report-content-advanced">
                    <p class="report-description-text">{{ $report->description }}</p>
                    
                    @if($report->summary ?? false)
                    <div class="report-summary-box">
                        <h4><i class="bi bi-journal-text"></i> Executive Summary</h4>
                        <p>{{ $report->summary }}</p>
                    </div>
                    @endif

                    @if($report->content ?? false)
                    <div class="report-full-content">
                        {!! $report->content !!}
                    </div>
                    @endif
                </div>

                <!-- Report Actions -->
                <div class="report-actions-advanced">
                    <a href="{{ route('reports.download', $report->id) }}" class="btn-download-advanced">
                        <i class="bi bi-download"></i>
                        Download Full Report
                        <i class="bi bi-arrow-right-short"></i>
                    </a>
                    <button onclick="copyReportLink()" class="btn-share-advanced">
                        <i class="bi bi-share-fill"></i>
                        Share Report
                    </button>
                </div>
            </div>

            <!-- Sidebar - Right Column (Sticky) -->
            <div class="col-lg-4" id="rightColumn">
                <div class="report-sidebar-advanced" id="stickyCard">
                    <!-- Report Information Card -->
                    <div class="sidebar-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-info-circle-fill"></i> Report Information
                        </h4>
                        
                        <div class="info-item-advanced">
                            <div class="info-icon-advanced">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="info-details-advanced">
                                <span>Published Date</span>
                                <strong>{{ \Carbon\Carbon::parse($report->published_at)->format('F d, Y') }}</strong>
                            </div>
                        </div>

                        <div class="info-item-advanced">
                            <div class="info-icon-advanced">
                                <i class="bi bi-eye"></i>
                            </div>
                            <div class="info-details-advanced">
                                <span>Total Views</span>
                                <strong>{{ number_format($report->views) }}</strong>
                            </div>
                        </div>

                        <div class="info-item-advanced">
                            <div class="info-icon-advanced">
                                <i class="bi bi-download"></i>
                            </div>
                            <div class="info-details-advanced">
                                <span>Total Downloads</span>
                                <strong>{{ number_format($report->downloads ?? 0) }}</strong>
                            </div>
                        </div>

                        <div class="info-item-advanced">
                            <div class="info-icon-advanced">
                                <i class="bi bi-file-text"></i>
                            </div>
                            <div class="info-details-advanced">
                                <span>File Type</span>
                                <strong>PDF Document</strong>
                            </div>
                        </div>

                        <div class="info-item-advanced">
                            <div class="info-icon-advanced">
                                <i class="bi bi-file-earmark"></i>
                            </div>
                            <div class="info-details-advanced">
                                <span>File Size</span>
                                <strong>{{ $report->file_size ?? '2.5 MB' }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Card -->
                    <div class="stats-card-advanced">
                        <div class="stats-row">
                            <div class="stats-item">
                                <div class="stats-number">{{ $report->pages ?? 'N/A' }}</div>
                                <div class="stats-label">Total Pages</div>
                            </div>
                            <div class="stats-divider"></div>
                            <div class="stats-item">
                                <div class="stats-number">{{ date('Y') }}</div>
                                <div class="stats-label">Year Published</div>
                            </div>
                            <div class="stats-divider"></div>
                            <div class="stats-item">
                                <div class="stats-number">{{ $report->language ?? 'English' }}</div>
                                <div class="stats-label">Language</div>
                            </div>
                        </div>
                    </div>

                    <!-- Share Section -->
                    <div class="sidebar-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-share-fill"></i> Share This Report
                        </h4>
                        <div class="share-buttons-advanced">
                            <a target="_blank" href="https://wa.me/?text={{ urlencode($report->title) }}%20{{ url()->current() }}" class="share-btn-advanced whatsapp" title="Share on WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                                <span>WhatsApp</span>
                            </a>
                            <a target="_blank" href="https://twitter.com/intent/tweet?text={{ urlencode($report->title) }}&url={{ url()->current() }}" class="share-btn-advanced twitter" title="Share on Twitter">
                                <i class="bi bi-twitter-x"></i>
                                <span>Twitter</span>
                            </a>
                            <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" class="share-btn-advanced facebook" title="Share on Facebook">
                                <i class="bi bi-facebook"></i>
                                <span>Facebook</span>
                            </a>
                            <a target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current() }}&title={{ urlencode($report->title) }}" class="share-btn-advanced linkedin" title="Share on LinkedIn">
                                <i class="bi bi-linkedin"></i>
                                <span>LinkedIn</span>
                            </a>
                            <button onclick="copyReportLink()" class="share-btn-advanced copy" title="Copy link">
                                <i class="bi bi-link-45deg"></i>
                                <span>Copy Link</span>
                            </button>
                        </div>
                    </div>

                    <!-- Related Reports -->
                    @if(isset($relatedReports) && $relatedReports->count() > 0)
                    <div class="sidebar-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-files"></i> Related Reports
                        </h4>
                        <div class="related-reports-list">
                            @foreach($relatedReports as $related)
                            <a href="{{ route('reports.show', $related->id) }}" class="related-report-item">
                                <i class="bi bi-file-pdf-fill"></i>
                                <div class="related-report-info">
                                    <h6>{{ Str::limit($related->title, 45) }}</h6>
                                    <span>{{ \Carbon\Carbon::parse($related->published_at)->format('M d, Y') }}</span>
                                </div>
                                <i class="bi bi-arrow-right-short"></i>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Newsletter Widget -->
                    <div class="sidebar-widget newsletter-widget">
                        <div class="newsletter-icon">
                            <i class="bi bi-envelope-paper-fill"></i>
                        </div>
                        <h4>Subscribe to Updates</h4>
                        <p>Get notified when new reports are published</p>
                        <form class="sidebar-newsletter-form" id="sidebarNewsletterForm">
                            <input type="email" placeholder="Your email address" required>
                            <button type="submit">Subscribe <i class="bi bi-arrow-right-short"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Reports Section (Alternative) -->
        @if(isset($relatedReports) && $relatedReports->count() > 0 && false)
        <div class="related-reports-section">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-diagram-3-fill"></i> You May Also Like
                </span>
                <h2 class="section-title-advanced">Related Reports</h2>
                <p class="section-description-advanced">
                    Explore more reports from our publication library
                </p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-file-text-fill"></i>
                    <span></span>
                </div>
            </div>

            <div class="row g-4">
                @foreach($relatedReports as $related)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('reports.show', $related->id) }}" class="related-card-link">
                        <div class="related-card-advanced">
                            <div class="related-card-image">
                                @if($related->image)
                                    <img src="{{ asset('storage/'.$related->image) }}" alt="{{ $related->title }}">
                                @else
                                    <div class="related-image-placeholder">
                                        <i class="bi bi-file-pdf-fill"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="related-card-content">
                                <h5>{{ Str::limit($related->title, 55) }}</h5>
                                <div class="related-card-meta">
                                    <span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($related->published_at)->format('M d, Y') }}</span>
                                    <span><i class="bi bi-eye"></i> {{ number_format($related->views) }}</span>
                                </div>
                                <div class="read-more-link">
                                    Read Report <i class="bi bi-arrow-right-short"></i>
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

<!-- Copy Notification -->
<div id="copyNotification" class="copy-notification-advanced">
    <i class="bi bi-check-circle-fill"></i>
    Report link copied to clipboard!
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.report-details-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.report-details-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 70px 0 100px;
    color: white;
    overflow: hidden;
}

.report-details-hero::before {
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
    font-size: 2.8rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 20px;
    line-height: 1.3;
}

.hero-meta {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
    font-size: 0.85rem;
    color: #cbd5e1;
}

.hero-meta span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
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

/* Back Button */
.back-btn-advanced {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: white;
    padding: 8px 20px;
    border-radius: 50px;
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    margin-bottom: 30px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.back-btn-advanced:hover {
    transform: translateX(-3px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    color: #0a58ca;
}

/* Featured Image */
.featured-image-wrapper {
    border-radius: 24px;
    overflow: hidden;
    margin-bottom: 35px;
    box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.15);
}

.featured-image-advanced {
    width: 100%;
    transition: transform 0.5s ease;
}

.featured-image-wrapper:hover .featured-image-advanced {
    transform: scale(1.02);
}

.featured-image-placeholder {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    padding: 60px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.featured-image-placeholder i {
    font-size: 4rem;
    color: #dc3545;
}

.featured-image-placeholder span {
    font-size: 1rem;
    color: #475569;
}

/* Report Content */
.report-content-advanced {
    background: white;
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.report-description-text {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #334155;
    margin-bottom: 25px;
}

.report-summary-box {
    background: #f8fafc;
    border-radius: 20px;
    padding: 25px;
    margin: 20px 0;
}

.report-summary-box h4 {
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.report-summary-box h4 i {
    color: #0d6efd;
}

.report-summary-box p {
    color: #475569;
    line-height: 1.7;
    margin-bottom: 0;
}

.report-full-content {
    margin-top: 25px;
}

/* Report Actions */
.report-actions-advanced {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 30px;
}

.btn-download-advanced {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #198754, #157347);
    color: white;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-download-advanced:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(25, 135, 84, 0.3);
    color: white;
}

.btn-share-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: white;
    color: #1e293b;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-share-advanced:hover {
    background: #f8fafc;
    transform: translateY(-2px);
    border-color: #0d6efd;
}

/* Sidebar - Sticky */
.report-sidebar-advanced {
    /* No default positioning - handled by JS */
}

.sidebar-widget {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.widget-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
    padding-bottom: 12px;
    border-bottom: 2px solid #eef2f6;
}

.widget-title i {
    color: #0d6efd;
}

/* Info Items */
.info-item-advanced {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-item-advanced:last-child {
    border-bottom: none;
}

.info-icon-advanced {
    width: 40px;
    height: 40px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-icon-advanced i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.info-details-advanced {
    flex: 1;
}

.info-details-advanced span {
    display: block;
    font-size: 0.7rem;
    color: #64748b;
    margin-bottom: 4px;
}

.info-details-advanced strong {
    font-size: 0.95rem;
    color: #0f172a;
}

/* Stats Card */
.stats-card-advanced {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 25px;
}

.stats-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-align: center;
}

.stats-item {
    flex: 1;
}

.stats-number {
    font-size: 1.3rem;
    font-weight: 800;
    color: #ffc107;
    margin-bottom: 5px;
}

.stats-label {
    font-size: 0.7rem;
    color: #94a3b8;
}

.stats-divider {
    width: 1px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
}

/* Share Buttons */
.share-buttons-advanced {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.share-btn-advanced {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 18px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
    width: 100%;
}

.share-btn-advanced i {
    font-size: 1.2rem;
}

.share-btn-advanced.whatsapp {
    background: #25D366;
    color: white;
}

.share-btn-advanced.twitter {
    background: #000000;
    color: white;
}

.share-btn-advanced.facebook {
    background: #1877F2;
    color: white;
}

.share-btn-advanced.linkedin {
    background: #0077B5;
    color: white;
}

.share-btn-advanced.copy {
    background: #64748b;
    color: white;
}

.share-btn-advanced:hover {
    transform: translateX(5px);
    filter: brightness(1.05);
}

/* Related Reports List */
.related-reports-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.related-report-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.3s ease;
    background: #f8fafc;
}

.related-report-item:hover {
    background: #eef2ff;
    transform: translateX(5px);
}

.related-report-item i:first-child {
    font-size: 1.5rem;
    color: #dc3545;
}

.related-report-info {
    flex: 1;
}

.related-report-info h6 {
    font-size: 0.85rem;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 3px;
}

.related-report-info span {
    font-size: 0.65rem;
    color: #64748b;
}

.related-report-item i:last-child {
    color: #0d6efd;
    font-size: 1rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.related-report-item:hover i:last-child {
    opacity: 1;
}

/* Newsletter Widget */
.newsletter-widget {
    text-align: center;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
}

.newsletter-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.newsletter-icon i {
    font-size: 1.8rem;
    color: #ffc107;
}

.newsletter-widget h4 {
    color: white;
    font-size: 1.2rem;
    margin-bottom: 10px;
}

.newsletter-widget p {
    color: #94a3b8;
    font-size: 0.8rem;
    margin-bottom: 20px;
}

.sidebar-newsletter-form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.sidebar-newsletter-form input {
    padding: 12px 15px;
    border-radius: 50px;
    border: none;
    font-size: 0.85rem;
    outline: none;
}

.sidebar-newsletter-form button {
    background: #ffc107;
    color: #1e2a3a;
    border: none;
    padding: 12px;
    border-radius: 50px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.sidebar-newsletter-form button:hover {
    background: #ffca2c;
    transform: translateY(-2px);
}

/* Copy Notification */
.copy-notification-advanced {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%) translateY(100px);
    background: #198754;
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
    font-weight: 500;
    z-index: 1000;
    transition: transform 0.3s ease;
    opacity: 0;
}

.copy-notification-advanced.show {
    transform: translateX(-50%) translateY(0);
    opacity: 1;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.2rem;
    }
    
    #stickyCard {
        position: relative !important;
        top: 0 !important;
        width: 100% !important;
    }
    
    .report-sidebar-advanced {
        position: static;
        margin-top: 30px;
    }
    
    .report-content-advanced {
        padding: 30px;
    }
}

@media (max-width: 768px) {
    .report-details-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-meta {
        gap: 15px;
        font-size: 0.75rem;
    }
    
    .report-content-advanced {
        padding: 20px;
    }
    
    .report-description-text {
        font-size: 0.95rem;
    }
    
    .report-actions-advanced {
        flex-direction: column;
    }
    
    .btn-download-advanced, .btn-share-advanced {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
    }
    
    .hero-title {
        font-size: 1.5rem;
    }
    
    .back-btn-advanced {
        padding: 6px 16px;
        font-size: 0.75rem;
    }
    
    .widget-title {
        font-size: 1rem;
    }
    
    .share-btn-advanced {
        padding: 8px 15px;
        font-size: 0.75rem;
    }
    
    .stats-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .stats-divider {
        width: 80%;
        height: 1px;
    }
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Sticky Sidebar JavaScript -->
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
            setTimeout(function() {
                stickyElement.style.width = rightColumn.offsetWidth + 'px';
                handleScroll();
            }, 100);
        }
        
        // Add event listeners
        window.addEventListener('scroll', handleScroll);
        window.addEventListener('resize', handleResize);
        
        // Initial call
        setTimeout(handleScroll, 50);
        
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
</script>

<script>
function copyReportLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(function() {
        const notification = document.getElementById('copyNotification');
        notification.classList.add('show');
        setTimeout(() => {
            notification.classList.remove('show');
        }, 2000);
    });
}

// Newsletter form submit
document.getElementById('sidebarNewsletterForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    var email = this.querySelector('input').value;
    if(email) {
        alert('Thank you for subscribing! You will receive updates when new reports are published.');
        this.querySelector('input').value = '';
    }
});
</script>

@endsection