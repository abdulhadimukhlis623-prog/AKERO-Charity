@extends('frontend.master')
@section('home')


<link rel="stylesheet" href="{{ asset('frontend/css/leaders/leadershow.css') }}">

<!-- =========================
   HEADER
========================= -->
<section class="profile-header">
    <div class="container">
        <h4>{{ $leader->group->name }}</h4>
        <h2 class="fw-bold">{{ $leader->name }}</h2>
        <p>{{ $leader->position }}</p>
    </div>
</section>

<!-- =========================
   PROFILE CONTENT
========================= -->
<section>
    <div class="container">
        <div class="row">

            <!-- LEFT CARD -->
            <div class="col-lg-4 mb-4">
                <div class="profile-card text-center">
                    @if($leader->image)
                        <img src="{{ asset('uploads/leaders/'.$leader->image) }}">
                    @endif

                    <h5>{{ $leader->name }}</h5>
                    <p>{{ $leader->position }}</p>

                    @if($leader->email)
                        <p>Email: {{ $leader->email }}</p>
                    @endif
                    @if($leader->phone)
                        <p>Phone: {{ $leader->phone }}</p>
                    @endif

                    <a href="{{ route('leadership.index') }}"
                       class="btn btn-outline-primary">
                        Back to Leadership
                    </a>
                </div>
            </div>

            <!-- RIGHT BIOGRAPHY -->
            <div class="col-lg-8 mb-4">
                <div class="profile-card bio-card">
                    <h4>Biography</h4>
                    <p class="mt-3">
                        {!! nl2br(e($leader->biography)) !!}
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection