@extends('frontend.master')

@section('home')

<section class="gallery-section py-5">
    <div class="container">

        {{-- Header --}}
        <div class="row mb-5">
            <div class="col text-center">
                <span class="ellipse-title">Memories & Moments</span>
                <h2 class="gallery-title display-4 fw-bold mt-3">Our Gallery</h2>
                <div class="title-divider mx-auto"></div>
                <p class="gallery-subtitle lead text-muted col-md-7 mx-auto mt-3">
                    Explore all our projects and events through captivating moments captured in time
                </p>
            </div>
        </div>

        {{-- Gallery Grid --}}
        <div class="row g-4">
            @forelse($galleries as $gallery)
                @foreach($gallery->images as $index => $image)
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <div class="gallery-card" data-bs-toggle="modal" data-bs-target="#imageModal{{ $gallery->id }}_{{ $index }}">
                        {{-- Image --}}
                        <div class="gallery-image">
                            <img src="{{ asset($image) }}" alt="Gallery Image">
                            <div class="image-shimmer"></div>
                        </div>

                        {{-- Overlay --}}
                        <div class="gallery-overlay">
                            <div class="overlay-content">
                                <i class="bi bi-search-plus"></i>
                                <h6>{{ $gallery->project->title ?? 'No Project' }}</h6>
                                <small>{{ $gallery->category->name ?? 'No Category' }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal for Lightbox --}}
                <div class="modal fade" id="imageModal{{ $gallery->id }}_{{ $index }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content image-modal-content">
                            <div class="modal-header border-0 pb-0">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset($image) }}" alt="Gallery Image" class="modal-image">
                                <div class="modal-info mt-3">
                                    <h5>{{ $gallery->project->title ?? 'No Project' }}</h5>
                                    <p class="text-muted">{{ $gallery->category->name ?? 'No Category' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @empty
            <div class="col-12">
                <div class="empty-gallery text-center py-5">
                    <i class="bi bi-images"></i>
                    <h4>No images found</h4>
                    <p>Check back later for new gallery updates</p>
                </div>
            </div>
            @endforelse
        </div>

    </div>
</section>
<style>
/* ===== GALLERY SECTION ===== */
.gallery-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    min-height: 100vh;
    padding: 80px 0;
    overflow-x: hidden;
}

/* ===== ELLIPSE TITLE ===== */
.ellipse-title {
    display: inline-block;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 8px 24px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    letter-spacing: 1px;
}

/* ===== TITLE DIVIDER ===== */
.title-divider {
    width: 80px;
    height: 3px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    margin: 20px auto 0;
    border-radius: 3px;
}

/* ===== GALLERY TITLE ===== */
.gallery-title {
    background: linear-gradient(135deg, #1e2a3a, #0d6efd);
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
    font-weight: 800;
    font-size: 2.5rem;
}

.gallery-subtitle {
    color: #6c757d;
    font-size: 1.1rem;
}

/* ===== GALLERY CARD ===== */
.gallery-card {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    background: white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    height: 100%;
}

.gallery-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15);
}

/* Gallery Image - FULL COVER RESPONSIVE */
.gallery-image {
    position: relative;
    width: 100%;
    overflow: hidden;
    background: #1e2a3a;
}

/* Responsive Image Heights - Perfect for all devices */
.gallery-image {
    height: 280px;
}

/* Desktop Large (1200px - 1400px) */
@media (min-width: 1200px) and (max-width: 1399px) {
    .gallery-image {
        height: 260px;
    }
}

/* Desktop (992px - 1199px) */
@media (min-width: 992px) and (max-width: 1199px) {
    .gallery-image {
        height: 240px;
    }
}

/* Tablet Landscape (768px - 991px) */
@media (min-width: 768px) and (max-width: 991px) {
    .gallery-image {
        height: 220px;
    }
}

/* Tablet Portrait (576px - 767px) */
@media (min-width: 576px) and (max-width: 767px) {
    .gallery-image {
        height: 200px;
    }
}

/* Mobile Large (425px - 575px) */
@media (min-width: 425px) and (max-width: 575px) {
    .gallery-image {
        height: 280px;
    }
}

/* Mobile Medium (375px - 424px) */
@media (min-width: 375px) and (max-width: 424px) {
    .gallery-image {
        height: 260px;
    }
}

/* Mobile Small (320px - 374px) */
@media (min-width: 320px) and (max-width: 374px) {
    .gallery-image {
        height: 220px;
    }
}

/* Extra Small (below 320px) */
@media (max-width: 319px) {
    .gallery-image {
        height: 180px;
    }
}

/* Image styling - FULL COVER */
.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.5s ease;
}

.gallery-card:hover .gallery-image img {
    transform: scale(1.08);
}

/* Image Shimmer Effect */
.image-shimmer {
    position: absolute;
    top: 0;
    left: -100%;
    width: 50%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
    pointer-events: none;
    z-index: 2;
}

.gallery-card:hover .image-shimmer {
    left: 100%;
}

/* Gallery Overlay */
.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.6), transparent);
    padding: 20px 15px 15px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
    z-index: 3;
}

.gallery-card:hover .gallery-overlay {
    transform: translateY(0);
}

.overlay-content {
    color: white;
    text-align: center;
}

.overlay-content i {
    font-size: 1.5rem;
    margin-bottom: 8px;
    display: block;
    color: #ffc107;
}

.overlay-content h6 {
    margin-bottom: 5px;
    font-weight: 700;
    font-size: 0.95rem;
    color: white;
}

.overlay-content small {
    font-size: 0.75rem;
    opacity: 0.85;
    color: #e9ecef;
}

/* ===== MODAL / LIGHTBOX ===== */
.image-modal-content {
    background: rgba(0, 0, 0, 0.95);
    border: none;
    border-radius: 24px;
}

.modal-header {
    border-bottom: none;
    padding: 15px 20px 0;
}

.modal-header .btn-close {
    background-color: white;
    opacity: 0.8;
    transition: opacity 0.3s;
}

.modal-header .btn-close:hover {
    opacity: 1;
}

.modal-body {
    padding: 20px 30px 30px;
}

.modal-image {
    max-width: 100%;
    max-height: 80vh;
    object-fit: contain;
    border-radius: 16px;
}

.modal-info h5 {
    color: white;
    font-weight: 700;
    margin-bottom: 5px;
}

.modal-info p {
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 0;
}

/* ===== EMPTY STATE ===== */
.empty-gallery {
    background: white;
    border-radius: 24px;
    padding: 60px 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    text-align: center;
}

.empty-gallery i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-gallery h4 {
    color: #6c757d;
    margin-bottom: 10px;
    font-weight: 600;
}

.empty-gallery p {
    color: #adb5bd;
    margin-bottom: 0;
}

/* ===== RESPONSIVE GRID ===== */
/* 4 columns on large screens */
@media (min-width: 1400px) {
    .gallery-section .row > [class*="col-"] {
        flex: 0 0 auto;
        width: 25%;
    }
}

/* 3 columns on desktop */
@media (min-width: 992px) and (max-width: 1399px) {
    .gallery-section .row > [class*="col-"] {
        flex: 0 0 auto;
        width: 33.333%;
    }
}

/* 2 columns on tablet */
@media (min-width: 576px) and (max-width: 991px) {
    .gallery-section .row > [class*="col-"] {
        flex: 0 0 auto;
        width: 50%;
    }
}

/* 1 column on mobile */
@media (max-width: 575px) {
    .gallery-section .row > [class*="col-"] {
        flex: 0 0 auto;
        width: 100%;
    }
}

/* ===== RESPONSIVE TYPOGRAPHY ===== */
@media (max-width: 1200px) {
    .gallery-title {
        font-size: 2.2rem;
    }
}

@media (max-width: 992px) {
    .gallery-section {
        padding: 60px 0;
    }
    
    .gallery-title {
        font-size: 2rem;
    }
    
    .gallery-subtitle {
        font-size: 1rem;
    }
}

@media (max-width: 768px) {
    .gallery-section {
        padding: 50px 0;
    }
    
    .gallery-title {
        font-size: 1.8rem;
    }
    
    .ellipse-title {
        font-size: 0.85rem;
        padding: 6px 20px;
    }
    
    .title-divider {
        width: 60px;
    }
}

@media (max-width: 576px) {
    .gallery-section {
        padding: 40px 0;
    }
    
    .gallery-title {
        font-size: 1.5rem;
    }
    
    .ellipse-title {
        font-size: 0.75rem;
        padding: 5px 16px;
    }
    
    .title-divider {
        width: 50px;
        margin: 15px auto 0;
    }
    
    .gallery-overlay {
        padding: 15px 12px 12px;
    }
    
    .overlay-content i {
        font-size: 1.2rem;
    }
    
    .overlay-content h6 {
        font-size: 0.85rem;
    }
    
    .overlay-content small {
        font-size: 0.7rem;
    }
    
    .modal-body {
        padding: 15px 20px 20px;
    }
    
    .modal-image {
        max-height: 60vh;
    }
}

@media (max-width: 375px) {
    .gallery-title {
        font-size: 1.3rem;
    }
    
    .ellipse-title {
        font-size: 0.7rem;
        padding: 4px 12px;
    }
    
    .overlay-content h6 {
        font-size: 0.75rem;
    }
    
    .overlay-content small {
        font-size: 0.65rem;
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

.gallery-card {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}

/* Staggered animations */
.gallery-card:nth-child(1) { animation-delay: 0.05s; }
.gallery-card:nth-child(2) { animation-delay: 0.1s; }
.gallery-card:nth-child(3) { animation-delay: 0.15s; }
.gallery-card:nth-child(4) { animation-delay: 0.2s; }
.gallery-card:nth-child(5) { animation-delay: 0.25s; }
.gallery-card:nth-child(6) { animation-delay: 0.3s; }
.gallery-card:nth-child(7) { animation-delay: 0.35s; }
.gallery-card:nth-child(8) { animation-delay: 0.4s; }
.gallery-card:nth-child(9) { animation-delay: 0.45s; }
.gallery-card:nth-child(10) { animation-delay: 0.5s; }
.gallery-card:nth-child(11) { animation-delay: 0.55s; }
.gallery-card:nth-child(12) { animation-delay: 0.6s; }

/* ===== SMOOTH SCROLLING ===== */
html {
    scroll-behavior: smooth;
}

/* ===== UTILITY CLASSES ===== */
.text-center {
    text-align: center;
}

.mx-auto {
    margin-left: auto;
    margin-right: auto;
}

.mb-5 {
    margin-bottom: 3rem;
}

.mt-3 {
    margin-top: 1rem;
}

.mt-4 {
    margin-top: 1.5rem;
}

.py-5 {
    padding-top: 3rem;
    padding-bottom: 3rem;
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Bootstrap JS Bundle with Popper (for Modal) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection