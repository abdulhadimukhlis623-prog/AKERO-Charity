@extends('frontend.master')

@section('home')
<link rel="stylesheet" href="{{ asset('frontend/css/leaders/leadersindex.css') }}">

<!-- ================= HERO SECTION ================= -->
<section class="leadership-hero">
    <div class="container">
        <div class="hero-content text-center">
            <span class="ellipse-title">Our Team</span>
            <h1 class="hero-title display-3 fw-bold mt-3">Our Leadership</h1>
            <p class="hero-description lead mx-auto">
                Guided by experienced professionals dedicated to creating positive change across Afghanistan.
                Our leadership team brings decades of expertise in humanitarian action, development,
                and organizational excellence.
            </p>
        </div>
    </div>
</section>

<!-- ================= LEADERS SECTION ================= -->
<section class="leaders-section">
    <div class="container">

        @foreach($groups as $group)
        <div class="group-wrapper mb-5">
            <div class="group-header text-center mb-4">
                <span class="group-badge">{{ $group->name }}</span>
                <h2 class="group-title display-6 fw-semibold mt-2">{{ $group->name }}</h2>
                <div class="title-divider"></div>
            </div>

            <div class="row g-4">
                @foreach($group->leaders as $leader)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('leadership.show', $leader->id) }}" class="leader-card-link">
                        <div class="leader-card">
                            <!-- IMAGE -->
                            <div class="leader-image-wrapper">
                                <div class="leader-image" style="background-image:url('{{ asset('uploads/leaders/'.$leader->image) }}')">
                                    <div class="image-overlay"></div>
                                </div>
                            </div>

                            <!-- CONTENT -->
                            <div class="leader-content">
                                <div class="leader-info">
                                    <h5 class="leader-name">{{ $leader->name }}</h5>
                                    <p class="leader-position">{{ $leader->position }}</p>
                                    <div class="leader-divider"></div>
                                </div>
                                <div class="leader-action">
                                    <span class="btn-view-profile">
                                        View Profile <i class="bi bi-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

    </div>
</section>




@endsection