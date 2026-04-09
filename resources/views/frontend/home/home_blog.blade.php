
<link rel="stylesheet" href="{{ asset('frontend/css/blog/index.css') }}">

<div class="container blog-page py-5">

    <!-- PAGE TITLE (same style) -->
    <div class="text-center blog-header">
        <h1>Blog</h1>
        <p>
            Discover the latest news, stories, and insights from our work
        </p>
    </div>

    <hr class="blog-divider">


    <!-- BLOGS -->
    <div class="row">

        @foreach($recentBlogs as $blog)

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
                            {{ $blog->user->name ?? 'Admin' }}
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

                    <a href="{{ route('blog.show',$blog->slug) }}" class="blog-btn">
                        Read Article
                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>


    <!-- VIEW ALL BUTTON (same style feel) -->
    <div class="text-center mt-3">
        <a href="{{ route('blog.index') }}" class="blog-btn" style="max-width:250px;margin:auto;">
            View All Blogs
        </a>
    </div>

</div>