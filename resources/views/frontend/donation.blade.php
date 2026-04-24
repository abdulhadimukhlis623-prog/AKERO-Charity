@extends('frontend.master')

@section('home')
<div class="donation-page py-5">
    <div class="container">

        {{-- Hero / Header Section with Intrastion Sentence --}}
        <div class="text-center mb-5 pb-3">
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-3" style="background: #f8f9fa;">
                <i class="bi bi-heart-fill text-danger"></i>
                <span class="fw-semibold">Support Our Cause</span>
            </div>
            <h1 class="display-4 fw-bold mb-3">Make a <span style="color: #0d6efd;">Difference</span> Today</h1>
            <p class="lead text-secondary mx-auto" style="max-width: 700px;">
                Your generous donation helps us continue our mission. Every contribution, no matter the size, creates a lasting impact in the lives of those we serve.
            </p>
            <div class="d-flex align-items-center justify-content-center gap-3 mt-3">
                <i class="bi bi-shield-check text-success"></i>
                <span class="text-muted">100% Secure Donation</span>
                <i class="bi bi-dot text-muted"></i>
                <i class="bi bi-receipt text-success"></i>
                <span class="text-muted">Tax Receipt Available</span>
            </div>
        </div>

        {{-- Two Columns: Bank Info Card & Contact Info Card --}}
        <div class="row g-4 mb-4">
            {{-- Bank Donation Information Card --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4 p-xl-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <i class="bi bi-bank2 fs-1 text-dark"></i>
                            <div>
                                <h3 class="fw-bold mb-0">Bank Transfer Details</h3>
                                <p class="text-muted small mb-0">Direct bank transfer information</p>
                            </div>
                        </div>

                        @if($donationSettings)
                            <div class="bank-details">
                                {{-- Bank Name --}}
                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-building text-muted"></i>
                                        <span class="text-muted small text-uppercase fw-semibold">Bank Name</span>
                                    </div>
                                    <div class="fs-5 fw-bold ps-3 border-start border-3 border-dark">
                                        {{ $donationSettings->bank_name }}
                                    </div>
                                </div>

                                {{-- Account Name --}}
                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-person-circle text-muted"></i>
                                        <span class="text-muted small text-uppercase fw-semibold">Account Name</span>
                                    </div>
                                    <div class="fs-5 fw-bold ps-3 border-start border-3 border-dark">
                                        {{ $donationSettings->account_name }}
                                    </div>
                                </div>

                                {{-- Account Number --}}
                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-credit-card text-muted"></i>
                                        <span class="text-muted small text-uppercase fw-semibold">Account Number</span>
                                    </div>
                                    <div class="fs-5 fw-bold ps-3 border-start border-3 border-dark font-monospace">
                                        {{ $donationSettings->account_number }}
                                    </div>
                                </div>

                                {{-- SWIFT Code --}}
                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-globe2 text-muted"></i>
                                        <span class="text-muted small text-uppercase fw-semibold">SWIFT Code</span>
                                    </div>
                                    <div class="fs-5 fw-bold ps-3 border-start border-3 border-dark font-monospace">
                                        {{ $donationSettings->swift_code ?? 'Not Provided' }}
                                    </div>
                                </div>

                                {{-- Currency Type --}}
                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-currency-exchange text-muted"></i>
                                        <span class="text-muted small text-uppercase fw-semibold">Currency Type</span>
                                    </div>
                                    <div class="fs-5 fw-bold ps-3 border-start border-3 border-dark">
                                        {{ $donationSettings->account_currency ?? 'Not Specified' }}
                                    </div>
                                </div>

                                @if($donationSettings->description)
                                <div class="mt-4 p-3" style="background: #f8f9fa; border-radius: 12px;">
                                    <i class="bi bi-info-circle me-2 text-muted"></i>
                                    <span class="small">{{ $donationSettings->description }}</span>
                                </div>
                                @endif
                            </div>
                        @else
                            <div class="alert alert-warning">Bank details are currently being updated. Please check back soon.</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Contact Information Card --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4 p-xl-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <i class="bi bi-headset fs-1 text-dark"></i>
                            <div>
                                <h3 class="fw-bold mb-0">Get In Touch</h3>
                                <p class="text-muted small mb-0">We're here to help and answer your questions</p>
                            </div>
                        </div>

                        <div class="contact-details">
                            {{-- Email Address --}}
                            <div class="mb-4">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-envelope text-muted"></i>
                                    <span class="text-muted small text-uppercase fw-semibold">Email Address</span>
                                </div>
                                <div class="fs-5 ps-3 border-start border-3 border-dark">
                                    <a href="mailto:akero@gmail.com" class="text-dark text-decoration-none fw-semibold">
                                        akero@gmail.com
                                    </a>
                                </div>
                            </div>

                            {{-- Phone Number --}}
                            <div class="mb-4">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-telephone text-muted"></i>
                                    <span class="text-muted small text-uppercase fw-semibold">Phone Number</span>
                                </div>
                                <div class="fs-5 ps-3 border-start border-3 border-dark">
                                    <a href="tel:0790973525" class="text-dark text-decoration-none fw-semibold">
                                        0790973525
                                    </a>
                                </div>
                            </div>

                            {{-- Office Address --}}
                            <div class="mb-4">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-geo-alt text-muted"></i>
                                    <span class="text-muted small text-uppercase fw-semibold">Office Address</span>
                                </div>
                                <div class="fs-5 ps-3 border-start border-3 border-dark">
                                    Jalalabad Afghanistan
                                </div>
                            </div>
                        </div>

                        {{-- Support Buttons --}}
                        <div class="mt-4 pt-2 d-flex gap-3">
                            <a href="#" class="btn btn-outline-dark rounded-pill px-4">
                                <i class="bi bi-question-circle me-2"></i> FAQ
                            </a>
                            <a href="#" class="btn btn-dark rounded-pill px-4">
                                <i class="bi bi-chat-dots me-2"></i> Live Chat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Why Your Donation Matters Card - Full Width --}}
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-xl-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <i class="bi bi-star-fill fs-1 text-warning"></i>
                            <div>
                                <h3 class="fw-bold mb-0">Why Your Donation Matters</h3>
                                <p class="text-muted small mb-0">Understanding the impact of your contribution</p>
                            </div>
                        </div>

                        <div class="row g-4">
                            {{-- Direct Impact --}}
                            <div class="col-md-4">
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-graph-up fs-2 text-success"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold fs-5 mb-2">Direct Impact</h4>
                                        <p class="text-muted mb-0">
                                            Every dollar goes directly to programs serving vulnerable communities across Afghanistan.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Transparency --}}
                            <div class="col-md-4">
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-eye fs-2 text-info"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold fs-5 mb-2">Transparency</h4>
                                        <p class="text-muted mb-0">
                                            We maintain the highest standards of financial accountability and transparency.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Certified --}}
                            <div class="col-md-4">
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-patch-check fs-2 text-primary"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold fs-5 mb-2">Certified</h4>
                                        <p class="text-muted mb-0">
                                            AKERO Certified, Low Risk Rating (UNICEF), and PSEAH Certified organization.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Custom CSS for styling --}}
<style>
    .donation-page {
        background: #ffffff;
    }
    
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 20px !important;
        background: #ffffff;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.1) !important;
    }
    
    .border-start.border-3.border-dark {
        border-left-width: 3px !important;
        border-left-color: #212529 !important;
    }
    
    .btn-outline-dark:hover {
        background-color: #212529;
        color: white;
    }
    
    .btn-dark {
        background-color: #212529;
        border-color: #212529;
    }
    
    .btn-dark:hover {
        background-color: #000000;
        border-color: #000000;
    }

    @media (max-width: 768px) {
        .donation-page {
            padding-top: 1rem !important;
        }
        .display-4 {
            font-size: 2rem;
        }
        .card-body {
            padding: 1.5rem !important;
        }
        .fs-5 {
            font-size: 1rem !important;
        }
    }
    
    @media (max-width: 576px) {
        .d-flex.gap-3 {
            flex-direction: column;
        }
        .btn {
            width: 100%;
        }
        .row.g-4 > .col-md-4 {
            margin-bottom: 1.5rem;
        }
    }
</style>

{{-- Bootstrap Icons CDN --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endsection