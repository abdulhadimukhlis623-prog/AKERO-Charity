@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Donation Page -->
<div class="donation-page-advanced">
    <!-- Hero Section -->
    <div class="donation-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-heart-fill"></i> Support Our Cause
                    </div>
                    <h1 class="hero-title">Make a <span class="highlight">Difference</span> Today</h1>
                    <p class="hero-description">
                        Your generous donation helps us continue our mission. Every contribution, no matter the size,
                        creates a lasting impact in the lives of those we serve across Afghanistan.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <i class="bi bi-shield-check"></i>
                            <span>100% Secure Donation</span>
                        </div>
                        <div class="stat-item">
                            <i class="bi bi-receipt"></i>
                            <span>Tax Receipt Available</span>
                        </div>
                        <div class="stat-item">
                            <i class="bi bi-graph-up"></i>
                            <span>Direct Impact</span>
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
                <i class="bi bi-currency-exchange"></i> Donation Options
            </span>
            <h2 class="section-title-advanced">How to Support Us</h2>
            <p class="section-description-advanced">
                Choose from multiple secure payment methods to make your donation
            </p>
            <div class="title-decoration">
                <span></span>
                <i class="bi bi-heart-fill"></i>
                <span></span>
            </div>
        </div>

        <div class="row g-5">
            <!-- Bank Donation Information Card -->
            <div class="col-lg-6">
                <div class="donation-card-advanced">
                    <div class="card-header-custom">
                        <div class="card-icon">
                            <i class="bi bi-bank2"></i>
                        </div>
                        <div class="card-title-custom">
                            <h3>Bank Transfer Details</h3>
                            <p>Direct bank transfer information</p>
                        </div>
                    </div>

                    @if($donationSettings)
                        <div class="card-body-custom">
                            <!-- Bank Name -->
                            <div class="info-group">
                                <div class="info-label">
                                    <i class="bi bi-building"></i>
                                    <span>Bank Name</span>
                                </div>
                                <div class="info-value">{{ $donationSettings->bank_name }}</div>
                            </div>

                            <!-- Account Name -->
                            <div class="info-group">
                                <div class="info-label">
                                    <i class="bi bi-person-circle"></i>
                                    <span>Account Name</span>
                                </div>
                                <div class="info-value">{{ $donationSettings->account_name }}</div>
                            </div>

                            <!-- Account Number -->
                            <div class="info-group">
                                <div class="info-label">
                                    <i class="bi bi-credit-card"></i>
                                    <span>Account Number</span>
                                </div>
                                <div class="info-value account-number">{{ $donationSettings->account_number }}</div>
                                <button class="btn-copy" onclick="copyToClipboard('{{ $donationSettings->account_number }}')">
                                    <i class="bi bi-clipboard"></i> Copy
                                </button>
                            </div>

                            <!-- SWIFT Code -->
                            <div class="info-group">
                                <div class="info-label">
                                    <i class="bi bi-globe2"></i>
                                    <span>SWIFT Code</span>
                                </div>
                                <div class="info-value">{{ $donationSettings->swift_code ?? 'Not Provided' }}</div>
                            </div>

                            <!-- Currency Type -->
                            <div class="info-group">
                                <div class="info-label">
                                    <i class="bi bi-currency-exchange"></i>
                                    <span>Currency Type</span>
                                </div>
                                <div class="info-value">{{ $donationSettings->account_currency ?? 'USD' }}</div>
                            </div>

                            @if($donationSettings->description)
                                <div class="info-note">
                                    <i class="bi bi-info-circle"></i>
                                    <p>{{ $donationSettings->description }}</p>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="card-body-custom">
                            <div class="alert-modern-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                                <p>Bank details are currently being updated. Please check back soon or contact us directly.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="col-lg-6">
                <div class="donation-card-advanced">
                    <div class="card-header-custom">
                        <div class="card-icon">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div class="card-title-custom">
                            <h3>Get In Touch</h3>
                            <p>We're here to help and answer your questions</p>
                        </div>
                    </div>

                    <div class="card-body-custom">
                        <!-- Email Address -->
                        <div class="info-group">
                            <div class="info-label">
                                <i class="bi bi-envelope"></i>
                                <span>Email Address</span>
                            </div>
                            <div class="info-value">
                                <a href="mailto:{{ $settings->email ?? 'akero@gmail.com' }}" class="contact-link">
                                    {{ $settings->email ?? 'akero@gmail.com' }}
                                </a>
                            </div>
                        </div>

                        <!-- Phone Number -->
                        <div class="info-group">
                            <div class="info-label">
                                <i class="bi bi-telephone"></i>
                                <span>Phone Number</span>
                            </div>
                            <div class="info-value">
                                <a href="tel:{{ $settings->phone ?? '0790973525' }}" class="contact-link">
                                    {{ $settings->phone ?? '0790973525' }}
                                </a>
                            </div>
                        </div>

                        <!-- Office Address -->
                        <div class="info-group">
                            <div class="info-label">
                                <i class="bi bi-geo-alt"></i>
                                <span>Office Address</span>
                            </div>
                            <div class="info-value">{{ $settings->address ?? 'Jalalabad, Afghanistan' }}</div>
                        </div>

                        <!-- Support Buttons -->
                        <div class="support-buttons">
                            <a href="#" class="btn-outline-support">
                                <i class="bi bi-question-circle"></i> FAQ
                            </a>
                            <a href="{{ route('contact.page') }}" class="btn-support">
                                <i class="bi bi-chat-dots"></i> Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Why Your Donation Matters Section -->
        <div class="impact-section">
            <div class="section-header-advanced text-center mb-4">
                <span class="section-badge-advanced">
                    <i class="bi bi-star-fill"></i> Why It Matters
                </span>
                <h2 class="section-title-advanced">Why Your Donation Matters</h2>
                <p class="section-description-advanced">
                    Understanding the impact of your contribution
                </p>
            </div>

            <div class="impact-grid">
                <div class="row g-4">
                    <!-- Direct Impact -->
                    <div class="col-md-4">
                        <div class="impact-card">
                            <div class="impact-icon">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h4>Direct Impact</h4>
                            <p>Every dollar goes directly to programs serving vulnerable communities across Afghanistan.</p>
                        </div>
                    </div>

                    <!-- Transparency -->
                    <div class="col-md-4">
                        <div class="impact-card">
                            <div class="impact-icon">
                                <i class="bi bi-eye"></i>
                            </div>
                            <h4>Transparency</h4>
                            <p>We maintain the highest standards of financial accountability and transparency.</p>
                        </div>
                    </div>

                    <!-- Certified -->
                    <div class="col-md-4">
                        <div class="impact-card">
                            <div class="impact-icon">
                                <i class="bi bi-patch-check"></i>
                            </div>
                            <h4>Certified Organization</h4>
                            <p>AKERO Certified, Low Risk Rating (UNICEF), and PSEAH Certified organization.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Donation CTA -->
        <div class="monthly-donation-cta">
            <div class="cta-content">
                <div class="cta-icon">
                    <i class="bi bi-calendar-heart"></i>
                </div>
                <div class="cta-text">
                    <h4>Become a Monthly Donor</h4>
                    <p>Join our community of recurring donors and provide sustainable support for our programs</p>
                </div>
                <a href="#" class="btn-monthly">
                    Become Monthly Donor <i class="bi bi-arrow-right-short"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Copy Notification -->
<div id="copyNotification" class="copy-notification-advanced">
    <i class="bi bi-check-circle-fill"></i>
    Account number copied to clipboard!
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.donation-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.donation-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.donation-hero::before {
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
    font-size: 3rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 20px;
}

.hero-title .highlight {
    background: linear-gradient(135deg, #ffc107, #ffb300);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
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
    gap: 40px;
    margin-top: 40px;
    flex-wrap: wrap;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 0.85rem;
}

.stat-item i {
    color: #ffc107;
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
    font-size: 2rem;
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
    color: #dc2626;
    font-size: 1.2rem;
}

/* Donation Cards */
.donation-card-advanced {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    height: 100%;
}

.donation-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
}

.card-header-custom {
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid #eef2f6;
}

.card-icon {
    width: 55px;
    height: 55px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-icon i {
    font-size: 1.8rem;
    color: #0d6efd;
}

.card-title-custom h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
}

.card-title-custom p {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
}

.card-body-custom {
    padding: 25px;
}

/* Info Groups */
.info-group {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eef2f6;
}

.info-group:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.info-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.7rem;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.info-label i {
    font-size: 0.85rem;
}

.info-value {
    font-size: 1rem;
    font-weight: 600;
    color: #0f172a;
    word-break: break-word;
}

.account-number {
    font-family: monospace;
    font-size: 1.2rem;
    letter-spacing: 1px;
    background: #f8fafc;
    padding: 8px 12px;
    border-radius: 12px;
    display: inline-block;
}

.btn-copy {
    background: #f1f5f9;
    border: none;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    color: #0d6efd;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-left: 10px;
}

.btn-copy:hover {
    background: #0d6efd;
    color: white;
}

.contact-link {
    color: #0f172a;
    text-decoration: none;
    transition: color 0.3s ease;
}

.contact-link:hover {
    color: #0d6efd;
}

.info-note {
    background: #fef3c7;
    padding: 12px 15px;
    border-radius: 12px;
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.info-note i {
    color: #f59e0b;
    font-size: 1.1rem;
}

.info-note p {
    margin: 0;
    font-size: 0.8rem;
    color: #78350f;
}

/* Alert Warning */
.alert-modern-warning {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    padding: 20px;
    border-radius: 16px;
    display: flex;
    gap: 12px;
    align-items: center;
}

.alert-modern-warning i {
    font-size: 1.5rem;
    color: #f59e0b;
}

.alert-modern-warning p {
    margin: 0;
    font-size: 0.85rem;
    color: #78350f;
}

/* Support Buttons */
.support-buttons {
    display: flex;
    gap: 15px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.btn-outline-support {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    border-radius: 50px;
    background: transparent;
    border: 1px solid #e2e8f0;
    color: #475569;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.btn-outline-support:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

.btn-support {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    border-radius: 50px;
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.btn-support:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    color: white;
}

/* Impact Section */
.impact-section {
    margin-top: 60px;
    background: white;
    border-radius: 28px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.impact-card {
    text-align: center;
    padding: 25px;
    border-radius: 20px;
    transition: all 0.3s ease;
    height: 100%;
}

.impact-card:hover {
    background: #f8fafc;
    transform: translateY(-5px);
}

.impact-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.impact-icon i {
    font-size: 2rem;
    color: #0d6efd;
}

.impact-card h4 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
}

.impact-card p {
    font-size: 0.85rem;
    color: #64748b;
    line-height: 1.5;
    margin: 0;
}

/* Monthly Donation CTA */
.monthly-donation-cta {
    margin-top: 50px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 28px;
    padding: 40px;
    transition: transform 0.3s ease;
}

.monthly-donation-cta:hover {
    transform: translateY(-3px);
}

.cta-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 25px;
}

.cta-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cta-icon i {
    font-size: 2rem;
    color: #ffc107;
}

.cta-text {
    flex: 1;
}

.cta-text h4 {
    font-size: 1.3rem;
    font-weight: 700;
    color: white;
    margin-bottom: 8px;
}

.cta-text p {
    color: #94a3b8;
    margin-bottom: 0;
    font-size: 0.85rem;
}

.btn-monthly {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffc107;
    color: #1e2a3a;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-monthly:hover {
    background: #3a331b;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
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
        font-size: 2.5rem;
    }
    
    .section-title-advanced {
        font-size: 1.8rem;
    }
    
    .donation-card-advanced {
        margin-bottom: 25px;
    }
    
    .impact-section {
        padding: 30px;
    }
}

@media (max-width: 768px) {
    .donation-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-description {
        font-size: 1rem;
        padding: 0 20px;
    }
    
    .hero-stats {
        gap: 20px;
    }
    
    .stat-item {
        font-size: 0.75rem;
        padding: 6px 14px;
    }
    
    .section-title-advanced {
        font-size: 1.5rem;
    }
    
    .card-header-custom {
        flex-direction: column;
        text-align: center;
    }
    
    .info-value {
        font-size: 0.85rem;
    }
    
    .account-number {
        font-size: 0.9rem;
    }
    
    .cta-content {
        flex-direction: column;
        text-align: center;
    }
    
    .btn-monthly {
        width: 100%;
        justify-content: center;
    }
    
    .support-buttons {
        justify-content: center;
    }
    
    .impact-card {
        margin-bottom: 20px;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
    }
    
    .hero-title {
        font-size: 1.6rem;
    }
    
    .section-badge-advanced {
        font-size: 0.7rem;
    }
    
    .section-title-advanced {
        font-size: 1.3rem;
    }
    
    .card-icon {
        width: 45px;
        height: 45px;
    }
    
    .card-icon i {
        font-size: 1.4rem;
    }
    
    .card-title-custom h3 {
        font-size: 1.1rem;
    }
    
    .info-group {
        margin-bottom: 15px;
        padding-bottom: 12px;
    }
    
    .btn-copy {
        margin-left: 0;
        margin-top: 8px;
        display: block;
    }
    
    .support-buttons {
        flex-direction: column;
    }
    
    .btn-outline-support, .btn-support {
        width: 100%;
        justify-content: center;
    }
}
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