@extends('frontend.master')

@section('home')

<div class="container py-5">

    <!-- GENERAL HEADER -->
    <div class="mb-5">
<h2 class="fw-bold d-inline-block px-4 py-2 text-white bg-success rounded-pill shadow contact-btn">
    Contact Us
</h2>

<style>
.contact-btn {
    transition: all 0.3s ease;
    cursor: pointer;
}

.contact-btn:hover {
    background-color: #198754; /* darker green */
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
</style>
        <p class="text-muted">Send us a message — we're happy to help.</p>
    </div>

    <div class="row justify-content-center align-items-start">

        <!-- LEFT SIDE (CONTACT INFO) -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-body">

                    <h4 class="mb-3 text-primary">Get In Touch</h4>

                    <p class="text-muted small">
                        Have questions or want to learn more about our work? We're here to help.
                    </p>

                    @php
                        $settings = DB::table('site_settings')->first();
                    @endphp

                    <div class="mb-3 d-flex align-items-start">
                        <i class="bi bi-envelope-fill text-primary fs-5 me-3"></i>
                        <div>
                            <strong>Email</strong><br>
                            <span>{{ $settings->email ?? 'example@gmail.com' }}</span>
                        </div>
                    </div>

                    <div class="mb-3 d-flex align-items-start">
                        <i class="bi bi-telephone-fill text-success fs-5 me-3"></i>
                        <div>
                            <strong>Phone</strong><br>
                            <span>{{ $settings->phone ?? '+123456789' }}</span>
                        </div>
                    </div>

                    <div class="mb-2 d-flex align-items-start">
                        <i class="bi bi-geo-alt-fill text-danger fs-5 me-3"></i>
                        <div>
                            <strong>Address</strong><br>
                            <span>{{ $settings->address ?? 'Your Address Here' }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- RIGHT SIDE (FORM) -->
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Send Message</h4>
                </div>

                <div class="card-body">

                    <!-- SUCCESS ALERT -->
                    <div id="successMessage" class="alert alert-success d-none"></div>

                    <form id="contactForm">
                        @csrf

                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" id="name" class="form-control">
                            <small class="text-danger error" id="error_name"></small>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="email" class="form-control">
                            <small class="text-danger error" id="error_email"></small>
                        </div>

                        <div class="mb-3">
                            <label>Subject</label>
                            <input type="text" name="subject" id="subject" class="form-control">
                            <small class="text-danger error" id="error_subject"></small>
                        </div>

                        <div class="mb-3">
                            <label>Message</label>
                            <textarea name="message" id="message" class="form-control"></textarea>
                            <small class="text-danger error" id="error_message"></small>
                        </div>

                        <button class="btn btn-primary w-100">Send</button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<!-- BOOTSTRAP ICONS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    $('#contactForm').submit(function(e){
        e.preventDefault();

        $('.error').text('');
        $('#successMessage').addClass('d-none');

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('contact.store') }}",
            type: "POST",
            data: formData,

            success: function(res){
                $('#successMessage')
                    .removeClass('d-none')
                    .text(res.message);

                $('#contactForm')[0].reset();

                $('html, body').animate({
                    scrollTop: $('#successMessage').offset().top - 100
                }, 500);
            },

            error: function(err){
                if(err.status === 422){
                    let errors = err.responseJSON.errors;

                    $.each(errors, function(key, value){
                        $('#error_' + key).text(value[0]);
                    });
                } else {
                    alert('Something went wrong!');
                    console.log(err);
                }
            }
        });
    });

});
</script>

@endsection
