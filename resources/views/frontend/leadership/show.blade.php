@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Leadership Profile Page -->
<div class="leadership-profile-advanced">
    <!-- Hero Section -->
    <div class="profile-hero-advanced">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-person-badge-fill"></i> {{ $leader->group->name }}
                    </div>
                    <h1 class="hero-title">{{ $leader->name }}</h1>
                    <p class="hero-description">
                        {{ $leader->position }}
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $leader->group->leaders->count() }}</span>
                            <span class="stat-label">Team Members</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $leader->group->name }}</span>
                            <span class="stat-label">Department</span>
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
            <span class="section-badge">
                <i class="bi bi-person-vcard-fill"></i> Profile
            </span>
            <h2 class="section-title">Leader's Profile</h2>
            <p class="section-description">
                Detailed information about {{ $leader->name }}'s background, expertise, and contributions
            </p>
            <div class="title-decoration">
                <span></span>
                <i class="bi bi-person-bounding-box"></i>
                <span></span>
            </div>
        </div>

        <!-- Profile Content Row -->
        <div class="row g-5 mt-2" id="profileMainRow">
            <!-- Left Column - Profile Card (Sticky) -->
            <div class="col-lg-4" id="profileLeftColumn">
                <div id="profileStickyCard">
                    <div class="profile-card-advanced">
                        <div class="profile-image-wrapper-advanced">
                            @if($leader->image)
                                <img src="{{ asset('uploads/leaders/'.$leader->image) }}" alt="{{ $leader->name }}" class="profile-image-advanced">
                            @else
                                <div class="profile-image-placeholder-advanced">
                                    <i class="bi bi-person-circle"></i>
                                    <span>{{ substr($leader->name, 0, 2) }}</span>
                                </div>
                            @endif
                            <div class="profile-overlay-advanced">
                                <div class="overlay-content-advanced">
                                    <i class="bi bi-award-fill"></i>
                                    <span>{{ $leader->position }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="profile-info-advanced">
                            <h3 class="profile-name-advanced">{{ $leader->name }}</h3>
                            <p class="profile-position-advanced">{{ $leader->position }}</p>
                            <div class="profile-divider-advanced"></div>
                        </div>
                        <div class="profile-contact-advanced">
                            @if($leader->email)
                            <div class="contact-item-advanced">
                                <i class="bi bi-envelope-fill"></i>
                                <a href="mailto:{{ $leader->email }}">{{ $leader->email }}</a>
                            </div>
                            @endif
                            @if($leader->phone)
                            <div class="contact-item-advanced">
                                <i class="bi bi-telephone-fill"></i>
                                <a href="tel:{{ $leader->phone }}">{{ $leader->phone }}</a>
                            </div>
                            @endif
                            @if($leader->linkedin)
                            <div class="contact-item-advanced">
                                <i class="bi bi-linkedin"></i>
                                <a href="{{ $leader->linkedin }}" target="_blank">LinkedIn Profile</a>
                            </div>
                            @endif
                        </div>
                        <div class="profile-stats-advanced">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="stat-box-advanced">
                                        <h4>{{ $leader->group->leaders->count() }}</h4>
                                        <span>Team Members</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-box-advanced">
                                        <h4>{{ $leader->group->name }}</h4>
                                        <span>Department</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('leadership.index') }}" class="btn-back-advanced">
                            <i class="bi bi-arrow-left"></i>
                            Back to Leadership
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column - Biography -->
            <div class="col-lg-8" id="profileRightColumn">
                <div class="bio-card-advanced">
                    <div class="bio-header-advanced">
                        <div class="bio-icon">
                            <i class="bi bi-journal-bookmark-fill"></i>
                        </div>
                        <h4>Biography</h4>
                    </div>
                    <div class="bio-content-advanced">
                        <div class="bio-text-advanced">
                            {!! nl2br(e($leader->biography ?? 'No biography information available for this leader.')) !!}
                        </div>
                    </div>
                    @if($leader->quote)
                    <div class="bio-quote-advanced">
                        <i class="bi bi-quote"></i>
                        <p>{{ $leader->quote }}</p>
                    </div>
                    @endif
                </div>

                <!-- Additional Info Section (if needed) -->
                @if($leader->education || $leader->experience)
                <div class="additional-info-advanced">
                    <div class="row g-4">
                        @if($leader->education)
                        <div class="col-md-6">
                            <div class="info-card-advanced">
                                <div class="info-icon">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <h5>Education</h5>
                                <p>{{ $leader->education }}</p>
                            </div>
                        </div>
                        @endif
                        @if($leader->experience)
                        <div class="col-md-6">
                            <div class="info-card-advanced">
                                <div class="info-icon">
                                    <i class="bi bi-briefcase-fill"></i>
                                </div>
                                <h5>Experience</h5>
                                <p>{{ $leader->experience }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.leadership-profile-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.profile-hero-advanced {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.profile-hero-advanced::before {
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

/* Container */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Section Header */
.section-header {
    margin-bottom: 50px;
}

.section-badge {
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

/* Profile Card */
.profile-card-advanced {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: auto;
}

.profile-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 45px rgba(13, 110, 253, 0.15);
}

.profile-image-wrapper-advanced {
    position: relative;
    height: 320px;
    overflow: hidden;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
}

.profile-image-advanced {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.profile-card-advanced:hover .profile-image-advanced {
    transform: scale(1.03);
}

.profile-image-placeholder-advanced {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
}

.profile-image-placeholder-advanced i {
    font-size: 5rem;
    margin-bottom: 10px;
}

.profile-image-placeholder-advanced span {
    font-size: 2rem;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.2);
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}

.profile-overlay-advanced {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
}

.overlay-content-advanced {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(5px);
    padding: 6px 15px;
    border-radius: 50px;
    width: fit-content;
}

.overlay-content-advanced i {
    font-size: 0.9rem;
    color: #ffc107;
}

.overlay-content-advanced span {
    font-size: 0.8rem;
    color: white;
}

.profile-info-advanced {
    padding: 25px;
    text-align: center;
}

.profile-name-advanced {
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
}

.profile-position-advanced {
    color: #0d6efd;
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 15px;
}

.profile-divider-advanced {
    width: 50px;
    height: 2px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    margin: 0 auto;
}

.profile-contact-advanced {
    padding: 0 25px 20px;
}

.contact-item-advanced {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #eef2f6;
}

.contact-item-advanced:last-child {
    border-bottom: none;
}

.contact-item-advanced i {
    width: 24px;
    color: #0d6efd;
    font-size: 1rem;
}

.contact-item-advanced a {
    color: #475569;
    text-decoration: none;
    font-size: 0.85rem;
    transition: color 0.3s ease;
}

.contact-item-advanced a:hover {
    color: #0d6efd;
}

.profile-stats-advanced {
    padding: 20px 25px;
    background: #f8fafc;
    margin: 0 20px 20px;
    border-radius: 20px;
}

.stat-box-advanced {
    text-align: center;
}

.stat-box-advanced h4 {
    font-size: 1.4rem;
    font-weight: 800;
    color: #0d6efd;
    margin-bottom: 5px;
}

.stat-box-advanced span {
    font-size: 0.7rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-back-advanced {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #f1f5f9;
    color: #0d6efd;
    padding: 12px;
    margin: 0 20px 25px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-back-advanced:hover {
    background: #0d6efd;
    color: white;
}

/* Bio Card */
.bio-card-advanced {
    background: white;
    border-radius: 28px;
    padding: 35px;
    box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.08);
    margin-bottom: 30px;
}

.bio-header-advanced {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #eef2f6;
}

.bio-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bio-icon i {
    font-size: 1.5rem;
    color: #0d6efd;
}

.bio-header-advanced h4 {
    font-size: 1.3rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.bio-text-advanced {
    font-size: 1rem;
    line-height: 1.8;
    color: #334155;
}

.bio-text-advanced p {
    margin-bottom: 1rem;
}

.bio-quote-advanced {
    margin-top: 25px;
    padding: 20px;
    background: #f8fafc;
    border-radius: 20px;
    display: flex;
    gap: 15px;
    align-items: flex-start;
}

.bio-quote-advanced i {
    font-size: 2rem;
    color: #0d6efd;
    opacity: 0.5;
}

.bio-quote-advanced p {
    font-size: 0.95rem;
    font-style: italic;
    color: #475569;
    margin: 0;
    line-height: 1.6;
}

/* Additional Info */
.additional-info-advanced {
    margin-top: 30px;
}

.info-card-advanced {
    background: white;
    border-radius: 20px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    height: 100%;
}

.info-card-advanced:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(13, 110, 253, 0.1);
}

.info-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.info-icon i {
    font-size: 1.5rem;
    color: #0d6efd;
}

.info-card-advanced h5 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
}

.info-card-advanced p {
    font-size: 0.85rem;
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

/* Responsive */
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
    
    .profile-image-wrapper-advanced {
        height: 280px;
    }
    
    #profileStickyCard {
        position: relative !important;
        top: 0 !important;
        width: 100% !important;
    }
}

@media (max-width: 768px) {
    .profile-hero-advanced {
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
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .profile-image-wrapper-advanced {
        height: 260px;
    }
    
    .profile-name-advanced {
        font-size: 1.3rem;
    }
    
    .bio-card-advanced {
        padding: 25px;
    }
    
    .bio-text-advanced {
        font-size: 0.9rem;
    }
    
    .bio-quote-advanced p {
        font-size: 0.85rem;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
        padding: 5px 14px;
    }
    
    .hero-title {
        font-size: 1.4rem;
    }
    
    .section-badge {
        font-size: 0.7rem;
    }
    
    .section-title {
        font-size: 1.3rem;
    }
    
    .profile-image-wrapper-advanced {
        height: 240px;
    }
    
    .profile-image-placeholder-advanced i {
        font-size: 3.5rem;
    }
    
    .profile-image-placeholder-advanced span {
        width: 55px;
        height: 55px;
        font-size: 1.5rem;
    }
    
    .bio-card-advanced {
        padding: 20px;
    }
    
    .bio-header-advanced h4 {
        font-size: 1.1rem;
    }
    
    .bio-quote-advanced {
        flex-direction: column;
        text-align: center;
    }
    
    .btn-back-advanced {
        margin: 0 15px 20px;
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
        
        const stickyElement = document.getElementById('profileStickyCard');
        const leftColumn = document.getElementById('profileLeftColumn');
        const rightColumn = document.getElementById('profileRightColumn');
        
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