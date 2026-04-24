@extends('frontend.master')

@section('home')

{{-- Hero Section --}}
@include('frontend.home.hero')


{{-- Impact Counter + Quick Actions --}}
<section class="ftco-counter ftco-intro" id="section-counter">
    <div class="container">
        <div class="row no-gutters">

            {{-- Counter --}}
            <div class="col-md-5 d-flex justify-content-center counter-wrap ftco-animate">
                <div class="block-18 color-1 align-items-stretch">
                    <div class="text text-center">
                        <span>Served Over</span>
                        <strong class="number" data-number="{{ $totalBeneficiaries }}">0</strong>
                        <span>
                            Beneficiaries in Afghanistan through our services in 
                            Education, Health, Social, and Agriculture
                        </span>
                    </div>
                </div>
            </div>

            {{-- Donation --}}
            <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                <div class="block-18 color-2 align-items-stretch">
                    <div class="text">
                        <h3 class="mb-4">Make a Donation</h3>
                        <p>
                            Your support helps us deliver education, healthcare, agriculture, 
                            and social services across Afghanistan.
                        </p>
                        <p>
                           <a href="{{route('donation.index')}}" class="btn btn-white px-3 py-2 mt-2 d-inline-flex align-items-center gap-2">
    <i class="bi bi-heart-fill text-danger"></i>
    Donate Now
    <i class="bi bi-arrow-right"></i>
</a>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Volunteer --}}
            <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                <div class="block-18 color-3 align-items-stretch">
                    <div class="text">
                        <h3 class="mb-4">Be a Volunteer</h3>
                        <p>
                            Join our volunteers and make a real difference in communities 
                            across Afghanistan.
                        </p>
                        <p>
                            <a href="{{route('contact.page')}}" class="btn btn-white px-3 py-2 mt-2">
                                Contact Us
                            </a>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@include('frontend.home.who_we_are')

{{-- Services (Important – comes early) --}}


{{-- Categories / Programs --}}
@include('frontend.home.categories')

{{-- Reports / Projects --}}
@include('frontend.home.reports')


{{-- Gallery --}}
@include('frontend.home.gallery')


{{-- Blog / News --}}
@include('frontend.home.home_blog')


{{-- Donors / Partners (Trust at end) --}}
@include('frontend.home.donors')


{{-- Loader --}}
<div id="ftco-loader" class="show fullscreen">
    <svg class="circular" width="48px" height="48px">
        <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/>
        <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/>
    </svg>
</div>
@include('frontend.home.services')

@endsection