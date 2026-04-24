@extends('frontend.master')

@section('home')

<div class="donors-page">

<div class="container py-5">

<!-- =========================
PAGE HEADER
========================== -->
<div class="text-center mb-5">
    <span class="ellipse-title">Our Supporters</span>
    <h1 class="fw-bold display-4 mt-3">Our Donors & Partners</h1>
    <div class="title-divider mx-auto"></div>
    <p class="lead text-muted col-md-8 mx-auto mt-4">
        We are deeply grateful to our partners and donors who make our work possible.  
        Through their generous support, our organization delivers impactful programs in
        <strong>Health, Education, Agriculture, and Social Services</strong>,
        helping create lasting positive change for children, families, and communities across Afghanistan.
    </p>
</div>

<!-- =========================
PARTNERS TEXT
========================== -->
<div class="text-center mb-5">
    <h3 class="fw-bold mb-2">Our Valued Partners</h3>
    <p class="text-muted col-md-7 mx-auto">
        These organizations and individuals support our mission to create positive change for children and communities.
    </p>
</div>

<!-- =========================
DONOR LOGOS GRID
========================== -->
<div class="row g-4 mb-5">
    @foreach($donors as $donor)
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="donor-card">
            <div class="donor-image-wrapper">
                <img src="{{ asset('storage/'.$donor->photo) }}" alt="{{ $donor->name ?? 'Donor' }}" class="donor-img">
                <div class="donor-overlay">
                    <span class="donor-name-tag">{{ $donor->name ?? 'Partner' }}</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- =========================
PARTNER WITH US SECTION
========================== -->
<div class="partner-box" id="become-donor">
    <div class="partner-content text-center">
        <div class="partner-icon">
            <i class="bi bi-handshake-fill"></i>
        </div>
        <h2 class="fw-bold mb-3">Partner With Us</h2>
        <h4 class="fw-semibold mb-3">Become a Donor</h4>
        <p class="text-muted col-md-8 mx-auto">
            Join us in creating lasting change for children and communities across Afghanistan.
            Your support enables us to expand our programs in health, education,
            agriculture, and social development.
        </p>
        <div class="partner-buttons mt-4">
            <a href="#become-donor" class="btn-donate">
                <i class="bi bi-gift-fill"></i>
                Donate Now
            </a>
            <a href="/contact" class="btn-contact">
                <i class="bi bi-envelope-fill"></i>
                Contact Us
            </a>
        </div>
    </div>
</div>

</div>
</div>

<style>
/* ===== GLOBAL STYLES ===== */
.donors-page {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    min-height: 100vh;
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

/* ===== DONOR CARD ===== */
.donor-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    height: 100%;
    cursor: pointer;
}

.donor-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.donor-image-wrapper {
    position: relative;
    padding: 30px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 180px;
}

.donor-img {
    max-width: 100%;
    max-height: 120px;
    object-fit: contain;
    transition: transform 0.3s ease;
    filter: grayscale(0%);
}

.donor-card:hover .donor-img {
    transform: scale(1.05);
}

.donor-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(13, 110, 253, 0.9), transparent);
    padding: 15px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.donor-card:hover .donor-overlay {
    transform: translateY(0);
}

.donor-name-tag {
    color: white;
    font-size: 0.8rem;
    font-weight: 600;
    display: block;
    text-align: center;
}

/* ===== PARTNER BOX ===== */
.partner-box {
    background: linear-gradient(135deg, #0a2540, #1e3a5f);
    border-radius: 32px;
    margin-top: 50px;
    padding: 50px 30px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.partner-box::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 80%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
    pointer-events: none;
}

.partner-box::after {
    content: '';
    position: absolute;
    bottom: -50%;
    left: -30%;
    width: 80%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
    pointer-events: none;
}

.partner-content {
    position: relative;
    z-index: 2;
}

.partner-icon {
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.partner-icon i {
    font-size: 2.5rem;
    color: #ffc107;
}

.partner-box h2,
.partner-box h4 {
    color: white;
}

.partner-box p {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.7;
}

/* ===== BUTTONS ===== */
.partner-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-donate {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #ffc107;
    color: #1e2a3a;
    padding: 12px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-donate:hover {
    background: #ffca2c;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
}

.btn-contact {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: transparent;
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 12px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-contact:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: white;
    transform: translateY(-3px);
    color: white;
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 992px) {
    .donor-image-wrapper {
        min-height: 160px;
        padding: 25px;
    }
    
    .donor-img {
        max-height: 100px;
    }
}

@media (max-width: 768px) {
    .donors-page .container {
        padding: 30px 20px;
    }
    
    h1.display-4 {
        font-size: 2rem;
    }
    
    .lead {
        font-size: 1rem;
    }
    
    .partner-box {
        padding: 40px 20px;
    }
    
    .partner-icon {
        width: 60px;
        height: 60px;
    }
    
    .partner-icon i {
        font-size: 2rem;
    }
    
    .btn-donate,
    .btn-contact {
        padding: 10px 24px;
        font-size: 0.9rem;
    }
}

@media (max-width: 576px) {
    .ellipse-title {
        font-size: 0.8rem;
        padding: 6px 18px;
    }
    
    h1.display-4 {
        font-size: 1.8rem;
    }
    
    .partner-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-donate,
    .btn-contact {
        width: 100%;
        max-width: 250px;
        justify-content: center;
    }
    
    .donor-image-wrapper {
        min-height: 140px;
        padding: 20px;
    }
    
    .donor-img {
        max-height: 80px;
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

@keyframes fadeInScale {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.donor-card {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}

.donor-card:nth-child(1) { animation-delay: 0.05s; }
.donor-card:nth-child(2) { animation-delay: 0.1s; }
.donor-card:nth-child(3) { animation-delay: 0.15s; }
.donor-card:nth-child(4) { animation-delay: 0.2s; }
.donor-card:nth-child(5) { animation-delay: 0.25s; }
.donor-card:nth-child(6) { animation-delay: 0.3s; }
.donor-card:nth-child(7) { animation-delay: 0.35s; }
.donor-card:nth-child(8) { animation-delay: 0.4s; }

.partner-box {
    animation: fadeInScale 0.6s ease forwards;
    opacity: 0;
    animation-delay: 0.3s;
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script>
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target) {
            window.scrollTo({
                top: target.offsetTop - 70,
                behavior: 'smooth'
            });
        }
    });
});
</script>

@endsection