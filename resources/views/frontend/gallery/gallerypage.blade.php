@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Gallery Page -->
<div class="gallery-page-advanced">
    <!-- Hero Section -->
    <div class="gallery-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-images"></i> Memories & Moments
                    </div>
                    <h1 class="hero-title">Our Gallery</h1>
                    <p class="hero-description">
                        Explore all our projects and events through captivating moments captured in time.
                        Witness the impact of our work across Afghanistan.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $galleries->sum(function($g) { return count($g->images ?? []); }) }}</span>
                            <span class="stat-label">Photos Captured</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $galleries->count() }}</span>
                            <span class="stat-label">Albums</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $galleries->pluck('project')->filter()->count() }}</span>
                            <span class="stat-label">Projects Featured</span>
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
        <div class="section-header-advanced text-center">
            <span class="section-badge-advanced">
                <i class="bi bi-grid-3x3-gap-fill"></i> Photo Gallery
            </span>
            <h2 class="section-title-advanced">Captured Moments</h2>
            <p class="section-description-advanced">
                Browse through our collection of photos showcasing our work, events, and impact
            </p>
            <div class="title-decoration">
                <span></span>
                <i class="bi bi-camera-fill"></i>
                <span></span>
            </div>
        </div>

        <!-- Gallery Grid - FIXED ROW SPACING -->
        <div class="gallery-grid">
            <div class="row gallery-row">
                @forelse($galleries as $galleryIndex => $gallery)
                    @foreach($gallery->images as $imageIndex => $image)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 gallery-item-col">
                        <div class="gallery-card-advanced" data-gallery="{{ $galleryIndex }}" data-image="{{ $imageIndex }}" data-bs-toggle="modal" data-bs-target="#imageModal">
                            <div class="card-image-wrapper">
                                <img src="{{ asset($image) }}" alt="Gallery Image" class="gallery-image-advanced">
                                <div class="image-overlay-advanced">
                                    <div class="overlay-content-advanced">
                                        <i class="bi bi-eye-fill"></i>
                                        <span>View Image</span>
                                    </div>
                                </div>
                                <div class="image-caption">
                                    <span class="caption-project">{{ $gallery->project->title ?? 'No Project' }}</span>
                                    <span class="caption-category">{{ $gallery->category->name ?? 'General' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @empty
                <div class="col-12">
                    <div class="empty-state-advanced">
                        <i class="bi bi-images"></i>
                        <h5>No images found</h5>
                        <p>Check back later for new gallery updates</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content image-modal-content-advanced">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" alt="Gallery Image" class="modal-image-advanced" id="modalImage">
                <div class="modal-info-advanced mt-3">
                    <h5 id="modalProject">Project Name</h5>
                    <p id="modalCategory" class="text-muted">Category</p>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="modal-nav-btn prev-btn" id="prevImage">
                    <i class="bi bi-chevron-left"></i> Previous
                </button>
                <button type="button" class="modal-nav-btn next-btn" id="nextImage">
                    Next <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.gallery-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.gallery-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.gallery-hero::before {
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
.section-header-advanced {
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

/* Gallery Grid - FIXED ROW SPACING */
.gallery-grid {
    width: 100%;
}

/* CRITICAL FIX: Proper row spacing between gallery cards */
.gallery-row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -12px;
}

.gallery-item-col {
    padding: 0 12px;
    margin-bottom: 24px;
}

/* Gallery Card */
.gallery-card-advanced {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    background: white;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    height: 100%;
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}

.gallery-card-advanced:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(13, 110, 253, 0.12);
}

/* Staggered animations */
.gallery-card-advanced:nth-child(1) { animation-delay: 0.05s; }
.gallery-card-advanced:nth-child(2) { animation-delay: 0.1s; }
.gallery-card-advanced:nth-child(3) { animation-delay: 0.15s; }
.gallery-card-advanced:nth-child(4) { animation-delay: 0.2s; }
.gallery-card-advanced:nth-child(5) { animation-delay: 0.25s; }
.gallery-card-advanced:nth-child(6) { animation-delay: 0.3s; }
.gallery-card-advanced:nth-child(7) { animation-delay: 0.35s; }
.gallery-card-advanced:nth-child(8) { animation-delay: 0.4s; }
.gallery-card-advanced:nth-child(9) { animation-delay: 0.45s; }
.gallery-card-advanced:nth-child(10) { animation-delay: 0.5s; }
.gallery-card-advanced:nth-child(11) { animation-delay: 0.55s; }
.gallery-card-advanced:nth-child(12) { animation-delay: 0.6s; }

.card-image-wrapper {
    position: relative;
    overflow: hidden;
    height: 260px;
}

.gallery-image-advanced {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.gallery-card-advanced:hover .gallery-image-advanced {
    transform: scale(1.08);
}

/* Hover Overlay */
.image-overlay-advanced {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.85), rgba(10, 88, 202, 0.9));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-card-advanced:hover .image-overlay-advanced {
    opacity: 1;
}

.overlay-content-advanced {
    text-align: center;
    color: white;
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.gallery-card-advanced:hover .overlay-content-advanced {
    transform: translateY(0);
}

.overlay-content-advanced i {
    font-size: 2rem;
    margin-bottom: 8px;
    display: block;
}

.overlay-content-advanced span {
    font-size: 0.85rem;
    font-weight: 500;
}

/* Image Caption */
.image-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 15px;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
    color: white;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-card-advanced:hover .image-caption {
    transform: translateY(0);
}

.caption-project {
    display: block;
    font-size: 0.85rem;
    font-weight: 700;
    margin-bottom: 4px;
}

.caption-category {
    display: block;
    font-size: 0.7rem;
    opacity: 0.8;
}

/* Empty State */
.empty-state-advanced {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 24px;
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

/* Modal */
.image-modal-content-advanced {
    background: rgba(0, 0, 0, 0.95);
    border: none;
    border-radius: 28px;
}

.modal-header .btn-close-white {
    filter: invert(1);
    opacity: 0.8;
}

.modal-header .btn-close-white:hover {
    opacity: 1;
}

.modal-image-advanced {
    max-width: 100%;
    max-height: 70vh;
    object-fit: contain;
    border-radius: 16px;
}

.modal-info-advanced h5 {
    color: white;
    font-weight: 700;
    margin-bottom: 5px;
}

.modal-info-advanced p {
    color: #94a3b8;
    margin-bottom: 0;
}

.modal-nav-btn {
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: white;
    padding: 8px 20px;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.modal-nav-btn:hover {
    background: #0d6efd;
    transform: translateY(-2px);
}

/* Animations */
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

/* Responsive Grid Columns */
@media (min-width: 1400px) {
    .gallery-item-col.col-xl-3 {
        flex: 0 0 25%;
        max-width: 25%;
    }
}

@media (min-width: 992px) and (max-width: 1399px) {
    .gallery-item-col.col-lg-4 {
        flex: 0 0 33.333333%;
        max-width: 33.333333%;
    }
}

@media (min-width: 768px) and (max-width: 991px) {
    .gallery-item-col.col-md-6 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media (max-width: 767px) {
    .gallery-item-col.col-sm-12 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* Responsive Typography */
@media (max-width: 1200px) {
    .hero-title {
        font-size: 2.8rem;
    }
    
    .section-title-advanced {
        font-size: 2rem;
    }
    
    .card-image-wrapper {
        height: 240px;
    }
}

@media (max-width: 992px) {
    .gallery-hero {
        padding: 60px 0 80px;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-description {
        font-size: 1rem;
    }
    
    .hero-stats {
        gap: 35px;
    }
    
    .stat-number {
        font-size: 1.8rem;
    }
    
    .section-title-advanced {
        font-size: 1.8rem;
    }
    
    .card-image-wrapper {
        height: 220px;
    }
    
    .gallery-item-col {
        margin-bottom: 20px;
    }
}

@media (max-width: 768px) {
    .gallery-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 2rem;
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
    
    .stat-label {
        font-size: 0.7rem;
    }
    
    .section-title-advanced {
        font-size: 1.5rem;
    }
    
    .section-badge-advanced {
        font-size: 0.7rem;
    }
    
    .card-image-wrapper {
        height: 250px;
    }
    
    .title-decoration span {
        width: 30px;
    }
    
    .gallery-item-col {
        margin-bottom: 18px;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
        padding: 6px 16px;
    }
    
    .hero-title {
        font-size: 1.6rem;
    }
    
    .section-title-advanced {
        font-size: 1.3rem;
    }
    
    .card-image-wrapper {
        height: 220px;
    }
    
    .overlay-content-advanced i {
        font-size: 1.5rem;
    }
    
    .overlay-content-advanced span {
        font-size: 0.75rem;
    }
    
    .caption-project {
        font-size: 0.75rem;
    }
    
    .caption-category {
        font-size: 0.65rem;
    }
    
    .modal-nav-btn {
        padding: 6px 16px;
        font-size: 0.8rem;
    }
    
    .gallery-item-col {
        margin-bottom: 16px;
    }
}

@media (max-width: 375px) {
    .hero-title {
        font-size: 1.4rem;
    }
    
    .card-image-wrapper {
        height: 200px;
    }
    
    .gallery-item-col {
        margin-bottom: 14px;
    }
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Gallery Lightbox Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Store all gallery images data
    let allImages = [];
    let currentImageIndex = 0;
    
    @foreach($galleries as $gallery)
        @foreach($gallery->images as $imageIndex => $image)
            allImages.push({
                url: "{{ asset($image) }}",
                project: "{{ addslashes($gallery->project->title ?? 'No Project') }}",
                category: "{{ addslashes($gallery->category->name ?? 'General') }}"
            });
        @endforeach
    @endforeach
    
    // Get modal elements
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalProject = document.getElementById('modalProject');
    const modalCategory = document.getElementById('modalCategory');
    const prevBtn = document.getElementById('prevImage');
    const nextBtn = document.getElementById('nextImage');
    
    // Function to open modal with specific image
    function openModal(index) {
        if (index >= 0 && index < allImages.length) {
            currentImageIndex = index;
            const image = allImages[currentImageIndex];
            modalImage.src = image.url;
            modalProject.textContent = image.project;
            modalCategory.textContent = image.category;
        }
    }
    
    // Add click handlers to all gallery cards
    document.querySelectorAll('.gallery-card-advanced').forEach((card, cardIndex) => {
        card.addEventListener('click', function() {
            openModal(cardIndex);
        });
    });
    
    // Previous button handler
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            if (currentImageIndex > 0) {
                openModal(currentImageIndex - 1);
            } else {
                openModal(allImages.length - 1);
            }
        });
    }
    
    // Next button handler
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            if (currentImageIndex < allImages.length - 1) {
                openModal(currentImageIndex + 1);
            } else {
                openModal(0);
            }
        });
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (modal && modal.classList.contains('show')) {
            if (e.key === 'ArrowLeft') {
                if (currentImageIndex > 0) {
                    openModal(currentImageIndex - 1);
                } else {
                    openModal(allImages.length - 1);
                }
            } else if (e.key === 'ArrowRight') {
                if (currentImageIndex < allImages.length - 1) {
                    openModal(currentImageIndex + 1);
                } else {
                    openModal(0);
                }
            }
        }
    });
});
</script>

@endsection