<section class="ftco-gallery py-5">
    <div class="container">
        {{-- Section Header --}}
        <div class="row mb-4">
            <div class="col text-center">
                <h2 class="section-title">Our Gallery</h2>
                <p>Check out our latest projects and events.</p>
            </div>
        </div>

        {{-- Gallery Images --}}
        @foreach($galleries->chunk(4) as $galleryChunk)
        <div class="d-md-flex mb-4">
            @foreach($galleryChunk as $gallery)
                @foreach($gallery->images as $image)
                    <a href="{{ asset($image) }}" 
                       class="gallery image-popup d-flex justify-content-center align-items-center img ftco-animate"
                       style="background-image: url('{{ asset($image) }}');"
                       title="Project: {{ $gallery->project->title ?? 'N/A' }} | Category: {{ $gallery->category->name ?? 'N/A' }}">
                        <div class="overlay d-flex justify-content-center align-items-center">
                            <div class="text-center text-white">
                                <h6 class="mb-0">{{ $gallery->project->title ?? '' }}</h6>
                                <small>{{ $gallery->category->name ?? '' }}</small>
                            </div>
                            <div class="icon d-flex justify-content-center align-items-center">
                                <span class="icon-search"></span>
                            </div>
                        </div>
                    </a>
                @endforeach
            @endforeach
        </div>
        @endforeach
    </div>
</section>

<style>
/* Overlay for hover info */
.ftco-gallery a .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: 0.3s;
    background: rgba(0,0,0,0.5);
}

.ftco-gallery a:hover .overlay {
    opacity: 1;
}

.ftco-gallery a .overlay .text-center {
    text-align: center;
}

.ftco-gallery a .overlay .text-white h6,
.ftco-gallery a .overlay .text-white small {
    color: #fff;
}
</style>