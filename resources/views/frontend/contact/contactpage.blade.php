{{-- File: resources/views/frontend/contact/contactpage.blade.php --}}
@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Contact Page -->
<div class="contact-page-advanced">
    <!-- Hero Section -->
    <div class="contact-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-chat-dots-fill"></i> Get in Touch
                    </div>
                    <h1 class="hero-title">Contact Us</h1>
                    <p class="hero-description">
                        We'd love to hear from you. Send us a message and we'll respond as soon as possible.
                        Your feedback, inquiries, and suggestions are valuable to us.
                    </p>
                    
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
        <div class="row g-5">
            <!-- Contact Information Cards -->
            <div class="col-lg-4">
                <div class="contact-info-card-advanced">
                    <div class="info-header">
                        <div class="info-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <h4>Contact Information</h4>
                        <p>Reach out to us through any of the following channels</p>
                    </div>

                    <!-- Address -->
                    <div class="contact-item-advanced">
                        <div class="item-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="item-content">
                            <h6>Visit Us</h6>
                            <p>{{ $settings->address ?? '123 Business Street, Kabul, Afghanistan' }}</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="contact-item-advanced">
                        <div class="item-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="item-content">
                            <h6>Call Us</h6>
                            <p>{{ $settings->phone ?? '+93 700 123 456' }}</p>
                            <small>Mon-Fri 9am-6pm</small>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-item-advanced">
                        <div class="item-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="item-content">
                            <h6>Email Us</h6>
                            <p>{{ $settings->email ?? 'info@organization.org' }}</p>
                            <small>We'll respond within 24 hours</small>
                        </div>
                    </div>

                    <!-- Hours -->
                 

                    <!-- Social Links -->
                    <div class="social-section">
                        <h6>Follow Us</h6>
                        <div class="social-links-advanced">
                            <a href="#" class="social-link facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="social-link twitter"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="social-link instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="social-link linkedin"><i class="bi bi-linkedin"></i></a>
                            <a href="#" class="social-link youtube"><i class="bi bi-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="contact-form-card-advanced">
                    <div class="form-header">
                        <div class="form-icon">
                            <i class="bi bi-send-check-fill"></i>
                        </div>
                        <div class="form-title">
                            <h3 style="color: white;">Send Us a Message</h3>
                            <p>Fill out the form below and we'll get back to you as soon as possible</p>
                        </div>
                    </div>

                    <!-- Success Message -->
                    <div id="successMessage" class="alert alert-success-custom d-none">
                        <i class="bi bi-check-circle-fill"></i>
                        <span id="successText"></span>
                    </div>

                    <!-- Error Message -->
                    <div id="errorMessage" class="alert alert-error-custom d-none">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span id="errorText"></span>
                    </div>

                    <form id="contactForm" class="contact-form-advanced">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-group-advanced">
                                    <label class="form-label-advanced">
                                        <i class="bi bi-person"></i> Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" id="name" class="form-control-advanced" placeholder="Enter your full name" required>
                                    <small class="error-text" id="error_name"></small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group-advanced">
                                    <label class="form-label-advanced">
                                        <i class="bi bi-envelope"></i> Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="email" id="email" class="form-control-advanced" placeholder="your@email.com" required>
                                    <small class="error-text" id="error_email"></small>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group-advanced">
                                    <label class="form-label-advanced">
                                        <i class="bi bi-tag"></i> Subject <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="subject" id="subject" class="form-control-advanced" placeholder="What is this about?" required>
                                    <small class="error-text" id="error_subject"></small>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group-advanced">
                                    <label class="form-label-advanced">
                                        <i class="bi bi-chat-dots"></i> Message <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="message" id="message" class="form-control-advanced" rows="5" placeholder="Tell us more about your inquiry..." required></textarea>
                                    <div class="char-counter">
                                        <i class="bi bi-pencil"></i>
                                        <span id="charCount">0</span>/5000 characters
                                    </div>
                                    <small class="error-text" id="error_message"></small>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="privacy-check">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="privacyPolicy" required>
                                        <label class="form-check-label" for="privacyPolicy">
                                            I agree to the <a href="#" class="privacy-link">Privacy Policy</a> and consent to being contacted regarding my inquiry.
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn-submit-advanced" id="submitBtn">
                                    <i class="bi bi-send-check-fill"></i>
                                    <span id="btnText">Send Message</span>
                                    <span id="btnSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                                    <i class="bi bi-arrow-right-short"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <div class="map-card-advanced">
                <div class="map-header">
                    <i class="bi bi-geo-alt-fill"></i>
                    <h5>Find Us Here</h5>
                </div>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.2219901290355!2d-74.00369368400567!3d40.71312937933039!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a316bb7ae0b%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1644262070686!5m2!1sen!2sus" 
                            width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.contact-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.contact-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 70px 0 100px;
    color: white;
    overflow: hidden;
}

.contact-hero::before {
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
    font-size: 3rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 20px;
}

.hero-description {
    font-size: 1.1rem;
    color: #cbd5e1;
    max-width: 650px;
    margin: 0 auto;
    line-height: 1.6;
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

/* Contact Info Card */
.contact-info-card-advanced {
    background: white;
    border-radius: 28px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    height: 100%;
    transition: all 0.3s ease;
}

.contact-info-card-advanced:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
}

.info-header {
    text-align: center;
    margin-bottom: 30px;
}

.info-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.info-icon i {
    font-size: 2rem;
    color: #0d6efd;
}

.info-header h4 {
    font-size: 1.3rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}

.info-header p {
    color: #64748b;
    font-size: 0.85rem;
}

/* Contact Items */
.contact-item-advanced {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #eef2f6;
}

.contact-item-advanced:last-child {
    border-bottom: none;
}

.item-icon {
    width: 45px;
    height: 45px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.item-icon i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.item-content h6 {
    font-size: 0.85rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
}

.item-content p {
    font-size: 0.85rem;
    color: #475569;
    margin-bottom: 2px;
}

.item-content small {
    font-size: 0.7rem;
    color: #94a3b8;
}

/* Social Section */
.social-section {
    margin-top: 25px;
    text-align: center;
}

.social-section h6 {
    font-size: 0.9rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 12px;
}

.social-links-advanced {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}

.social-link {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-decoration: none;
}

.social-link.facebook {
    background: #1877F2;
    color: white;
}

.social-link.twitter {
    background: #000000;
    color: white;
}

.social-link.instagram {
    background: linear-gradient(135deg, #833AB4, #FD1D1D, #FCAF45);
    color: white;
}

.social-link.linkedin {
    background: #0077B5;
    color: white;
}

.social-link.youtube {
    background: #FF0000;
    color: white;
}

.social-link:hover {
    transform: translateY(-3px);
    filter: brightness(1.05);
}

/* Contact Form Card */
.contact-form-card-advanced {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 30px;
    color: white;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.form-icon {
    width: 65px;
    height: 65px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-icon i {
    font-size: 1.8rem;
    color: #ffc107;
}

.form-title h3 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.form-title p {
    font-size: 0.85rem;
    color: #94a3b8;
    margin: 0;
}

/* Form Styling */
.contact-form-advanced {
    padding: 35px;
}

.form-group-advanced {
    margin-bottom: 0;
}

.form-label-advanced {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 8px;
    color: #0f172a;
    display: block;
}

.form-label-advanced i {
    margin-right: 5px;
    color: #0d6efd;
}

.form-control-advanced {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.form-control-advanced:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

textarea.form-control-advanced {
    resize: vertical;
}

/* Error Text */
.error-text {
    font-size: 0.7rem;
    color: #dc2626;
    display: block;
    margin-top: 5px;
}

/* Character Counter */
.char-counter {
    text-align: right;
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 5px;
}

.char-counter i {
    margin-right: 3px;
}

/* Privacy Check */
.privacy-check {
    margin: 10px 0;
}

.privacy-check .form-check-label {
    font-size: 0.8rem;
    color: #475569;
}

.privacy-link {
    color: #0d6efd;
    text-decoration: none;
}

.privacy-link:hover {
    text-decoration: underline;
}

/* Submit Button */
.btn-submit-advanced {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    padding: 14px 28px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-submit-advanced:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(13, 110, 253, 0.3);
}

/* Alerts */
.alert-success-custom {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
    border-left: 4px solid #10b981;
    border-radius: 16px;
    padding: 15px 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-error-custom {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b;
    border-left: 4px solid #ef4444;
    border-radius: 16px;
    padding: 15px 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Map Section */
.map-section {
    margin-top: 50px;
}

.map-card-advanced {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.map-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 20px 25px;
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    border-bottom: 1px solid #eef2f6;
}

.map-header i {
    font-size: 1.3rem;
    color: #0d6efd;
}

.map-header h5 {
    margin: 0;
    font-weight: 700;
    color: #0f172a;
}

.map-container {
    overflow: hidden;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .contact-info-card-advanced {
        margin-bottom: 30px;
    }
}

@media (max-width: 768px) {
    .contact-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-description {
        font-size: 1rem;
        padding: 0 20px;
    }
    
    .form-header {
        flex-direction: column;
        text-align: center;
        padding: 25px;
    }
    
    .contact-form-advanced {
        padding: 25px;
    }
    
    .btn-submit-advanced {
        width: 100%;
    }
    
    .social-links-advanced {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
    }
    
    .hero-title {
        font-size: 1.6rem;
    }
    
    .info-header h4 {
        font-size: 1.1rem;
    }
    
    .form-title h3 {
        font-size: 1.1rem;
    }
    
    .contact-item-advanced {
        gap: 12px;
    }
    
    .item-icon {
        width: 40px;
        height: 40px;
    }
    
    .social-link {
        width: 34px;
        height: 34px;
    }
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    
    // Character counter
    $('#message').on('input', function() {
        let count = $(this).val().length;
        $('#charCount').text(count);
        
        if (count > 4500) {
            $('#charCount').addClass('text-warning');
        } else {
            $('#charCount').removeClass('text-warning');
        }
    });
    
    // Real-time validation
    $('#name').on('input', function() {
        let val = $(this).val();
        if (val.length < 3 && val.length > 0) {
            $('#error_name').text('Name must be at least 3 characters');
        } else if (!/^[a-zA-Z\s]+$/.test(val) && val.length > 0) {
            $('#error_name').text('Name can only contain letters and spaces');
        } else {
            $('#error_name').text('');
        }
    });
    
    $('#email').on('input', function() {
        let val = $(this).val();
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(val) && val.length > 0) {
            $('#error_email').text('Please enter a valid email address');
        } else {
            $('#error_email').text('');
        }
    });
    
    $('#subject').on('input', function() {
        let val = $(this).val();
        if (val.length < 5 && val.length > 0) {
            $('#error_subject').text('Subject must be at least 5 characters');
        } else {
            $('#error_subject').text('');
        }
    });
    
    $('#message').on('input', function() {
        let val = $(this).val();
        if (val.length < 10 && val.length > 0) {
            $('#error_message').text('Message must be at least 10 characters');
        } else {
            $('#error_message').text('');
        }
    });
    
    // Form submission
    $('#contactForm').submit(function(e) {
        e.preventDefault();
        
        // Clear previous errors
        $('.error-text').text('');
        $('#successMessage, #errorMessage').addClass('d-none');
        
        // Show loading state
        $('#submitBtn').prop('disabled', true);
        $('#btnText').text('Sending...');
        $('#btnSpinner').removeClass('d-none');
        
        let formData = $(this).serialize();
        
        $.ajax({
            url: "{{ route('contact.store') }}",
            type: "POST",
            data: formData,
            dataType: 'json',
            
            success: function(res) {
                $('#submitBtn').prop('disabled', false);
                $('#btnText').text('Send Message');
                $('#btnSpinner').addClass('d-none');
                
                if (res.status === 'success') {
                    $('#successText').text(res.message);
                    $('#successMessage').removeClass('d-none');
                    
                    if (res.reference) {
                        $('#successMessage').append(`<br><small class="mt-2 d-block">Reference: <strong>${res.reference}</strong></small>`);
                    }
                    
                    $('#contactForm')[0].reset();
                    $('#charCount').text('0');
                    
                    $('html, body').animate({
                        scrollTop: $('#successMessage').offset().top - 100
                    }, 500);
                    
                    setTimeout(function() {
                        $('#successMessage').fadeOut(500);
                    }, 10000);
                }
            },
            
            error: function(err) {
                $('#submitBtn').prop('disabled', false);
                $('#btnText').text('Send Message');
                $('#btnSpinner').addClass('d-none');
                
                if (err.status === 422) {
                    let errors = err.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('#error_' + key).text(value[0]);
                    });
                    
                    $('html, body').animate({
                        scrollTop: $('.error-text:visible').first().offset().top - 100
                    }, 500);
                } else {
                    let message = err.responseJSON?.message || 'Something went wrong. Please try again.';
                    $('#errorText').text(message);
                    $('#errorMessage').removeClass('d-none');
                }
            }
        });
    });
});
</script>

@endsection