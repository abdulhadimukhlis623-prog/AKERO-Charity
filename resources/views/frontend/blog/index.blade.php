@extends('frontend.master')

@section('home')

<link rel="stylesheet" href="{{ asset('frontend/css/blog/index.css') }}">

<div class="container blog-page py-5">

<!-- PAGE TITLE -->

<div class="text-center blog-header">

<h1>Blog</h1>

<p>
Discover the latest news, stories, and insights from our work across Afghanistan
</p>

</div>

<hr class="blog-divider">


<div class="row">

<!-- LATEST BLOG -->

@if($latestBlog)

<div class="col-lg-8 mb-4">

<div class="blog-card featured">

<a href="{{ route('blog.show',$latestBlog->slug) }}">

<img src="{{ asset('storage/'.$latestBlog->image) }}">

</a>

<div class="blog-body">

<h2>

<a href="{{ route('blog.show',$latestBlog->slug) }}">
{{ $latestBlog->title }}
</a>

</h2>

<p>
{{ Str::limit(strip_tags($latestBlog->content),150) }}
</p>

<div class="blog-meta">

<span>
<i class="bi bi-person"></i>
{{ $secondBlog->user->name }}
</span>

<span>
<i class="bi bi-calendar3"></i>
{{ $secondBlog->published_at->format('M d, Y') }}
</span>

<span>
<i class="bi bi-clock"></i>
{{ $secondBlog->reading_time }} min read
</span>

</div>

<a href="{{ route('blog.show',$latestBlog->slug) }}" class="blog-btn">
Read Article
</a>

</div>

</div>

</div>

@endif



<!-- SECOND BLOG -->

@if($secondBlog)

<div class="col-lg-4 mb-4">

<div class="blog-card">

<a href="{{ route('blog.show',$secondBlog->slug) }}">

<img src="{{ asset('storage/'.$secondBlog->image) }}">

</a>

<div class="blog-body">

<h4>

<a href="{{ route('blog.show',$secondBlog->slug) }}">
{{ $secondBlog->title }}
</a>

</h4>

<p>
{{ Str::limit(strip_tags($secondBlog->content),100) }}
</p>
<div class="blog-meta">

<span>
<i class="bi bi-person"></i>
{{ $secondBlog->user->name }}
</span>

<span>
<i class="bi bi-calendar3"></i>
{{ $secondBlog->published_at->format('M d, Y') }}
</span>

<span>
<i class="bi bi-clock"></i>
{{ $secondBlog->reading_time }} min read
</span>

</div>

<a href="{{ route('blog.show',$secondBlog->slug) }}" class="blog-btn">
Read Article
</a>

</div>

</div>

</div>

@endif

</div>



<!-- OTHER BLOGS -->

<div class="row mt-4">

@foreach($otherBlogs as $blog)

<div class="col-lg-4 col-md-6 mb-4">

<div class="blog-card">

<a href="{{ route('blog.show',$blog->slug) }}">

<img src="{{ asset('storage/'.$blog->image) }}">

</a>

<div class="blog-body">

<h5>

<a href="{{ route('blog.show',$blog->slug) }}">
{{ $blog->title }}
</a>

</h5>

<p>
{{ Str::limit(strip_tags($blog->content),90) }}
</p>

<div class="blog-meta">

<span>
<i class="bi bi-person"></i>
{{ $secondBlog->user->name }}
</span>

<span>
<i class="bi bi-calendar3"></i>
{{ $secondBlog->published_at->format('M d, Y') }}
</span>

<span>
<i class="bi bi-clock"></i>
{{ $secondBlog->reading_time }} min read
</span>

</div>

<a href="{{ route('blog.show',$blog->slug) }}" class="blog-btn">
Read Article
</a>

</div>

</div>

</div>

@endforeach

</div>


</div>

@endsection