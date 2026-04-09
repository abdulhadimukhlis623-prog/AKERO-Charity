<section id="who-we-are" class="who-we-are-section py-5">    <div class="container">
        <div class="row align-items-center">

            {{-- LEFT SIDE --}}
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">

                <span class="text-uppercase text-primary fw-bold small-title">
                    Who We Are
                </span>

                <h2 class="fw-bold mt-2 mb-3">
                    {{ $whoWeAre->title ?? 'No Title' }}
                </h2>

                <p class="text-muted mb-4" style="line-height: 1.8;">
                    {{ $whoWeAre->description ?? 'No description available.' }}
                </p>

                <a href="{{ route('about.index') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                    Our Story
                </a>

            </div>

            {{-- RIGHT SIDE --}}
            <div class="col-lg-6 col-md-12 text-center">

                <div class="image-wrapper">
                    <img src="{{ $whoWeAre && $whoWeAre->image 
                        ? asset('uploads/who_we_are/'.$whoWeAre->image) 
                        : 'https://via.placeholder.com/600x400?text=No+Image' }}"
                        alt="Who We Are"
                        class="img-fluid main-image">
                </div>

            </div>

        </div>
    </div>
</section>

<style>
.who-we-are-section {
    background: #f8f9fa;
}

.small-title {
    letter-spacing: 2px;
    font-size: 14px;
}

.who-we-are-section h2 {
    font-size: 32px;
}

.who-we-are-section p {
    font-size: 16px;
}

.image-wrapper {
    position: relative;
    padding: 10px;
}

.main-image {
    width: 100%;
    height: 100%;
    border-radius: 15px;
    object-fit: contain; /* ✅ image full ښکاري */
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

/* Hover Effect */
.main-image:hover {
    transform: scale(1.03);
    transition: 0.3s;
}

/* Button Style */
.btn-primary {
    background: linear-gradient(45deg, #007bff, #00c6ff);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(45deg, #0056b3, #0096c7);
}

/* Responsive */
@media (max-width: 768px) {
    .who-we-are-section h2 {
        font-size: 24px;
    }

    .who-we-are-section p {
        font-size: 14px;
    }
}
</style>