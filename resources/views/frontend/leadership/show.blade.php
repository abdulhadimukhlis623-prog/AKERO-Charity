@extends('frontend.master')

@section('home')
<link rel="stylesheet" href="{{ asset('frontend/css/leaders/leadershow.css') }}">

<!-- =========================
   HEADER SECTION
========================= -->
<section class="profile-header">
    <div class="container">
        <div class="header-content text-center">
            <span class="group-badge">{{ $leader->group->name }}</span>
            <h1 class="leader-name-title display-3 fw-bold mt-3">{{ $leader->name }}</h1>
            <p class="leader-position-title lead">{{ $leader->position }}</p>
            <div class="title-divider"></div>
        </div>
    </div>
</section>

<!-- =========================
   PROFILE CONTENT SECTION
========================= -->
<section class="profile-content-section">
    <div class="container">
        <div class="row g-4">

            <!-- LEFT CARD - PROFILE INFO -->
            <div class="col-lg-4">
                <div class="profile-card profile-info-card text-center">
                    <div class="profile-image-wrapper">
                        @if($leader->image)
                            <img src="{{ asset('uploads/leaders/'.$leader->image) }}" alt="{{ $leader->name }}" class="profile-image">
                        @else
                            <div class="profile-image-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        @endif
                    </div>

                    <h3 class="profile-name">{{ $leader->name }}</h3>
                    <p class="profile-position">{{ $leader->position }}</p>

                    <div class="profile-divider"></div>

                    <div class="profile-contact">
                        @if($leader->email)
                            <div class="contact-item">
                                <i class="bi bi-envelope-fill"></i>
                                <a href="mailto:{{ $leader->email }}">{{ $leader->email }}</a>
                            </div>
                        @endif
                        
                        @if($leader->phone)
                            <div class="contact-item">
                                <i class="bi bi-telephone-fill"></i>
                                <a href="tel:{{ $leader->phone }}">{{ $leader->phone }}</a>
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('leadership.index') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Back to Leadership
                    </a>
                </div>
            </div>

            <!-- RIGHT CARD - BIOGRAPHY -->
            <div class="col-lg-8">
                <div class="profile-card bio-card">
                    <div class="bio-header">
                        <i class="bi bi-journal-bookmark-fill"></i>
                        <h4>Biography</h4>
                    </div>
                    <div class="bio-content">
                        <p class="bio-text">
                            {!! nl2br(e($leader->biography)) !!}
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection