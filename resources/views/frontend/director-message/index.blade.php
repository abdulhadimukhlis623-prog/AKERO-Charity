@extends('frontend.master')
@section('home')


@php
    $leader = optional($message)->leader;
@endphp
<link rel="stylesheet" href="{{ asset('frontend/css/directormessage.css') }}">

<!-- ================= HERO ================= -->
<section class="director-hero text-center">
    <div class="container">
        <h1 class="fw-bold mb-3">Message from the Director</h1>
        <p class="lead">
            A Message of Hope, Resilience, and Commitment to the People of Afghanistan
        </p>
    </div>
</section>

<!-- ================= CONTENT ================= -->
<section class="director-content section-gap pb-5">
    <div class="container">
        <div class="row g-4 align-items-start">

            <!-- LEFT CARD -->
            <div class="col-lg-4 d-flex">
                <div class="card director-card shadow mx-auto p-4">

                    <div class="text-center p-4">
                        @if($leader && $leader->image)
                            <img src="{{ asset('uploads/leaders/'.$leader->image) }}" class="director-img mb-3">
                        @else
                            <img src="{{ asset('images/default-avatar.png') }}" class="director-img mb-3">
                        @endif

                        <div class="director-name mt-2">
                            {{ $leader->name ?? '' }}
                        </div>

                        <div class="director-position mb-3">
                            {{ $leader->position ?? '' }}
                        </div>

                        <p class="text-muted small">
                            {{ Str::limit($leader->biography ?? '', 170) }}
                        </p>
                    </div>

                    <div class="director-stats p-4">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <h4 class="text-primary">20+</h4>
                                <small>Years of Service</small>
                            </div>
                            <div class="col-6 mb-3">
                                <h4 class="text-primary">34</h4>
                                <small>Provinces Reached</small>
                            </div>
                            <div class="col-6">
                                <h4 class="text-primary">17M+</h4>
                                <small>Beneficiaries</small>
                            </div>
                            <div class="col-6">
                                <h4 class="text-primary">250+</h4>
                                <small>Projects</small>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT CARD -->
            <div class="col-lg-8">
                <div class="card message-card shadow border-0 p-5 h-100">

                    <h3 class="fw-bold mb-3">{{ $message->title ?? '' }}</h3>
                    <hr>
                    <div class="message-body mb-4">
                        {!! nl2br(e($message->message ?? '')) !!}
                    </div>
                    <hr>

                    <div class="mt-4">
                        <p class="mb-1">With gratitude and hope,</p>
                        <h5 class="fw-bold mb-0">{{ $leader->name ?? '' }}</h5>
                        <p class="mb-0">{{ $leader->position ?? '' }}</p>
                        <p class="text-primary">{{ $leader->email ?? '' }}</p>
                    </div>

                    <div class="connect-box mt-5 p-4 text-center rounded-4">
                        <h5 class="fw-bold mb-2">Connect With Us</h5>
                        <p class="text-muted mb-3">
                            Have questions or want to collaborate? We are always ready.
                        </p>

                        <div class="connect-buttons">
                            @if($leader && $leader->email)
                                <a href="mailto:{{ $leader->email }}" class="connect-btn email-btn">
                                    Email the Director
                                </a>
                            @endif
                            <a href="{{ url('/contact') }}" class="connect-btn contact-btn">
                                Contact Form
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection