@extends('frontend.master')

@section('home')
<section class="gallery-section py-5">
    <div class="container">

        {{-- Header --}}
        <div class="row mb-5">
            <div class="col text-center">
                <h2 class="gallery-title">Our Gallery</h2>
                <p class="gallery-subtitle">Explore all our projects and events</p>
            </div>
        </div>

        {{-- Gallery Grid --}}
        <div class="row">
            @foreach($galleries as $gallery)
                @foreach($gallery->images as $image)
                <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-4">
                    
                    <div class="gallery-card">

                        {{-- Image --}}
                        <div class="gallery-image">
                            <img src="{{ asset($image) }}" alt="Gallery Image">
                        </div>

                        {{-- Overlay --}}
                        <div class="gallery-overlay">
                            <h6>{{ $gallery->project->title ?? 'No Project' }}</h6>
                            <small>{{ $gallery->category->name ?? 'No Category' }}</small>
                        </div>

                    </div>

                </div>
                @endforeach
            @endforeach
        </div>

    </div>
</section>

<style>

/* ===== Section ===== */
.gallery-section {
    background: #f8f9fa;
}

/* ===== Title ===== */
.gallery-title {
    font-size: 32px;
    font-weight: 700;
    color: #222;
}

.gallery-subtitle {
    color: #777;
    font-size: 15px;
}

/* ===== Card ===== */
.gallery-card {
    position: relative;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.gallery-card:hover {
    transform: translateY(-5px);
}

/* ===== Image Wrapper ===== */
.gallery-image {
    width: 100%;
    height: 250px;
    background: #f1f1f1;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* IMPORTANT: full image show (no crop) */
.gallery-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain; /* 🔥 this fixes your problem */
    transition: 0.3s;
}

.gallery-card:hover img {
    transform: scale(1.05);
}

/* ===== Overlay ===== */
.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    
    background: rgba(0,0,0,0.6);
    color: #fff;
    padding: 10px;

    opacity: 0;
    transition: 0.3s;
}

.gallery-card:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay h6 {
    margin: 0;
    font-size: 14px;
}

.gallery-overlay small {
    font-size: 12px;
    color: #ddd;
}

/* ===== Responsive ===== */

/* Tablet */
@media (max-width: 992px) {
    .gallery-image {
        height: 220px;
    }
}

/* Mobile */
@media (max-width: 576px) {
    .gallery-title {
        font-size: 24px;
    }

    .gallery-image {
        height: 200px;
    }
}

</style>
@endsection