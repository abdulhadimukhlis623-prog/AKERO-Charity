@extends('frontend.master')
@section('home')

<link rel="stylesheet" href="{{ asset('frontend/css/leaders/leadersindex.css') }}">

<!-- ================= HERO ================= -->
<section class="leadership-hero">
    <div class="container">
        <h1>Our Leadership</h1>
        <p>
            Guided by experienced professionals dedicated to creating positive change across Afghanistan.
            Our leadership team brings decades of expertise in humanitarian action, development,
            and organizational excellence.
        </p>
    </div>
</section>

<!-- ================= LEADERS ================= -->
<section>
<div class="container">

    @foreach($groups as $group)

        <h3 class="group-title">{{ $group->name }}</h3>

        <div class="row">
            @foreach($group->leaders as $leader)
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="{{ route('leadership.show',$leader->id) }}"
                   class="text-decoration-none text-dark">

                    <div class="leader-card">

                        <!-- IMAGE -->
                        <div class="leader-image"
                             style="background-image:url('{{ asset('uploads/leaders/'.$leader->image) }}')">
                        </div>

                        <!-- CONTENT -->
                        <div class="leader-content">
                            <h5>{{ $leader->name }}</h5>
                            <p>{{ $leader->position }}</p>

                            <span class="btn btn-primary">
                                View Profile
                            </span>
                        </div>

                    </div>

                </a>
            </div>
            @endforeach
        </div>

    @endforeach

</div>
</section>

@endsection