@extends('frontend.master')

@section('home')

<div class="blog-details-page">

<div class="container py-5">

<!-- BACK BUTTON -->
<a href="{{ route('blog.index') }}" class="back-btn">
    <i class="bi bi-arrow-left-short"></i>
    Back to Blog
</a>

<!-- BLOG HEADER -->
<div class="blog-header text-center">
    <span class="ellipse-title">{{ $blog->category ?? 'Article' }}</span>
    <h1 class="blog-title display-4 fw-bold mt-3">{{ $blog->title }}</h1>
    <div class="title-divider mx-auto"></div>
</div>

<!-- BLOG IMAGE -->
<!-- BLOG IMAGE -->
<div class="blog-image-wrapper">
    <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}">
</div>

<!-- META + SHARE SECTION -->
<div class="blog-meta-wrapper">
    <div class="blog-meta">
        <div class="meta-left">
            <span class="meta-item">
                <i class="bi bi-person-circle"></i>
                {{ $blog->user->name ?? 'Admin' }}
            </span>
            <span class="meta-item">
                <i class="bi bi-calendar3"></i>
                {{ $blog->published_at ? $blog->published_at->format('M d, Y') : now()->format('M d, Y') }}
            </span>
            <span class="meta-item">
                <i class="bi bi-clock"></i>
                {{ $blog->reading_time ?? 3 }} min read
            </span>
            @if($blog->views ?? false)
            <span class="meta-item">
                <i class="bi bi-eye"></i>
                {{ number_format($blog->views) }} views
            </span>
            @endif
        </div>

        <div class="meta-right">
            <span class="share-text">Share this article</span>
            <div class="share-icons">
                <a target="_blank" href="https://wa.me/?text={{ urlencode($blog->title) }}%20{{ url()->current() }}" class="share-icon whatsapp" title="Share on WhatsApp">
                    <i class="bi bi-whatsapp"></i>
                </a>
                <a target="_blank" href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ url()->current() }}" class="share-icon twitter" title="Share on Twitter">
                    <i class="bi bi-twitter-x"></i>
                </a>
                <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" class="share-icon facebook" title="Share on Facebook">
                    <i class="bi bi-facebook"></i>
                </a>
                <a target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current() }}&title={{ urlencode($blog->title) }}" class="share-icon linkedin" title="Share on LinkedIn">
                    <i class="bi bi-linkedin"></i>
                </a>
                <button onclick="copyToClipboard('{{ url()->current() }}')" class="share-icon copy" title="Copy link">
                    <i class="bi bi-link-45deg"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- BLOG CONTENT -->
<div class="blog-content-wrapper">
    <div class="blog-content">
        {!! $blog->content !!}
    </div>
</div>

<!-- COPY NOTIFICATION -->
<div id="copyNotification" class="copy-notification">
    <i class="bi bi-check-circle-fill"></i>
    Link copied to clipboard!
</div>

</div>
</div>

<style>
/* ===== GLOBAL STYLES ===== */
.blog-details-page {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    min-height: 100vh;
}

/* ===== BACK BUTTON ===== */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
    margin-bottom: 30px;
    transition: all 0.3s ease;
    background: white;
    padding: 8px 20px;
    border-radius: 50px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.back-btn i {
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.back-btn:hover {
    color: #0a58ca;
    transform: translateX(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.back-btn:hover i {
    transform: translateX(-3px);
}

/* ===== ELLIPSE TITLE ===== */
.ellipse-title {
    display: inline-block;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 6px 20px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 1px;
}

/* ===== BLOG HEADER ===== */
.blog-header {
    margin-bottom: 40px;
}

.blog-title {
    background: linear-gradient(135deg, #1e2a3a, #0d6efd);
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
    margin-bottom: 20px;
    line-height: 1.3;
}

.title-divider {
    width: 80px;
    height: 3px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    margin: 0 auto;
    border-radius: 3px;
}

/* ===== BLOG IMAGE ===== */
/* ===== BLOG IMAGE ===== */
.blog-image-wrapper {
    margin: 30px 0;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    background: #f8f9fa;
    text-align: center;
}

.blog-image-wrapper img {
    width: 100%;
    height: auto;
    max-height: none;
    object-fit: contain;
    display: block;
    transition: transform 0.5s ease;
}

.blog-image-wrapper:hover img {
    transform: scale(1.02);
}

/* ===== META SECTION ===== */
.blog-meta-wrapper {
    background: white;
    border-radius: 20px;
    padding: 20px 25px;
    margin: 30px 0;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.blog-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.meta-left {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.meta-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #6c757d;
    font-size: 0.9rem;
}

.meta-item i {
    font-size: 1rem;
    color: #0d6efd;
}

.meta-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.share-text {
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 500;
}

.share-icons {
    display: flex;
    gap: 10px;
}

.share-icon {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.share-icon.whatsapp {
    background: #25D366;
}

.share-icon.twitter {
    background: #000000;
}

.share-icon.facebook {
    background: #1877F2;
}

.share-icon.linkedin {
    background: #0077B5;
}

.share-icon.copy {
    background: #6c757d;
    cursor: pointer;
    border: none;
}

.share-icon:hover {
    transform: translateY(-3px);
    filter: brightness(1.1);
}

/* ===== BLOG CONTENT ===== */
.blog-content-wrapper {
    background: white;
    border-radius: 28px;
    padding: 40px;
    margin-top: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.blog-content {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #2c3e50;
}

/* Blog Content Typography */
.blog-content h1,
.blog-content h2,
.blog-content h3,
.blog-content h4,
.blog-content h5,
.blog-content h6 {
    margin-top: 1.5em;
    margin-bottom: 0.5em;
    font-weight: 700;
    color: #1e2a3a;
}

.blog-content h1 { font-size: 2rem; }
.blog-content h2 { font-size: 1.75rem; border-left: 4px solid #0d6efd; padding-left: 15px; }
.blog-content h3 { font-size: 1.5rem; }
.blog-content h4 { font-size: 1.25rem; }

.blog-content p {
    margin-bottom: 1.2em;
}

.blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 16px;
    margin: 20px 0;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.blog-content ul,
.blog-content ol {
    margin: 1em 0;
    padding-left: 1.5em;
}

.blog-content li {
    margin: 0.5em 0;
}

.blog-content blockquote {
    background: #f8f9fa;
    border-left: 4px solid #0d6efd;
    padding: 20px 30px;
    margin: 25px 0;
    border-radius: 16px;
    font-style: italic;
    color: #4a5568;
}

.blog-content blockquote p {
    margin-bottom: 0;
}

.blog-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

.blog-content th,
.blog-content td {
    border: 1px solid #dee2e6;
    padding: 12px;
    text-align: left;
}

.blog-content th {
    background: #f8f9fa;
    font-weight: 600;
}

.blog-content pre {
    background: #1e2a3a;
    color: #e9ecef;
    padding: 20px;
    border-radius: 16px;
    overflow-x: auto;
    margin: 20px 0;
}

.blog-content code {
    background: #f8f9fa;
    padding: 2px 8px;
    border-radius: 6px;
    font-family: monospace;
    font-size: 0.9em;
    color: #d63384;
}

/* ===== COPY NOTIFICATION ===== */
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
    .blog-content-wrapper {
        padding: 30px;
    }
    
    .blog-title {
        font-size: 2rem;
    }
}
@media (max-width: 768px) {
    .blog-image-wrapper img {
        max-height: none;
        width: 100%;
        height: auto;
    }
}
@media (max-width: 768px) {
    .blog-details-page .container {
        padding: 30px 20px;
    }
    
    .blog-title {
        font-size: 1.8rem;
    }
    
    .blog-meta {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .meta-left {
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .meta-right {
        flex-wrap: wrap;
    }
    
    .blog-content-wrapper {
        padding: 25px;
    }
    
    .blog-content {
        font-size: 1rem;
    }
    
    .blog-content h2 {
        font-size: 1.5rem;
    }
    
    .blog-content h3 {
        font-size: 1.3rem;
    }
}

@media (max-width: 576px) {
    .back-btn {
        padding: 6px 16px;
        font-size: 0.85rem;
    }
    
    .ellipse-title {
        font-size: 0.75rem;
        padding: 4px 14px;
    }
    
    .blog-title {
        font-size: 1.5rem;
    }
    
    .blog-meta-wrapper {
        padding: 15px 20px;
    }
    
    .meta-item {
        font-size: 0.8rem;
    }
    
    .share-text {
        font-size: 0.8rem;
    }
    
    .share-icon {
        width: 32px;
        height: 32px;
        font-size: 0.9rem;
    }
    
    .blog-content-wrapper {
        padding: 20px;
    }
    
    .blog-content {
        font-size: 0.95rem;
    }
    
    .blog-content blockquote {
        padding: 15px 20px;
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

.blog-header,
.blog-image-wrapper,
.blog-meta-wrapper,
.blog-content-wrapper {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}

.blog-header { animation-delay: 0.05s; }
.blog-image-wrapper { animation-delay: 0.1s; }
.blog-meta-wrapper { animation-delay: 0.15s; }
.blog-content-wrapper { animation-delay: 0.2s; }
</style>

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
</script>

@endsection