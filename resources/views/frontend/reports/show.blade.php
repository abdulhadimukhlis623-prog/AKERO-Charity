@extends('frontend.master')

@section('home')

<div class="report-details-page">

<div class="container py-5">

<!-- BREADCRUMB -->


<div class="row g-5">

    <!-- LEFT CONTENT - MAIN -->
    <div class="col-lg-8">
        <div class="report-main-content">
            <span class="report-badge">Annual Report</span>
            <h1 class="report-title display-5 fw-bold mt-3">{{ $report->title }}</h1>
            <div class="title-divider"></div>

            <div class="report-meta">
                <span class="meta-item">
                    <i class="bi bi-calendar3-fill"></i>
                    {{ \Carbon\Carbon::parse($report->published_at)->format('F d, Y') }}
                </span>
                <span class="meta-item">
                    <i class="bi bi-eye-fill"></i>
                    {{ number_format($report->views) }} Views
                </span>
                <span class="meta-item">
                    <i class="bi bi-person-fill"></i>
                    {{ $report->user->name ?? 'Admin' }}
                </span>
                <span class="meta-item">
                    <i class="bi bi-file-pdf-fill"></i>
                    PDF Document
                </span>
            </div>

            <div class="report-description-wrapper">
                <p class="report-description">
                    {{ $report->description }}
                </p>
            </div>

            <div class="report-actions">
                <a href="{{ route('reports.download', $report->id) }}" class="btn-download">
                    <i class="bi bi-download"></i>
                    Download Full Report
                    <i class="bi bi-arrow-right-short"></i>
                </a>
                <button onclick="copyReportLink()" class="btn-share">
                    <i class="bi bi-share-fill"></i>
                    Share Report
                </button>
            </div>

            <!-- Additional Content if needed -->
            @if($report->summary ?? false)
            <div class="report-summary mt-4">
                <h4><i class="bi bi-journal-text"></i> Executive Summary</h4>
                <p>{{ $report->summary }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- RIGHT SIDEBAR -->
    <div class="col-lg-4">
        <div class="report-sidebar">
            
            <!-- Report Image -->
            <div class="report-image-box">
                @if($report->image)
                    <img src="{{ asset('storage/'.$report->image) }}" alt="{{ $report->title }}">
                @else
                    <div class="report-image-placeholder">
                        <i class="bi bi-file-pdf-fill"></i>
                        <span>No Image Available</span>
                    </div>
                @endif
            </div>

            <!-- Report Information Card -->
            <div class="report-info-card">
                <h5 class="card-title">
                    <i class="bi bi-info-circle-fill"></i>
                    Report Information
                </h5>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="info-details">
                        <span>Published Date</span>
                        <strong>{{ \Carbon\Carbon::parse($report->published_at)->format('F d, Y') }}</strong>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <div class="info-details">
                        <span>Total Views</span>
                        <strong>{{ number_format($report->views) }}</strong>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-download"></i>
                    </div>
                    <div class="info-details">
                        <span>Total Downloads</span>
                        <strong>{{ number_format($report->downloads ?? 0) }}</strong>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-file-text"></i>
                    </div>
                    <div class="info-details">
                        <span>File Type</span>
                        <strong>PDF Document</strong>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Card -->
            <div class="report-stats-card">
                <div class="stat-item">
                    <div class="stat-number">{{ date('Y') }}</div>
                    <div class="stat-label">Publication Year</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number">{{ $report->pages ?? 'N/A' }}</div>
                    <div class="stat-label">Total Pages</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number">{{ $report->file_size ?? '2.5' }} MB</div>
                    <div class="stat-label">File Size</div>
                </div>
            </div>

            <!-- Related Reports (Optional) -->
            @if(isset($relatedReports) && $relatedReports->count() > 0)
            <div class="related-reports">
                <h6><i class="bi bi-files"></i> Related Reports</h6>
                <ul class="related-list">
                    @foreach($relatedReports as $related)
                    <li>
                        <a href="{{ route('reports.show', $related->id) }}">
                            <i class="bi bi-file-pdf"></i>
                            {{ Str::limit($related->title, 40) }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>

</div>

<!-- COPY NOTIFICATION -->
<div id="copyNotification" class="copy-notification">
    <i class="bi bi-check-circle-fill"></i>
    Report link copied to clipboard!
</div>

</div>
</div>

<style>
/* ===== GLOBAL STYLES ===== */
.report-details-page {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    min-height: 100vh;
}

/* ===== BREADCRUMB ===== */
.report-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding: 12px 20px;
    background: white;
    border-radius: 50px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    margin-bottom: 30px;
}

.report-breadcrumb a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.report-breadcrumb a:hover {
    color: #0a58ca;
}

.report-breadcrumb span {
    color: #adb5bd;
}

.report-breadcrumb .active {
    color: #6c757d;
    font-weight: 500;
}

/* ===== MAIN CONTENT ===== */
.report-main-content {
    background: white;
    border-radius: 28px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.report-badge {
    display: inline-block;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 5px 15px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.report-title {
    color: #1e2a3a;
    margin-bottom: 20px;
    line-height: 1.3;
}

.title-divider {
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    margin: 15px 0;
    border-radius: 3px;
}

/* Report Meta */
.report-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin: 25px 0;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.meta-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #6c757d;
    font-size: 0.9rem;
}

.meta-item i {
    color: #0d6efd;
    font-size: 1rem;
}

/* Report Description */
.report-description-wrapper {
    margin: 20px 0;
}

.report-description {
    color: #4a5568;
    line-height: 1.7;
    font-size: 1.05rem;
    margin-bottom: 0;
}

/* Report Actions */
.report-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 30px;
}

.btn-download {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #28a745, #1e7e34);
    color: white;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-download:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
    color: white;
}

.btn-download i {
    font-size: 1.1rem;
}

.btn-share {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: white;
    color: #1e2a3a;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-share:hover {
    background: #f8f9fa;
    transform: translateY(-2px);
    border-color: #0d6efd;
}

/* Report Summary */
.report-summary {
    background: #f8f9fa;
    border-radius: 20px;
    padding: 25px;
    margin-top: 30px;
}

.report-summary h4 {
    font-weight: 700;
    color: #1e2a3a;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.report-summary h4 i {
    color: #0d6efd;
}

.report-summary p {
    color: #4a5568;
    line-height: 1.7;
    margin-bottom: 0;
}

/* ===== SIDEBAR ===== */
.report-sidebar {
    position: sticky;
    top: 20px;
}

/* Report Image */
.report-image-box {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    margin-bottom: 25px;
    text-align: center;
    background: #f8f9fa;
}

.report-image-box img {
    width: 100%;
    height: auto;
    max-height: 280px;
    object-fit: contain;
    display: block;
    transition: transform 0.3s ease;
}

.report-image-box:hover img {
    transform: scale(1.02);
}

.report-image-placeholder {
    padding: 60px 20px;
    text-align: center;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.report-image-placeholder i {
    font-size: 3rem;
    color: #dc3545;
    display: block;
    margin-bottom: 10px;
}

.report-image-placeholder span {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Info Card */
.report-info-card {
    background: white;
    border-radius: 24px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

.report-info-card .card-title {
    font-weight: 700;
    color: #1e2a3a;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.report-info-card .card-title i {
    color: #0d6efd;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-item:last-child {
    border-bottom: none;
}

.info-icon {
    width: 40px;
    height: 40px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-icon i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.info-details {
    flex: 1;
}

.info-details span {
    display: block;
    font-size: 0.75rem;
    color: #6c757d;
    margin-bottom: 4px;
}

.info-details strong {
    font-size: 1rem;
    color: #1e2a3a;
}

/* Stats Card */
.report-stats-card {
    background: linear-gradient(135deg, #0a2540, #1e3a5f);
    border-radius: 24px;
    padding: 25px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-align: center;
    color: white;
}

.stat-item {
    flex: 1;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.7rem;
    opacity: 0.8;
}

.stat-divider {
    width: 1px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
}

/* Related Reports */
.related-reports {
    background: white;
    border-radius: 24px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

.related-reports h6 {
    font-weight: 700;
    color: #1e2a3a;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.related-reports h6 i {
    color: #0d6efd;
}

.related-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.related-list li {
    margin-bottom: 12px;
}

.related-list li a {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #4a5568;
    text-decoration: none;
    font-size: 0.85rem;
    transition: all 0.3s;
    padding: 8px 0;
}

.related-list li a:hover {
    color: #0d6efd;
    transform: translateX(5px);
}

.related-list li a i {
    color: #dc3545;
}

/* Copy Notification */
.copy-notification {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%) translateY(100px);
    background: #28a745;
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    font-weight: 500;
    z-index: 1000;
    transition: transform 0.3s ease;
    opacity: 0;
}

.copy-notification.show {
    transform: translateX(-50%) translateY(0);
    opacity: 1;
}

.copy-notification i {
    font-size: 1.2rem;
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 992px) {
    .report-main-content {
        padding: 25px;
    }
    
    .report-title {
        font-size: 1.8rem;
    }
}

@media (max-width: 768px) {
    .report-details-page .container {
        padding: 30px 20px;
    }
    
    .report-breadcrumb {
        padding: 10px 15px;
        font-size: 0.85rem;
    }
    
    .report-main-content {
        padding: 20px;
    }
    
    .report-title {
        font-size: 1.5rem;
    }
    
    .report-meta {
        gap: 12px;
    }
    
    .meta-item {
        font-size: 0.8rem;
    }
    
    .report-description {
        font-size: 0.95rem;
    }
    
    .report-actions {
        flex-direction: column;
    }
    
    .btn-download, .btn-share {
        justify-content: center;
    }
    
    .report-sidebar {
        position: static;
        margin-top: 30px;
    }
    
    .report-image-box img {
        max-height: 220px;
    }
}

@media (max-width: 576px) {
    .report-title {
        font-size: 1.3rem;
    }
    
    .report-stats-card {
        flex-direction: column;
        gap: 15px;
    }
    
    .stat-divider {
        width: 80%;
        height: 1px;
    }
    
    .report-info-card {
        padding: 20px;
    }
    
    .info-item {
        padding: 10px 0;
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

.report-main-content,
.report-image-box,
.report-info-card,
.report-stats-card,
.related-reports {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}

.report-main-content { animation-delay: 0.05s; }
.report-image-box { animation-delay: 0.1s; }
.report-info-card { animation-delay: 0.15s; }
.report-stats-card { animation-delay: 0.2s; }
.related-reports { animation-delay: 0.25s; }
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
</script>

@endsection