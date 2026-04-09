@extends('frontend.master')

@section('home')

<link rel="stylesheet" href="{{ asset('frontend/css/blog/show.css') }}">


<div class="container blog-details py-5">

<!-- BACK BUTTON -->

<a href="{{ route('blog.index') }}" class="back-btn">
<i class="bi bi-arrow-left"></i> Back to Latest
</a>


<!-- BLOG IMAGE -->

<div class="blog-image-wrapper">

<img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}">

</div>


<!-- BLOG TITLE -->

<h1 class="blog-title">

{{ $blog->title }}

</h1>



<!-- META + SHARE -->

<div class="blog-meta">

<div class="meta-left">

<span>
<i class="bi bi-person"></i>
{{ $blog->user->name }}
</span>

<span>
<i class="bi bi-calendar3"></i>
{{ $blog->published_at->format('M d, Y') }}
</span>

<span>
<i class="bi bi-clock"></i>
{{ $blog->reading_time }} min read
</span>

</div>


<div class="meta-right">

<span class="share-text">Share</span>

<a target="_blank"
href="https://wa.me/?text={{ url()->current() }}">

<i class="bi bi-whatsapp"></i>

</a>

<a target="_blank"
href="https://twitter.com/intent/tweet?url={{ url()->current() }}">

<i class="bi bi-twitter-x"></i>

</a>

<a target="_blank"
href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}">

<i class="bi bi-facebook"></i>

</a>

<a target="_blank"
href="https://www.linkedin.com/shareArticle?url={{ url()->current() }}">

<i class="bi bi-linkedin"></i>

</a>

</div>

</div>



<hr class="blog-divider">


<!-- BLOG CONTENT -->

<div class="blog-content">

{!! $blog->content !!}

</div>


</div>

@endsection