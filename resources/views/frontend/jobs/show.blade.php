@extends('frontend.master')

@section('home')
              @php
    use App\Models\SiteSetting;
    
    // Fetch site settings
    $siteSettings = SiteSetting::first();
    
    // Get current URL for sharing
    $currentUrl = url()->current();
    $jobTitle = urlencode($job->title ?? 'Job Opportunity');
    
    // Social media links from database
    $socialLinks = [
        'facebook' => $siteSettings->facebook ?? null,
        'twitter' => $siteSettings->twitter ?? null,
        'linkedin' => $siteSettings->linkedin ?? null,
        'instagram' => $siteSettings->instagram ?? null,
        'youtube' => $siteSettings->youtube ?? null,
        'whatsapp' => $siteSettings->whatsapp ?? null,
    ];
    
    // Filter out empty social links
    $activeSocialLinks = array_filter($socialLinks);
    
    // Contact info from database
    $contactEmail = $siteSettings->email ?? 'careers@company.org';
    $contactPhone = $siteSettings->phone ?? '+93 700 123 456';
@endphp
<!-- Professional & Advanced Job Details Page -->
<div class="job-details-page-advanced">
    <!-- Hero Section -->
    <div class="job-details-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-briefcase-fill"></i> {{ $job->employment_type_badge }}
                    </div>
                    <h1 class="hero-title">{{ $job->title }}</h1>
                    <div class="hero-meta">
                        <span><i class="bi bi-building"></i> {{ $job->province->name ?? 'Remote / Flexible' }}</span>
                        <span><i class="bi bi-calendar3"></i> Posted: {{ $job->created_at->format('M d, Y') }}</span>
                        <span><i class="bi bi-clock"></i> Deadline: {{ $job->application_deadline->format('M d, Y') }}</span>
                        <span><i class="bi bi-eye"></i> {{ number_format($job->views_count) }} views</span>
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
                <a href="{{ route('jobs.index') }}" class="back-btn-advanced">
                    <i class="bi bi-arrow-left-short"></i> Back to Jobs
                </a>

                <!-- Job Details Card -->
                <div class="detail-card-advanced">
                    <div class="detail-card-header">
                        <div class="header-icon">
                            <i class="bi bi-file-text-fill"></i>
                        </div>
                        <h3>Job Details</h3>
                    </div>
                    <div class="detail-card-body">
                        <!-- Job Info Grid -->
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-briefcase-fill"></i> Employment Type
                                </div>
                                <div class="info-value">{{ $job->employment_type_badge }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-bar-chart-steps"></i> Experience Level
                                </div>
                                <div class="info-value">{{ $job->experience_level_badge }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-cash-stack"></i> Salary Range
                                </div>
                                <div class="info-value">{{ $job->salary_range }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-people-fill"></i> Vacancies
                                </div>
                                <div class="info-value">{{ $job->vacancies }} position(s)</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-geo-alt-fill"></i> Location
                                </div>
                                <div class="info-value">
                                    @if($job->province)
                                        {{ $job->province->name }}
                                        @if($job->district) , {{ $job->district->name }} @endif
                                    @else
                                        Remote / Work from Home
                                    @endif
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-calendar-event"></i> Deadline
                                </div>
                                <div class="info-value {{ $job->application_deadline->isPast() ? 'text-danger' : 'text-dark' }}">
                                    {{ $job->application_deadline->format('F d, Y') }}
                                </div>
                            </div>
                            @if($job->gender_preference != 'both')
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-gender-ambiguous"></i> Gender Preference
                                </div>
                                <div class="info-value">{{ ucfirst($job->gender_preference) }} only</div>
                            </div>
                            @endif
                            @if($job->current_vacancies)
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-briefcase"></i> Current Openings
                                </div>
                                <div class="info-value">{{ $job->current_vacancies }}</div>
                            </div>
                            @endif
                        </div>

                        <!-- Job Description -->
                        <div class="content-section">
                            <h4 class="section-title-advanced">
                                <i class="bi bi-file-text-fill"></i> Job Description
                            </h4>
                            <div class="content-text">
                                {{ $job->description }}
                            </div>
                        </div>

                        <!-- Key Responsibilities -->
                        @if($job->responsibilities)
                        <div class="content-section">
                            <h4 class="section-title-advanced">
                                <i class="bi bi-check-circle-fill"></i> Key Responsibilities
                            </h4>
                            <div class="content-text">
                                {!! nl2br(e($job->responsibilities)) !!}
                            </div>
                        </div>
                        @endif

                        <!-- Requirements -->
                        @if($job->requirements)
                        <div class="content-section">
                            <h4 class="section-title-advanced">
                                <i class="bi bi-clipboard-check-fill"></i> Requirements
                            </h4>
                            <div class="content-text">
                                {!! nl2br(e($job->requirements)) !!}
                            </div>
                        </div>
                        @endif

                        <!-- Benefits -->
                        @if($job->benefits)
                        <div class="content-section">
                            <h4 class="section-title-advanced">
                                <i class="bi bi-gift-fill"></i> Benefits & Perks
                            </h4>
                            <div class="content-text">
                                {!! nl2br(e($job->benefits)) !!}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar - Right Column (Sticky) -->
            <div class="col-lg-4" id="rightColumn">
                <div class="job-sidebar-advanced" id="stickyCard">
                    <!-- Application Card -->
                    <div class="sidebar-card">
                        <div class="apply-icon">
                            <i class="bi bi-send-check-fill"></i>
                        </div>
                        <h5>Ready to join our team?</h5>
                        <p>Submit your application online in minutes</p>
                        
                        @if(!$job->application_deadline->isPast())
                            <a href="{{ route('jobs.apply', $job->slug) }}" class="btn-apply-advanced">
                                <i class="bi bi-pencil-square"></i> Apply Now
                                <i class="bi bi-arrow-right-short"></i>
                            </a>
                        @else
                            <button class="btn-apply-disabled" disabled>
                                <i class="bi bi-calendar-x"></i> Application Closed
                            </button>
                        @endif
                    </div>

      

<!-- Contact Card -->
<div class="sidebar-card">
    <h5 class="sidebar-card-title">
        <i class="bi bi-headset"></i> Need Help?
    </h5>
    <p>For any inquiries about this position, please contact our HR team:</p>
    <div class="contact-links">
        <a href="mailto:{{ $contactEmail }}">
            <i class="bi bi-envelope-fill"></i> {{ $contactEmail }}
        </a>
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}">
            <i class="bi bi-telephone-fill"></i> {{ $contactPhone }}
        </a>
    </div>
</div>
<!-- Share Card -->
<div class="sidebar-card">
    <h5 class="sidebar-card-title">
        <i class="bi bi-share-fill"></i> Share This Job
    </h5>
    <div class="share-buttons">
        @if(!empty($siteSettings->facebook))
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" target="_blank" class="share-btn facebook">
            <i class="bi bi-facebook"></i> Facebook
        </a>
        @endif
        
        @if(!empty($siteSettings->twitter))
        <a href="https://twitter.com/intent/tweet?text={{ $jobTitle }}&url={{ $currentUrl }}" target="_blank" class="share-btn twitter">
            <i class="bi bi-twitter-x"></i> Twitter
        </a>
        @endif
        
        @if(!empty($siteSettings->instagram))
        <a href="{{ $siteSettings->instagram }}" target="_blank" class="share-btn instagram">
            <i class="bi bi-instagram"></i> Instagram
        </a>
        @endif
        
        @if(!empty($siteSettings->linkedin))
        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $currentUrl }}&title={{ $jobTitle }}" target="_blank" class="share-btn linkedin">
            <i class="bi bi-linkedin"></i> LinkedIn
        </a>
        @endif
        
        @if(!empty($siteSettings->youtube))
        <a href="{{ $siteSettings->youtube }}" target="_blank" class="share-btn youtube">
            <i class="bi bi-youtube"></i> YouTube
        </a>
        @endif
        
        @if(!empty($siteSettings->whatsapp))
        <a href="https://wa.me/?text={{ $jobTitle }}%20{{ $currentUrl }}" target="_blank" class="share-btn whatsapp">
            <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
        @endif
        
        <button onclick="copyJobLink()" class="share-btn copy">
            <i class="bi bi-link-45deg"></i> Copy Link
        </button>
    </div>
</div>

<script>
function copyJobLink() {
    navigator.clipboard.writeText('{{ $currentUrl }}').then(function() {
        alert('Job link copied to clipboard!');
    }, function() {
        alert('Failed to copy link');
    });
}
</script>
                    <!-- Related Jobs -->
                    @if($relatedJobs && $relatedJobs->count() > 0)
                    <div class="sidebar-card">
                        <h5 class="sidebar-card-title">
                            <i class="bi bi-suitcase-lg-fill"></i> Similar Positions
                        </h5>
                        <div class="related-jobs-list">
                            @foreach($relatedJobs as $related)
                            <a href="{{ route('jobs.show', $related->slug) }}" class="related-job-link">
                                <div class="related-job-info">
                                    <h6>{{ Str::limit($related->title, 45) }}</h6>
                                    <div class="related-job-meta">
                                        <span><i class="bi bi-geo-alt-fill"></i> {{ $related->province->name ?? 'Remote' }}</span>
                                        <span class="job-type-badge">{{ $related->employment_type_badge }}</span>
                                    </div>
                                </div>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- About Company Card -->
                    <div class="sidebar-card about-company">
                        <div class="company-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <h5>About Our Organization</h5>
                        <p>We're committed to finding the best talent and creating a diverse, inclusive workplace that drives positive change across Afghanistan.</p>
                        <a href="#" class="learn-more-link">
                            Learn more <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Copy Notification -->
<div id="copyNotification" class="copy-notification-advanced">
    <i class="bi bi-check-circle-fill"></i>
    Job link copied to clipboard!
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.job-details-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.job-details-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 70px 0 100px;
    color: white;
    overflow: hidden;
}

.job-details-hero::before {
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
    font-size: 2.5rem;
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
    margin-bottom: 25px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.back-btn-advanced:hover {
    transform: translateX(-3px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    color: #0a58ca;
}

/* Detail Card */
.detail-card-advanced {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    margin-bottom: 0;
}

.detail-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 25px;
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    border-bottom: 2px solid #eef2f6;
}

.header-icon {
    width: 42px;
    height: 42px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.3rem;
    color: #0d6efd;
}

.detail-card-header h3 {
    margin: 0;
    font-weight: 700;
    color: #0f172a;
    font-size: 1.3rem;
}

.detail-card-body {
    padding: 25px;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eef2f6;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    padding: 8px 0;
    border-bottom: 1px dashed #eef2f6;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-size: 0.8rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 6px;
}

.info-label i {
    color: #0d6efd;
    font-size: 0.85rem;
}

.info-value {
    font-size: 0.85rem;
    font-weight: 600;
    color: #0f172a;
    text-align: right;
}

/* Content Sections */
.content-section {
    margin-bottom: 25px;
}

.content-section:last-child {
    margin-bottom: 0;
}

.section-title-advanced {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    padding-bottom: 8px;
    border-bottom: 2px solid #eef2f6;
}

.section-title-advanced i {
    color: #0d6efd;
    font-size: 1rem;
}

.content-text {
    font-size: 0.95rem;
    line-height: 1.7;
    color: #334155;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.content-text p {
    margin-bottom: 12px;
}

.content-text ul, .content-text ol {
    padding-left: 20px;
    margin: 10px 0;
}

.content-text li {
    margin: 5px 0;
}

/* Sidebar - Sticky */
.job-sidebar-advanced {
    /* No default positioning - handled by JS */
}

.sidebar-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    text-align: center;
}

/* Apply Card */
.apply-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.apply-icon i {
    font-size: 2rem;
    color: #0d6efd;
}

.sidebar-card h5 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}

.sidebar-card p {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 20px;
}

.btn-apply-advanced {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-apply-advanced:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    color: white;
}

.btn-apply-disabled {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #eef2f6;
    color: #94a3b8;
    padding: 12px 24px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.85rem;
    border: none;
    cursor: not-allowed;
    width: 100%;
}

/* Sidebar Card Title */
.sidebar-card-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding-bottom: 12px;
    border-bottom: 2px solid #eef2f6;
}

.sidebar-card-title i {
    color: #0d6efd;
}

/* Contact Links */
.contact-links {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 15px;
}

.contact-links a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.8rem;
    padding: 8px 12px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.contact-links a:hover {
    background: #eef2ff;
    transform: translateX(5px);
}

/* Share Buttons */
.share-buttons {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.share-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 15px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
    width: 100%;
}

.share-btn i {
    font-size: 1rem;
}

.share-btn.facebook {
    background: #1877F2;
    color: white;
}

.share-btn.twitter {
    background: #000000;
    color: white;
}

.share-btn.linkedin {
    background: #0077B5;
    color: white;
}

.share-btn.whatsapp {
    background: #25D366;
    color: white;
}

.share-btn.copy {
    background: #64748b;
    color: white;
}

.share-btn:hover {
    transform: translateX(5px);
    filter: brightness(1.05);
}

/* Related Jobs List */
.related-jobs-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.related-job-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-decoration: none;
    padding: 12px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.related-job-link:hover {
    background: #eef2ff;
    transform: translateX(5px);
}

.related-job-info {
    flex: 1;
}

.related-job-info h6 {
    font-size: 0.85rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}

.related-job-meta {
    display: flex;
    gap: 12px;
    font-size: 0.65rem;
    color: #64748b;
}

.related-job-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.job-type-badge {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 2px 8px;
    border-radius: 50px;
}

.related-job-link i {
    color: #0d6efd;
    font-size: 1rem;
}

/* About Company */
.about-company {
    text-align: center;
}

.company-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.company-icon i {
    font-size: 1.8rem;
    color: #ffc107;
}

.learn-more-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.8rem;
    margin-top: 10px;
    transition: all 0.3s ease;
}

.learn-more-link:hover {
    gap: 8px;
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

.text-danger {
    color: #dc3545 !important;
}

.text-dark {
    color: #0f172a !important;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2rem;
    }
    
    #stickyCard {
        position: relative !important;
        top: 0 !important;
        width: 100% !important;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .info-item {
        justify-content: space-between;
    }
}

@media (max-width: 768px) {
    .job-details-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.6rem;
    }
    
    .hero-meta {
        gap: 15px;
        font-size: 0.7rem;
    }
    
    .detail-card-header {
        padding: 15px 20px;
    }
    
    .detail-card-body {
        padding: 20px;
    }
    
    .info-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .info-value {
        text-align: left;
    }
    
    .content-text {
        font-size: 0.85rem;
    }
    
    
    .section-title-advanced {
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
    }
    
    .hero-title {
        font-size: 1.3rem;
    }
    
    .back-btn-advanced {
        padding: 6px 16px;
        font-size: 0.75rem;
    }
    
    .sidebar-card {
        padding: 20px;
    }
    
    .share-btn {
        padding: 8px 12px;
        font-size: 0.7rem;
    }
}

/* Instagram Color */
.share-btn.instagram {
    background: linear-gradient(45deg, #f09433, #d62976, #962fbf);
    color: white;
}

.share-btn.instagram:hover {
    background: linear-gradient(45deg, #d6852e, #c21e68, #7a2596);
    transform: translateY(-2px);
}

/* YouTube Color */
.share-btn.youtube {
    background: #FF0000;
    color: white;
}

.share-btn.youtube:hover {
    background: #cc0000;
    transform: translateY(-2px);
}
</style>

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

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script>
function copyJobLink() {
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