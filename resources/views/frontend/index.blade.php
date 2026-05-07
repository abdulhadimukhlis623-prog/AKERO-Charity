@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Home Page -->
<div class="home-page-advanced">
    
    <!-- Hero Slider Section -->
    <div class="hero-slider-advanced">
        <div class="hero-slider-container">
            @php
                use App\Models\HeroSlider;
                $sliders = HeroSlider::where('status',1)->latest()->get();
            @endphp
            @foreach($sliders as $index => $slider)
            <div class="hero-slide-advanced">
                <div class="hero-bg" style="background-image: url('{{ asset('storage/'.$slider->image) }}')">
                    <div class="hero-overlay"></div>
                    <div class="container">
                        <div class="hero-content-advanced">
                            @if($slider->subtitle)
                            <span class="hero-subtitle">{{ $slider->subtitle }}</span>
                            @endif
                            <h1 class="hero-title-advanced" style="color: white;">{{ $slider->title }}</h1>
                            @if($slider->description)
                            <p class="hero-description-advanced">{{ $slider->description }}</p>
                            @endif
                            @if($slider->button_text)
                            <a href="{{ $slider->button_link }}" class="hero-btn-advanced">
                                {{ $slider->button_text }} <i class="bi bi-arrow-right-short"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <button class="slider-nav-advanced prev"><i class="bi bi-chevron-left"></i></button>
        <button class="slider-nav-advanced next"><i class="bi bi-chevron-right"></i></button>
        <div class="slider-dots-advanced"></div>
    </div>

    <!-- Stats & Actions Section -->
    <section class="stats-actions-section">
        <div class="container">
            <div class="row g-4">
                <!-- Beneficiaries Counter -->
                <div class="col-md-5">
                    <div class="stats-card-advanced stats-primary">
                        <div class="stats-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="stats-content">
                            <span class="stats-label">Served Over</span>
                            <h2 class="stats-number" data-target="{{ $totalBeneficiaries ?? 500000 }}">0</h2>
                            <p class="stats-text">Beneficiaries in Afghanistan through our services in Education, Health, Social, and Agriculture</p>
                        </div>
                    </div>
                </div>

                <!-- Donation Card -->
                <div class="col-md">
                    <div class="action-card-advanced action-donation">
                        <div class="action-icon">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                        <div class="action-content">
                            <h3>Make a Donation</h3>
                            <p>Your support helps us deliver essential services across Afghanistan</p>
                            <a href="{{ route('donation.index') }}" class="action-btn">
                                Donate Now <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Volunteer Card -->
                <div class="col-md">
                    <div class="action-card-advanced action-volunteer">
                        <div class="action-icon">
                            <i class="bi bi-person-heart"></i>
                        </div>
                        <div class="action-content">
                            <h3>Be a Volunteer</h3>
                            <p>Join our volunteers and make a real difference in communities</p>
                            <a href="{{ route('contact.page') }}" class="action-btn">
                                Contact Us <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Who We Are Section -->
    <section class="who-we-are-advanced">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="who-we-are-content">
                        <span class="section-badge-advanced">Who We Are</span>
                        <h2 class="section-title-advanced">{{ $whoWeAre->title ?? 'About Our Organization' }}</h2>
                        <p class="section-description-advanced">
                            {{ $whoWeAre->description ?? 'Dedicated to serving the people of Afghanistan with integrity and compassion.' }}
                        </p>
                        <a href="{{ route('about.index') }}" class="btn-outline-advanced">
                            Our Story <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="who-we-are-image">
                        <img src="{{ $whoWeAre && $whoWeAre->image ? asset('uploads/who_we_are/'.$whoWeAre->image) : 'https://via.placeholder.com/600x400?text=About+Us' }}" alt="Who We Are">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs-section-advanced">
        <div class="container">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">Our Programs</span>
                <h2 class="section-title-advanced">What We Do</h2>
                <p class="section-description-advanced">Explore our key program areas and initiatives making real impact</p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                    <span></span>
                </div>
            </div>

            <div class="row g-4">
                @foreach($categories as $category)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('category.projects', $category->slug) }}" class="program-card-advanced">
                        <div class="program-card-inner">
                            <div class="program-card-image" style="background-image: url('{{ asset('storage/'.$category->image) }}')">
                                <div class="program-card-overlay">
                                    <h4>{{ $category->name }}</h4>
                                    <p>{{ Str::limit($category->description, 100) }}</p>
                                    <span class="program-link">View Projects <i class="bi bi-arrow-right-short"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Reports Carousel Section -->
    <section class="reports-section-advanced">
        <div class="container-fluid">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">Our Reports</span>
                <h2 class="section-title-advanced">Latest Reports & Updates</h2>
                <p class="section-description-advanced">Explore our comprehensive reports on programs and impact</p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-file-text-fill"></i>
                    <span></span>
                </div>
            </div>

            <div class="reports-carousel-advanced">
                <div class="owl-carousel reports-slider">
                    @foreach($reports as $report)
                    <div class="report-card-advanced">
                        <div class="report-image" style="background-image: url('{{ asset('storage/'.$report->image) }}')"></div>
                        <div class="report-content">
                            <h4>{{ Str::limit($report->title, 60) }}</h4>
                            <p>{{ Str::limit($report->description, 100) }}</p>
                            <div class="report-meta">
                                <span><i class="bi bi-calendar3"></i> {{ $report->published_at }}</span>
                                <span><i class="bi bi-eye"></i> {{ number_format($report->views) }} views</span>
                            </div>
                            <div class="report-actions">
                                <a href="{{ route('reports.show', $report->id) }}" class="btn-view">View</a>
                                <a href="{{ route('reports.download', $report->id) }}" class="btn-download">Download</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

   <!-- Gallery Section -->
<section class="gallery-section-advanced">
    <div class="container">
        <div class="section-header-advanced text-center">
            <span class="section-badge-advanced">Our Gallery</span>
            <h2 class="section-title-advanced">Moments That Matter</h2>
            <p class="section-description-advanced">Check out our latest projects and events</p>
            <div class="title-decoration">
                <span></span>
                <i class="bi bi-camera-fill"></i>
                <span></span>
            </div>
        </div>

        <div class="gallery-grid-advanced">
            <div class="row g-4">
                @php $galleryImages = []; @endphp
                @foreach($galleries as $gallery)
                    @foreach($gallery->images as $image)
                        @php $galleryImages[] = ['url' => asset($image), 'project' => $gallery->project->title ?? '', 'category' => $gallery->category->name ?? '']; @endphp
                    @endforeach
                @endforeach
                @foreach(array_slice($galleryImages, 0, 8) as $img)
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="{{ $img['url'] }}" data-fancybox="gallery" class="gallery-item-advanced" data-caption="{{ $img['project'] }} - {{ $img['category'] }}">
                        <div class="gallery-item-image" style="background-image: url('{{ $img['url'] }}')">
                            <div class="gallery-item-overlay">
                                <i class="bi bi-search-plus"></i>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

    <!-- Blog Section -->
    <section class="blog-section-advanced">
        <div class="container">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">Our Blog</span>
                <h2 class="section-title-advanced">Latest Stories & Insights</h2>
                <p class="section-description-advanced">Discover the latest news and inspiring stories from our work</p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-journal-bookmark-fill"></i>
                    <span></span>
                </div>
            </div>

            <div class="row g-4">
                @foreach($recentBlogs->take(3) as $blog)
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card-advanced">
                        <div class="blog-image" style="background-image: url('{{ asset('storage/'.$blog->image) }}')"></div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span><i class="bi bi-person-circle"></i> {{ $blog->user->name ?? 'Admin' }}</span>
                                <span><i class="bi bi-calendar3"></i> {{ $blog->published_at->format('M d, Y') }}</span>
                                <span><i class="bi bi-clock"></i> {{ $blog->reading_time }} min read</span>
                            </div>
                            <h4>{{ Str::limit($blog->title, 55) }}</h4>
                            <p>{{ Str::limit(strip_tags($blog->content), 90) }}</p>
                            <a href="{{ route('blog.show', $blog->slug) }}" class="read-more-btn">
                                Read Article <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('blog.index') }}" class="btn-view-all-advanced">
                    View All Blogs <i class="bi bi-arrow-right-short"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="partners-section-advanced">
        <div class="container">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">Our Partners</span>
                <h2 class="section-title-advanced">Our Valued Partners</h2>
                <p class="section-description-advanced">These organizations and individuals support our mission across Afghanistan</p>
            </div>

            <div class="partners-grid-advanced">
                <div class="row g-4 justify-content-center">
                    @foreach($donors as $donor)
                    <div class="col-lg-2 col-md-3 col-4">
                        <div class="partner-logo">
                            <img src="{{ asset('storage/'.$donor->photo) }}" alt="{{ $donor->name ?? 'Partner' }}">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section-advanced">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="{{ route('donation.index') }}" class="service-card-advanced">
                        <div class="service-icon">
                            <i class="bi bi-gift-fill"></i>
                        </div>
                        <h3>Make a Donation</h3>
                        <p>Your support helps us deliver essential services across Afghanistan</p>
                        <span class="service-link">Donate Now <i class="bi bi-arrow-right-short"></i></span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('contact.page') }}" class="service-card-advanced">
                        <div class="service-icon">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                        <h3>Work With Us</h3>
                        <p>Join our team and help improve lives through our programs</p>
                        <span class="service-link">Contact Us <i class="bi bi-arrow-right-short"></i></span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('contact.page') }}" class="service-card-advanced">
                        <div class="service-icon">
                            <i class="bi bi-person-heart"></i>
                        </div>
                        <h3>Volunteer</h3>
                        <p>Make a real difference in communities by joining our team</p>
                        <span class="service-link">Get Involved <i class="bi bi-arrow-right-short"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Styles -->
<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.home-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Slider */
.hero-slider-advanced {
    position: relative;
    width: 100%;
    height: 85vh;
    min-height: 550px;
    overflow: hidden;
}

.hero-slider-container {
    position: relative;
    width: 100%;
    height: 100%;
}

.hero-slide-advanced {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.8s ease;
}

.hero-slide-advanced.active {
    opacity: 1;
    z-index: 1;
}

.hero-bg {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    position: relative;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5));
}

.hero-content-advanced {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
    z-index: 2;
    width: 80%;
    max-width: 800px;
}

.hero-subtitle {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.85rem;
    margin-bottom: 20px;
}

.hero-title-advanced {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.2;
}

.hero-description-advanced {
    font-size: 1.1rem;
    margin-bottom: 30px;
    opacity: 0.9;
}

.hero-btn-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffc107;
    color: #1e2a3a;
    padding: 12px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.hero-btn-advanced:hover {
    background: #ffca2c;
    transform: translateY(-2px);
    color: #1e2a3a;
}

.slider-nav-advanced {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(5px);
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
}

.slider-nav-advanced:hover {
    background: #ffc107;
    color: #1e2a3a;
}

.slider-nav-advanced.prev {
    left: 20px;
}

.slider-nav-advanced.next {
    right: 20px;
}

.slider-dots-advanced {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 10;
}

.slider-dot-advanced {
    width: 12px;
    height: 12px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.slider-dot-advanced.active {
    background: #ffc107;
    width: 30px;
    border-radius: 10px;
}

/* Stats Section */
.stats-actions-section {
    margin-top: -40px;
    position: relative;
    z-index: 10;
    padding: 0 15px;
}

.stats-card-advanced {
    background: white;
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.3s ease;
    height: 100%;
}

.stats-card-advanced:hover {
    transform: translateY(-5px);
}

.stats-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stats-icon i {
    font-size: 2rem;
    color: white;
}

.stats-content {
    flex: 1;
}

.stats-label {
    font-size: 0.8rem;
    color: #64748b;
    display: block;
}

.stats-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #0d6efd;
    margin: 5px 0;
}

.stats-text {
    font-size: 0.85rem;
    color: #475569;
    margin: 0;
}

/* Action Cards */
.action-card-advanced {
    background: white;
    border-radius: 24px;
    padding: 25px;
    box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    gap: 15px;
}

.action-card-advanced:hover {
    transform: translateY(-5px);
}

.action-icon {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.action-donation .action-icon {
    background: rgba(220, 53, 69, 0.1);
}

.action-donation .action-icon i {
    color: #dc3545;
    font-size: 1.5rem;
}

.action-volunteer .action-icon {
    background: rgba(25, 135, 84, 0.1);
}

.action-volunteer .action-icon i {
    color: #198754;
    font-size: 1.5rem;
}

.action-content {
    flex: 1;
}

.action-content h3 {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.action-content p {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 12px;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.action-donation .action-btn {
    color: #dc3545;
}

.action-volunteer .action-btn {
    color: #198754;
}

.action-btn:hover {
    gap: 8px;
}

/* Who We Are Section */
.who-we-are-advanced {
    padding: 80px 0;
    background: #f8fafc;
}

.who-we-are-content {
    max-width: 500px;
}

.who-we-are-image img {
    width: 100%;
    border-radius: 28px;
    box-shadow: 0 20px 35px rgba(0, 0, 0, 0.1);
}

.btn-outline-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    border: 1px solid #0d6efd;
    color: #0d6efd;
    padding: 10px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-advanced:hover {
    background: #0d6efd;
    color: white;
    gap: 12px;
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
    font-size: 0.95rem;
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

/* Programs Section */
.programs-section-advanced {
    padding: 80px 0;
}

.program-card-advanced {
    text-decoration: none;
    display: block;
    height: 100%;
}

.program-card-inner {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

.program-card-inner:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 40px rgba(13, 110, 253, 0.12);
}

.program-card-image {
    height: 220px;
    background-size: cover;
    background-position: center;
    position: relative;
}

.program-card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.4));
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    color: white;
}

.program-card-overlay h4 {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.program-card-overlay p {
    font-size: 0.8rem;
    margin-bottom: 15px;
    opacity: 0.9;
}

.program-link {
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

.program-card-inner:hover .program-link {
    gap: 10px;
}

/* Reports Section */
.reports-section-advanced {
    padding: 80px 0;
    background: #f8fafc;
}

.report-card-advanced {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    margin: 10px;
}

.report-image {
    height: 250px;
    width: 100%;
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    transition: transform 0.3s ease;
}

.report-content {
    padding: 20px;
}

.report-content h4 {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.report-content p {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 12px;
}

.report-meta {
    display: flex;
    gap: 15px;
    font-size: 0.7rem;
    color: #94a3b8;
    margin-bottom: 12px;
}

.report-actions {
    display: flex;
    gap: 10px;
}

.btn-view, .btn-download {
    padding: 5px 15px;
    border-radius: 50px;
    font-size: 0.7rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-view {
    background: #0d6efd;
    color: white;
}

.btn-view:hover {
    background: #0b5ed7;
}

.btn-download {
    background: #f1f5f9;
    color: #1e293b;
}

.btn-download:hover {
    background: #e2e8f0;
}

/* Gallery Section */
.gallery-section-advanced {
    padding: 80px 0;
}

.gallery-item-advanced {
    display: block;
    border-radius: 16px;
    overflow: hidden;
}

.gallery-item-image {
    height: 220px;
    background-size: cover;
    background-position: center;
    position: relative;
    transition: all 0.3s ease;
}

.gallery-item-image:hover {
    transform: scale(1.03);
}

.gallery-item-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(13, 110, 253, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-item-advanced:hover .gallery-item-overlay {
    opacity: 1;
}

.gallery-item-overlay i {
    font-size: 2rem;
    color: white;
}

/* Blog Section */
.blog-section-advanced {
    padding: 80px 0;
    background: #f8fafc;
}

.blog-card-advanced {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
}

.blog-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 35px rgba(0, 0, 0, 0.1);
}

.blog-image {
    height: 200px;
    background-size: cover;
    background-position: center;
}

.blog-content {
    padding: 20px;
}

.blog-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 0.7rem;
    color: #64748b;
    margin-bottom: 12px;
}

.blog-content h4 {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.blog-content p {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 15px;
}

.read-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #0d6efd;
    text-decoration: none;
    transition: all 0.3s ease;
}

.read-more-btn:hover {
    gap: 10px;
}

.btn-view-all-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    padding: 12px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-view-all-advanced:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

/* Partners Section */
.partners-section-advanced {
    padding: 80px 0;
}

.partner-logo {
    background: white;
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.partner-logo:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
}

.partner-logo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

/* Services Section */
.services-section-advanced {
    padding: 60px 0 80px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
}

.service-card-advanced {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    padding: 35px;
    text-align: center;
    display: block;
    text-decoration: none;
    transition: all 0.3s ease;
    height: 100%;
}

.service-card-advanced:hover {
    transform: translateY(-8px);
    background: rgba(255, 255, 255, 0.15);
}

.service-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.service-icon i {
    font-size: 2rem;
    color: #ffc107;
}

.service-card-advanced h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: white;
    margin-bottom: 12px;
}

.service-card-advanced p {
    color: #94a3b8;
    font-size: 0.85rem;
    margin-bottom: 20px;
}

.service-link {
    color: #ffc107;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

.service-card-advanced:hover .service-link {
    gap: 10px;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title-advanced {
        font-size: 2.5rem;
    }
    
    .section-title-advanced {
        font-size: 1.8rem;
    }
    
    .stats-card-advanced {
        flex-direction: column;
        text-align: center;
    }
    
    .action-card-advanced {
        flex-direction: column;
        text-align: center;
    }
    
    .action-icon {
        margin: 0 auto;
    }
}

@media (max-width: 768px) {
    .hero-slider-advanced {
        height: 70vh;
        min-height: 450px;
    }
    
    .hero-title-advanced {
        font-size: 1.8rem;
    }
    
    .hero-description-advanced {
        font-size: 0.9rem;
    }
    
    .section-title-advanced {
        font-size: 1.5rem;
    }
    
    .who-we-are-advanced, .programs-section-advanced, .reports-section-advanced, .gallery-section-advanced, .blog-section-advanced, .partners-section-advanced {
        padding: 50px 0;
    }
    
    .stats-actions-section {
        margin-top: -20px;
    }
    
    .stats-number {
        font-size: 2rem;
    }
    
    .program-card-image {
        height: 180px;
    }
    
    .gallery-item-image {
        height: 180px;
    }
    
    .blog-image {
        height: 180px;
    }
}

@media (max-width: 576px) {
    .hero-title-advanced {
        font-size: 1.4rem;
    }
    
    .hero-subtitle {
        font-size: 0.7rem;
    }
    
    .hero-btn-advanced {
        padding: 8px 20px;
        font-size: 0.8rem;
    }
    
    .slider-nav-advanced {
        width: 35px;
        height: 35px;
    }
    
    .stats-number {
        font-size: 1.6rem;
    }
    
    .stats-icon {
        width: 55px;
        height: 55px;
    }
    
    .stats-icon i {
        font-size: 1.5rem;
    }
    
    .action-icon {
        width: 45px;
        height: 45px;
    }
    
    .section-title-advanced {
        font-size: 1.3rem;
    }
    
    .program-card-overlay h4 {
        font-size: 1rem;
    }
    
    .gallery-item-image {
        height: 150px;
    }
}

/* Row Spacing Fix */
.row.g-4 {
    row-gap: 1.5rem;
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Fancybox for Gallery -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

<!-- jQuery for Carousel -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Owl Carousel -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
// Hero Slider
document.addEventListener('DOMContentLoaded', function() {
    // Hero Slider
    const slides = document.querySelectorAll('.hero-slide-advanced');
    const dotsContainer = document.querySelector('.slider-dots-advanced');
    const prevBtn = document.querySelector('.slider-nav-advanced.prev');
    const nextBtn = document.querySelector('.slider-nav-advanced.next');
    let currentSlide = 0;
    let slideInterval;

    // Create dots
    slides.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.classList.add('slider-dot-advanced');
        if (index === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });

    const dots = document.querySelectorAll('.slider-dot-advanced');

    function goToSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
    }

    function nextSlide() {
        let next = currentSlide + 1;
        if (next >= slides.length) next = 0;
        goToSlide(next);
    }

    function prevSlide() {
        let prev = currentSlide - 1;
        if (prev < 0) prev = slides.length - 1;
        goToSlide(prev);
    }

    function startAutoSlide() {
        if (slideInterval) clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, 5000);
    }

    function stopAutoSlide() {
        if (slideInterval) {
            clearInterval(slideInterval);
            slideInterval = null;
        }
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { stopAutoSlide(); prevSlide(); startAutoSlide(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { stopAutoSlide(); nextSlide(); startAutoSlide(); });
    
    const sliderContainer = document.querySelector('.hero-slider-advanced');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', stopAutoSlide);
        sliderContainer.addEventListener('mouseleave', startAutoSlide);
    }
    
    startAutoSlide();

    // Counter Animation
    const counters = document.querySelectorAll('.stats-number');
    const speed = 200;
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-target'));
        let current = 0;
        counter.innerText = current;
        
        const updateCount = () => {
            const increment = Math.ceil(target / speed);
            if (current < target) {
                current += increment;
                if (current > target) current = target;
                counter.innerText = current.toLocaleString();
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target.toLocaleString();
            }
        };
        updateCount();
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));

    // Reports Carousel
    $('.reports-slider').owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,
        responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1000: { items: 3 }
        }
    });

    // Fancybox for Gallery
    Fancybox.bind('[data-fancybox="gallery"]', {});
});
</script>

@endsection