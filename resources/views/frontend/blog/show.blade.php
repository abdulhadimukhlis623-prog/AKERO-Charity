@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Blog Details Page -->
<div class="blog-details-page-advanced">
    <!-- Hero Section -->
    <div class="blog-details-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-journal-bookmark-fill"></i> {{ $blog->category ?? 'Article' }}
                    </div>
                    <h1 class="hero-title">{{ $blog->title }}</h1>
                    <div class="hero-meta">
                        <span><i class="bi bi-person-circle"></i> {{ $blog->user->name ?? 'Admin' }}</span>
                        <span><i class="bi bi-calendar3"></i> {{ $blog->published_at ? $blog->published_at->format('M d, Y') : now()->format('M d, Y') }}</span>
                        <span><i class="bi bi-clock"></i> {{ $blog->reading_time ?? 3 }} min read</span>
                        @if($blog->views ?? false)
                        <span><i class="bi bi-eye"></i> {{ number_format($blog->views) }} views</span>
                        @endif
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
                <a href="{{ route('blog.index') }}" class="back-btn-advanced">
                    <i class="bi bi-arrow-left-short"></i> Back to Blog
                </a>

                <!-- Featured Image -->
                <div class="featured-image-wrapper">
                    <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="featured-image-advanced">
                </div>

                <!-- Blog Content -->
                <div class="blog-content-advanced">
                    {!! $blog->content !!}
                </div>

                <!-- Author Bio Section -->
                <div class="author-bio-section">
                    <div class="author-avatar">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="author-info">
                        <h5>{{ $blog->user->name ?? 'Admin' }}</h5>
                        <p>{{ $blog->user->bio ?? 'Passionate about creating positive change in Afghanistan through humanitarian work and community development.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Right Column (Sticky) -->
            <div class="col-lg-4" id="rightColumn">
                <div class="blog-sidebar-advanced" id="stickyCard">
                    <!-- Share Section -->
                    <div class="sidebar-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-share-fill"></i> Share This Article
                        </h4>
                        <div class="share-buttons-advanced">
                            <a target="_blank" href="https://wa.me/?text={{ urlencode($blog->title) }}%20{{ url()->current() }}" class="share-btn-advanced whatsapp" title="Share on WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                                <span>WhatsApp</span>
                            </a>
                            <a target="_blank" href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ url()->current() }}" class="share-btn-advanced twitter" title="Share on Twitter">
                                <i class="bi bi-twitter-x"></i>
                                <span>Twitter</span>
                            </a>
                            <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" class="share-btn-advanced facebook" title="Share on Facebook">
                                <i class="bi bi-facebook"></i>
                                <span>Facebook</span>
                            </a>
                            <a target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current() }}&title={{ urlencode($blog->title) }}" class="share-btn-advanced linkedin" title="Share on LinkedIn">
                                <i class="bi bi-linkedin"></i>
                                <span>LinkedIn</span>
                            </a>
                            <button onclick="copyToClipboard('{{ url()->current() }}')" class="share-btn-advanced copy" title="Copy link">
                                <i class="bi bi-link-45deg"></i>
                                <span>Copy Link</span>
                            </button>
                        </div>
                    </div>

                    <!-- Recent Posts -->
                    @if(isset($recentPosts) && $recentPosts->count() > 0)
                    <div class="sidebar-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-clock-history"></i> Recent Posts
                        </h4>
                        <div class="recent-posts">
                            @foreach($recentPosts as $recent)
                            <a href="{{ route('blog.show', $recent->slug) }}" class="recent-post-item">
                                <div class="recent-post-image">
                                    <img src="{{ asset('storage/'.$recent->image) }}" alt="{{ $recent->title }}">
                                </div>
                                <div class="recent-post-info">
                                    <h6>{{ Str::limit($recent->title, 50) }}</h6>
                                    <span>{{ $recent->published_at->format('M d, Y') }}</span>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Categories -->
                    @if(isset($categories) && $categories->count() > 0)
                    <div class="sidebar-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-tags-fill"></i> Categories
                        </h4>
                        <div class="categories-list">
                            @foreach($categories as $category)
                            <a href="#" class="category-link">{{ $category->name }}</a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Newsletter Widget -->
                    <div class="sidebar-widget newsletter-widget">
                        <div class="newsletter-icon">
                            <i class="bi bi-envelope-paper-fill"></i>
                        </div>
                        <h4>Subscribe to Newsletter</h4>
                        <p>Get the latest stories and updates delivered to your inbox</p>
                        <form class="sidebar-newsletter-form" id="sidebarNewsletterForm">
                            <input type="email" placeholder="Your email address" required>
                            <button type="submit">Subscribe <i class="bi bi-arrow-right-short"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Posts Section -->
        @if(isset($relatedPosts) && $relatedPosts->count() > 0)
        <div class="related-posts-section">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-diagram-3-fill"></i> You May Also Like
                </span>
                <h2 class="section-title-advanced">Related Articles</h2>
                <p class="section-description-advanced">
                    Continue reading more inspiring stories and updates
                </p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-journal-bookmark-fill"></i>
                    <span></span>
                </div>
            </div>

            <div class="row g-4">
                @foreach($relatedPosts as $related)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('blog.show', $related->slug) }}" class="related-card-link">
                        <div class="related-card-advanced">
                            <div class="related-card-image">
                                <img src="{{ asset('storage/'.$related->image) }}" alt="{{ $related->title }}">
                            </div>
                            <div class="related-card-content">
                                <h5>{{ Str::limit($related->title, 55) }}</h5>
                                <div class="related-card-meta">
                                    <span><i class="bi bi-calendar3"></i> {{ $related->published_at->format('M d, Y') }}</span>
                                    <span><i class="bi bi-clock"></i> {{ $related->reading_time }} min read</span>
                                </div>
                                <div class="read-more-link">
                                    Read More <i class="bi bi-arrow-right-short"></i>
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
    Link copied to clipboard!
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.blog-details-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.blog-details-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 70px 0 100px;
    color: white;
    overflow: hidden;
}

.blog-details-hero::before {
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

/* Blog Content */
.blog-content-advanced {
    background: white;
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    font-size: 1.05rem;
    line-height: 1.8;
    color: #334155;
}

.blog-content-advanced h1,
.blog-content-advanced h2,
.blog-content-advanced h3,
.blog-content-advanced h4,
.blog-content-advanced h5,
.blog-content-advanced h6 {
    margin-top: 1.5em;
    margin-bottom: 0.5em;
    font-weight: 700;
    color: #0f172a;
}

.blog-content-advanced h1 { font-size: 2rem; }
.blog-content-advanced h2 { font-size: 1.75rem; border-left: 4px solid #0d6efd; padding-left: 15px; }
.blog-content-advanced h3 { font-size: 1.5rem; }
.blog-content-advanced h4 { font-size: 1.25rem; }

.blog-content-advanced p {
    margin-bottom: 1.2em;
}

.blog-content-advanced img {
    max-width: 100%;
    height: auto;
    border-radius: 16px;
    margin: 20px 0;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.blog-content-advanced ul,
.blog-content-advanced ol {
    margin: 1em 0;
    padding-left: 1.5em;
}

.blog-content-advanced li {
    margin: 0.5em 0;
}

.blog-content-advanced blockquote {
    background: #f8fafc;
    border-left: 4px solid #0d6efd;
    padding: 20px 30px;
    margin: 25px 0;
    border-radius: 16px;
    font-style: italic;
    color: #475569;
}

.blog-content-advanced pre {
    background: #1e293b;
    color: #e2e8f0;
    padding: 20px;
    border-radius: 16px;
    overflow-x: auto;
    margin: 20px 0;
    font-family: monospace;
    font-size: 0.9rem;
}

.blog-content-advanced code {
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 6px;
    font-family: monospace;
    font-size: 0.9em;
    color: #d63384;
}

/* Author Bio Section */
.author-bio-section {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #f8fafc;
    border-radius: 20px;
    padding: 25px;
    margin-top: 35px;
}

.author-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.author-avatar i {
    font-size: 2rem;
    color: white;
}

.author-info h5 {
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}

.author-info p {
    color: #64748b;
    font-size: 0.85rem;
    margin: 0;
    line-height: 1.5;
}

/* Sidebar - Sticky */
.blog-sidebar-advanced {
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

/* Recent Posts */
.recent-posts {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.recent-post-item {
    display: flex;
    gap: 15px;
    text-decoration: none;
    transition: all 0.3s ease;
    padding: 10px;
    border-radius: 12px;
}

.recent-post-item:hover {
    background: #f8fafc;
    transform: translateX(5px);
}

.recent-post-image {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
}

.recent-post-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.recent-post-info h6 {
    font-size: 0.85rem;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 5px;
    line-height: 1.4;
}

.recent-post-info span {
    font-size: 0.7rem;
    color: #94a3b8;
}

/* Categories */
.categories-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.category-link {
    background: #f1f5f9;
    color: #475569;
    padding: 6px 16px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.75rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.category-link:hover {
    background: #0d6efd;
    color: white;
    transform: translateY(-2px);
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

/* Related Posts Section */
.related-posts-section {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid #eef2f6;
}

.section-header-advanced {
    margin-bottom: 40px;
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
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
}

.section-description-advanced {
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
    font-size: 0.9rem;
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

/* Related Cards */
.related-card-link {
    text-decoration: none;
    display: block;
    height: 100%;
}

.related-card-advanced {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    height: 100%;
}

.related-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 35px rgba(13, 110, 253, 0.12);
}

.related-card-image {
    height: 160px;
    overflow: hidden;
}

.related-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.related-card-advanced:hover .related-card-image img {
    transform: scale(1.05);
}

.related-card-content {
    padding: 18px;
}

.related-card-content h5 {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
    line-height: 1.4;
}

.related-card-meta {
    display: flex;
    gap: 15px;
    font-size: 0.7rem;
    color: #64748b;
    margin-bottom: 12px;
}

.related-card-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.read-more-link {
    font-size: 0.75rem;
    color: #0d6efd;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    transition: all 0.3s ease;
}

.related-card-advanced:hover .read-more-link i {
    transform: translateX(3px);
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
    
    .blog-content-advanced {
        padding: 30px;
    }
}

@media (max-width: 768px) {
    .blog-details-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-meta {
        gap: 15px;
        font-size: 0.75rem;
    }
    
    .blog-content-advanced {
        padding: 20px;
        font-size: 0.95rem;
    }
    
    .blog-content-advanced h2 {
        font-size: 1.4rem;
    }
    
    .author-bio-section {
        flex-direction: column;
        text-align: center;
    }
    
    .section-title-advanced {
        font-size: 1.5rem;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 1.5rem;
    }
    
    .hero-badge {
        font-size: 0.7rem;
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
    
    .related-card-content h5 {
        font-size: 0.9rem;
    }
}
</style>

<!-- Sticky Sidebar JavaScript - Same as job show page -->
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
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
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
        alert('Thank you for subscribing! You will receive updates from us.');
        this.querySelector('input').value = '';
    }
});
</script>

@endsection