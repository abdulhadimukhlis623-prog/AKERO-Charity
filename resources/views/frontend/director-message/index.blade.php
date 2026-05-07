@extends('frontend.master')

@section('home')

@php
    $leader = optional($message)->leader;
    use App\Models\SiteSetting;
    use App\Models\ProjectProvince;
    use App\Models\Province;
    use App\Models\Project;
    use App\Models\Staff;
    $setting = SiteSetting::first();
    $currentYear = date('Y');
    $startYear = $setting->start_year ?? 2015; // Default to 2015 if not set
    $yearsOfService = $startYear ? $currentYear - $startYear : 0;
    // Get unique provinces covered from project_province table
$provincesCovered = DB::table('project_province')
    ->join('provinces', 'project_province.province_id', '=', 'provinces.id')
    ->distinct('project_province.province_id')
    ->count('project_province.province_id');
  $totalBeneficiaries = \App\Models\Project::selectRaw('
    SUM(
        CASE 
            WHEN beneficiary_selection_type = "number" THEN COALESCE(expected_beneficiary_count, 0)
            ELSE COALESCE(
                (SELECT COUNT(DISTINCT beneficiary_id) 
                 FROM beneficiary_project 
                 WHERE beneficiary_project.project_id = projects.id), 0
            )
        END
    ) as total
')->value('total') ?? 0;

// Get total projects count
$totalProjects = Project::count();

// Get total staff members count
$totalStaff = Staff::count();
@endphp

<!-- Professional & Advanced Director's Message Page -->
<div class="director-message-page-advanced">
    <!-- Hero Section -->
    <div class="director-hero-advanced">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-chat-quote-fill"></i> Leadership Message
                    </div>
                    <h1 class="hero-title">Message from the Director</h1>
                    <p class="hero-description">
                        A Message of Hope, Resilience, and Commitment to the People of Afghanistan
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{$yearsOfService}}+</span>
                            <span class="stat-label">Years of Service</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{$provincesCovered}}+</span>
                            <span class="stat-label">Provinces Reached</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{$totalBeneficiaries}}+</span>
                            <span class="stat-label">Beneficiaries</span>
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
        <!-- Section Header -->
        <div class="section-header text-center">
            <span class="section-badge">Our Leadership</span>
            <h2 class="section-title">Director's Corner</h2>
            <p class="section-description">
                A personal message from our Executive Director about our mission, vision, and commitment to the people of Afghanistan.
            </p>
            <div class="title-decoration">
                <span></span>
                <i class="bi bi-chat-dots-fill"></i>
                <span></span>
            </div>
        </div>

        <!-- Main Content Row -->
        <div class="row g-5 mt-2" id="mainContentRow">
            <!-- Left Column - Director Profile Card -->
            <div class="col-lg-4" id="leftColumn">
                <div id="stickyCard">
                    <div class="director-profile-card-advanced">
                        <div class="profile-image-wrapper">
                            @if($leader && $leader->image)
                                <img src="{{ asset('uploads/leaders/'.$leader->image) }}" class="profile-image" alt="{{ $leader->name ?? 'Director' }}">
                            @else
                                <div class="profile-image-placeholder">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                            @endif
                            <div class="profile-overlay">
                                <div class="overlay-content">
                                    <i class="bi bi-award-fill"></i>
                                    <span>Leadership Excellence</span>
                                </div>
                            </div>
                        </div>
                        <div class="profile-info">
                            <h3 class="profile-name">{{ $leader->name ?? 'Director Name' }}</h3>
                            <p class="profile-position">{{ $leader->position ?? 'Executive Director' }}</p>
                            <div class="profile-divider"></div>
                            <p class="profile-bio">
                                {{ Str::limit($leader->biography ?? 'Dedicated to serving the people of Afghanistan with integrity and compassion for over two decades.', 150) }}
                            </p>
                        </div>
                        <div class="profile-stats">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="stat-box">
                                        <h4>{{$yearsOfService}}+</h4>
                                        <span>Years of Service</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-box">
                                        <h4>{{$provincesCovered}}+</h4>
                                        <span>Provinces</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-box">
                                        <h4>{{$totalProjects}}+</h4>
                                        <span>Projects</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-box">
                                        <h4>{{$totalStaff}}+</h4>
                                        <span>Staff Members</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($leader && $leader->email)
                        <div class="profile-contact">
                            <a href="mailto:{{ $leader->email }}" class="contact-email">
                                <i class="bi bi-envelope-fill"></i> {{ $leader->email }}
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column - Message Content -->
            <div class="col-lg-8" id="rightColumn">
                <div class="message-content-card">
                    <div class="message-header">
                        <div class="message-icon">
                            <i class="bi bi-chat-text-fill"></i>
                        </div>
                        <h2 class="message-title">{{ $message->title ?? 'A Message of Hope and Resilience' }}</h2>
                        <div class="message-divider"></div>
                    </div>
                    <div class="message-body">
                        {!! nl2br(e($message->message ?? 'Dear Friends and Supporters,<br><br>It is with great honor and humility that I share this message with you. Our commitment to the people of Afghanistan remains unwavering as we continue our mission to bring hope, development, and sustainable change to communities across the nation.<br><br>Together with our dedicated team and generous partners, we have reached millions of lives, implemented hundreds of projects, and touched hearts in every province. This journey is far from over, and with your continued support, we will achieve even greater milestones.<br><br>Thank you for standing with us. Together, we are building a brighter future for Afghanistan.')) !!}
                    </div>
                    <div class="message-footer">
                        <div class="signature">
                            <p class="signature-greeting">With gratitude and hope,</p>
                            <h4 class="signature-name">{{ $leader->name ?? 'Director Name' }}</h4>
                            <p class="signature-position">{{ $leader->position ?? 'Executive Director' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Connect Section -->
                <div class="connect-section-advanced">
                    <div class="connect-icon-wrapper">
                        <i class="bi bi-handshake-fill"></i>
                    </div>
                    <div class="connect-text-wrapper">
                        <h5>Connect With Us</h5>
                        <p>Have questions or want to collaborate? We are always ready to hear from you.</p>
                    </div>
                    <div class="connect-buttons-wrapper">
                        @if($leader && $leader->email)
                        <a href="mailto:{{ $leader->email }}" class="connect-btn email-btn">
                            <i class="bi bi-envelope-fill"></i> Email the Director
                        </a>
                        @endif
                        <a href="{{ url('/contact') }}" class="connect-btn contact-btn">
                            <i class="bi bi-send-fill"></i> Contact Form
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.director-message-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.director-hero-advanced {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.director-hero-advanced::before {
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

/* Section Header */
.section-header {
    margin-bottom: 50px;
}

.section-badge {
    display: inline-block;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.section-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
}

.section-description {
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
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

/* Director Profile Card */
.director-profile-card-advanced {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: auto;
}

.director-profile-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 45px rgba(13, 110, 253, 0.15);
}

.profile-image-wrapper {
    position: relative;
    height: 280px;
    overflow: hidden;
}

.profile-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.director-profile-card-advanced:hover .profile-image {
    transform: scale(1.03);
}

.profile-image-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-image-placeholder i {
    font-size: 5rem;
    color: white;
}

.profile-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.director-profile-card-advanced:hover .profile-overlay {
    transform: translateY(0);
}

.overlay-content {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(5px);
    padding: 6px 15px;
    border-radius: 50px;
    width: fit-content;
}

.overlay-content i {
    font-size: 0.9rem;
    color: #ffc107;
}

.overlay-content span {
    font-size: 0.8rem;
    color: white;
}

.profile-info {
    padding: 25px;
    text-align: center;
}

.profile-name {
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
}

.profile-position {
    color: #0d6efd;
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 15px;
}

.profile-divider {
    width: 50px;
    height: 2px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    margin: 15px auto;
}

.profile-bio {
    font-size: 0.85rem;
    color: #475569;
    line-height: 1.6;
}

.profile-stats {
    padding: 20px 25px;
    background: #f8fafc;
    margin: 0 20px 20px;
    border-radius: 20px;
}

.stat-box {
    text-align: center;
}

.stat-box h4 {
    font-size: 1.4rem;
    font-weight: 800;
    color: #0d6efd;
    margin-bottom: 5px;
}

.stat-box span {
    font-size: 0.7rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.profile-contact {
    padding: 0 25px 25px;
}

.contact-email {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: #f1f5f9;
    color: #0d6efd;
    padding: 12px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.contact-email:hover {
    background: #0d6efd;
    color: white;
}

/* Message Content Card */
.message-content-card {
    background: white;
    border-radius: 28px;
    padding: 40px;
    box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.08);
    margin-bottom: 30px;
    height: auto;
}

.message-header {
    text-align: center;
    margin-bottom: 30px;
}

.message-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.message-icon i {
    font-size: 2rem;
    color: #0d6efd;
}

.message-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
}

.message-divider {
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    margin: 0 auto;
    border-radius: 3px;
}

.message-body {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #334155;
    margin-bottom: 30px;
}

.message-body p {
    margin-bottom: 1.2rem;
}

.message-footer {
    border-top: 1px solid #eef2f6;
    padding-top: 25px;
}

.signature {
    text-align: right;
}

.signature-greeting {
    color: #64748b;
    margin-bottom: 8px;
}

.signature-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 3px;
}

.signature-position {
    font-size: 0.85rem;
    color: #64748b;
}

/* Connect Section */
.connect-section-advanced {
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    border-radius: 24px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    transition: all 0.3s ease;
}

.connect-section-advanced:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px -12px rgba(0, 0, 0, 0.1);
}

.connect-icon-wrapper {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.connect-icon-wrapper i {
    font-size: 1.8rem;
    color: white;
}

.connect-text-wrapper {
    flex: 1;
}

.connect-text-wrapper h5 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}

.connect-text-wrapper p {
    color: #475569;
    margin-bottom: 0;
    font-size: 0.85rem;
}

.connect-buttons-wrapper {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.connect-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.connect-btn.email-btn {
    background: #0d6efd;
    color: white;
}

.connect-btn.email-btn:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
}

.connect-btn.contact-btn {
    background: white;
    color: #0d6efd;
    border: 1px solid #0d6efd;
}

.connect-btn.contact-btn:hover {
    background: #0d6efd;
    color: white;
    transform: translateY(-2px);
}

/* Container Fix */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.row.g-5 {
    row-gap: 2rem;
}

/* Responsive Design */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-description {
        font-size: 1rem;
    }
    
    .section-title {
        font-size: 1.8rem;
    }
    
    .message-title {
        font-size: 1.5rem;
    }
    
    .message-body {
        font-size: 0.95rem;
    }
    
    #stickyCard {
        position: relative !important;
        top: 0 !important;
        width: 100% !important;
    }
}

@media (max-width: 768px) {
    .director-hero-advanced {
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
    
    .profile-image-wrapper {
        height: 280px;
    }
    
    .profile-name {
        font-size: 1.3rem;
    }
    
    .message-content-card {
        padding: 25px;
    }
    
    .message-title {
        font-size: 1.3rem;
    }
    
    .message-body {
        font-size: 0.9rem;
    }
    
    .connect-section-advanced {
        flex-direction: column;
        text-align: center;
    }
    
    .connect-buttons-wrapper {
        width: 100%;
        justify-content: center;
    }
    
    .signature {
        text-align: center;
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
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .section-badge {
        font-size: 0.7rem;
    }
    
    .profile-image-wrapper {
        height: 250px;
    }
    
    .stat-box h4 {
        font-size: 1.2rem;
    }
    
    .message-content-card {
        padding: 20px;
    }
    
    .message-title {
        font-size: 1.2rem;
    }
    
    .connect-btn {
        width: 100%;
        justify-content: center;
    }
    
    .signature-name {
        font-size: 1rem;
    }
}
</style>

<!-- Sticky Card JavaScript -->
<script>
(function() {
    'use strict';
    
    function initSticky() {
        // Only run on desktop
        if (window.innerWidth < 992) return;
        
        const stickyElement = document.getElementById('stickyCard');
        const leftColumn = document.getElementById('leftColumn');
        const rightColumn = document.getElementById('rightColumn');
        
        if (!stickyElement || !leftColumn || !rightColumn) return;
        
        // Get header height from your fixed navbar
        const header = document.getElementById('ftco-navbar');
        let headerHeight = header ? header.offsetHeight : 90;
        
        // Sticky offset from header
        const stickyTopOffset = 20;
        
        // Reset styles
        stickyElement.style.position = '';
        stickyElement.style.top = '';
        stickyElement.style.width = '';
        
        // Set initial width
        stickyElement.style.width = leftColumn.offsetWidth + 'px';
        
        // Make left column relative for absolute positioning
        leftColumn.style.position = 'relative';
        leftColumn.style.height = 'auto';
        
        function handleScroll() {
            const currentScroll = window.scrollY;
            
            // Get positions
            const leftColumnRect = leftColumn.getBoundingClientRect();
            const parentTop = leftColumn.parentElement.getBoundingClientRect().top + currentScroll;
            const rightBottom = rightColumn.getBoundingClientRect().bottom + currentScroll;
            const leftPos = leftColumn.getBoundingClientRect().left;
            
            // Calculate start position (when card should become sticky - after header)
            const startSticky = parentTop - headerHeight - stickyTopOffset;
            const endSticky = rightBottom - stickyElement.offsetHeight;
            
            if (currentScroll >= startSticky && currentScroll <= endSticky) {
                // Make card sticky below header
                if (currentScroll >= headerHeight) {
                    stickyElement.style.position = 'fixed';
                    stickyElement.style.top = headerHeight + stickyTopOffset + 'px';
                    stickyElement.style.left = leftPos + 'px';
                    stickyElement.style.width = leftColumn.offsetWidth + 'px';
                    stickyElement.style.zIndex = '999';
                } else {
                    stickyElement.style.position = 'relative';
                    stickyElement.style.top = '0';
                    stickyElement.style.left = '0';
                    stickyElement.style.width = 'auto';
                }
            } else if (currentScroll < startSticky) {
                // Above sticky zone - normal position
                stickyElement.style.position = 'relative';
                stickyElement.style.top = '0';
                stickyElement.style.left = '0';
                stickyElement.style.width = 'auto';
            } else if (currentScroll > endSticky) {
                // Below sticky zone - stay at bottom of container
                const bottomOffset = rightColumn.offsetHeight - stickyElement.offsetHeight;
                stickyElement.style.position = 'absolute';
                stickyElement.style.top = bottomOffset + 'px';
                stickyElement.style.left = '0';
                stickyElement.style.width = '100%';
            }
        }
        
        function handleResize() {
            if (window.innerWidth < 992) {
                stickyElement.style.position = '';
                stickyElement.style.top = '';
                stickyElement.style.width = '';
                stickyElement.style.left = '';
                return;
            }
            stickyElement.style.width = leftColumn.offsetWidth + 'px';
            handleScroll();
        }
        
        // Add event listeners
        window.addEventListener('scroll', handleScroll);
        window.addEventListener('resize', handleResize);
        
        // Initial call
        handleScroll();
        
        // Observe right column content changes
        const observer = new MutationObserver(function() {
            handleResize();
        });
        observer.observe(rightColumn, { childList: true, subtree: true, attributes: true });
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

@endsection