{{-- File: resources/views/frontend/contact/contactpage.blade.php --}}
@extends('frontend.master')

@section('home')
<div class="container py-5">
    
    {{-- Page Header --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold display-5 mb-3">Get in Touch</h2>
        <p class="text-muted lead">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
    </div>

    <div class="row g-4">
        {{-- Contact Information --}}
        <div class="col-lg-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-body p-4">
                    <h4 class="mb-4 text-primary">
                        <i class="bi bi-info-circle me-2"></i>Contact Information
                    </h4>
                    
                    <div class="contact-info-item mb-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-light p-3 rounded-circle">
                                    <i class="bi bi-geo-alt-fill fa-lg" style="color: #0d6efd;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Visit Us</h6>
                                <p class="text-muted mb-0">{{ $settings->address ?? '123 Business Street, City, Country' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-info-item mb-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-light p-3 rounded-circle">
                                    <i class="bi bi-telephone-fill fa-lg" style="color: #198754;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Call Us</h6>
                                <p class="text-muted mb-0">{{ $settings->phone ?? '+1 (555) 123-4567' }}</p>
                                <small class="text-muted">Mon-Fri 9am-6pm</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-info-item mb-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-light p-3 rounded-circle">
                                    <i class="bi bi-envelope-fill fa-lg" style="color: #0dcaf0;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Email Us</h6>
                                <p class="text-muted mb-0">{{ $settings->email ?? 'support@example.com' }}</p>
                                <small class="text-muted">We'll respond within 24 hours</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-light p-3 rounded-circle">
                                    <i class="bi bi-clock-fill fa-lg" style="color: #ffc107;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Business Hours</h6>
                                <p class="text-muted mb-0">Monday - Friday: 9:00 AM - 6:00 PM</p>
                                <p class="text-muted mb-0">Saturday: 10:00 AM - 4:00 PM</p>
                                <p class="text-muted mb-0">Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3">Follow Us</h5>
                    <div class="social-links">
                        <a href="#" class="btn btn-outline-primary me-2"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-info me-2"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="btn btn-outline-danger me-2"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Contact Form --}}
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white py-3">
                    <h4 class="mb-0">
                        <i class="bi bi-send me-2"></i>Send Us a Message
                    </h4>
                </div>
                <div class="card-body p-4">
                    
                    {{-- Success Message --}}
                    <div id="successMessage" class="alert alert-success d-none">
                        <i class="bi bi-check-circle me-2"></i>
                        <span id="successText"></span>
                    </div>
                    
                    {{-- Error Message --}}
                    <div id="errorMessage" class="alert alert-danger d-none">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <span id="errorText"></span>
                    </div>
                    
                    <form id="contactForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-person me-1"></i>Full Name *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="John Doe" required>
                                </div>
                                <small class="text-danger error" id="error_name"></small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-envelope me-1"></i>Email Address *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="john@example.com" required>
                                </div>
                                <small class="text-danger error" id="error_email"></small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-tag me-1"></i>Subject *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                                <input type="text" name="subject" id="subject" class="form-control" placeholder="What is this about?" required>
                            </div>
                            <small class="text-danger error" id="error_subject"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-chat-dots me-1"></i>Message *
                            </label>
                            <textarea name="message" id="message" class="form-control" rows="6" placeholder="Tell us more about your inquiry..." required></textarea>
                            <small class="text-danger error" id="error_message"></small>
                            <div class="text-end">
                                <small class="text-muted"><span id="charCount">0</span>/5000 characters</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="privacyPolicy" required>
                                <label class="form-check-label" for="privacyPolicy">
                                    I agree to the <a href="#" class="text-primary">Privacy Policy</a> and consent to being contacted regarding my inquiry.
                                </label>
                            </div>
                        </div>
                        
                       <button type="submit" class="btn btn-success btn-lg w-100 submit-btn-success" id="submitBtn">
    <i class="bi bi-send-check-fill me-2"></i>
    <span id="btnText">Send Message</span>
    <span id="btnSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
</button>

<style>
.submit-btn-success {
    background: linear-gradient(135deg, #198754 0%, #157347 100%);
    border: none;
    padding: 14px 20px;
    font-weight: 600;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.submit-btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(25, 135, 84, 0.4);
    background: linear-gradient(135deg, #157347 0%, #198754 100%);
}

.submit-btn-success i {
    transition: transform 0.3s ease;
}

.submit-btn-success:hover i {
    transform: translateX(5px);
}
</style>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Map Section (Optional) --}}
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-body p-0">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.2219901290355!2d-74.00369368400567!3d40.71312937933039!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a316bb7ae0b%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1644262070686!5m2!1sen!2sus" 
                            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    
    // Character counter
    $('#message').on('input', function(){
        let count = $(this).val().length;
        $('#charCount').text(count);
        
        if(count > 4500) {
            $('#charCount').addClass('text-warning');
        } else {
            $('#charCount').removeClass('text-warning');
        }
    });
    
    // Form submission
    $('#contactForm').submit(function(e){
        e.preventDefault();
        
        // Clear previous errors
        $('.error').text('');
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
            
            success: function(res){
                // Hide loading
                $('#submitBtn').prop('disabled', false);
                $('#btnText').text('Send Message');
                $('#btnSpinner').addClass('d-none');
                
                if(res.status === 'success'){
                    // Show success message
                    $('#successText').text(res.message);
                    $('#successMessage').removeClass('d-none');
                    
                    // Display reference number if available
                    if(res.reference){
                        $('#successMessage').append(`<br><small class="mt-2 d-block">Reference: <strong>${res.reference}</strong></small>`);
                    }
                    
                    // Reset form
                    $('#contactForm')[0].reset();
                    $('#charCount').text('0');
                    
                    // Scroll to success message
                    $('html, body').animate({
                        scrollTop: $('#successMessage').offset().top - 100
                    }, 500);
                    
                    // Auto-hide success message after 10 seconds
                    setTimeout(function(){
                        $('#successMessage').fadeOut();
                    }, 10000);
                }
            },
            
            error: function(err){
                // Hide loading
                $('#submitBtn').prop('disabled', false);
                $('#btnText').text('Send Message');
                $('#btnSpinner').addClass('d-none');
                
                if(err.status === 422){
                    let errors = err.responseJSON.errors;
                    
                    $.each(errors, function(key, value){
                        $('#error_' + key).text(value[0]);
                    });
                    
                    // Scroll to first error
                    $('html, body').animate({
                        scrollTop: $('.error:visible').first().offset().top - 100
                    }, 500);
                    
                } else {
                    let message = err.responseJSON?.message || 'Something went wrong. Please try again.';
                    $('#errorText').text(message);
                    $('#errorMessage').removeClass('d-none');
                }
            }
        });
    });
    
    // Real-time validation
    $('#name').on('input', function(){
        let val = $(this).val();
        if(val.length < 3) {
            $('#error_name').text('Name must be at least 3 characters');
        } else if(!/^[a-zA-Z\s]+$/.test(val)) {
            $('#error_name').text('Name can only contain letters and spaces');
        } else {
            $('#error_name').text('');
        }
    });
    
    $('#email').on('input', function(){
        let val = $(this).val();
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(val)) {
            $('#error_email').text('Please enter a valid email address');
        } else {
            $('#error_email').text('');
        }
    });
    
    $('#subject').on('input', function(){
        let val = $(this).val();
        if(val.length < 5) {
            $('#error_subject').text('Subject must be at least 5 characters');
        } else {
            $('#error_subject').text('');
        }
    });
    
    $('#message').on('input', function(){
        let val = $(this).val();
        if(val.length < 10) {
            $('#error_message').text('Message must be at least 10 characters');
        } else {
            $('#error_message').text('');
        }
    });
});
</script>
@endsection