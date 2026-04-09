<section class="ftco-section bg-light">
    <div class="container-fluid">

        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-5 heading-section ftco-animate text-center">
                <h2 class="mb-4">Our Reports</h2>
                <p>Explore our latest reports and updates</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 ftco-animate">
                <div class="carousel-cause owl-carousel">

                    @foreach($reports as $report)
                    <div class="item">
                        <div class="cause-entry">

                            <!-- IMAGE -->
                            <a href="{{ route('reports.show',$report->id) }}"
                               class="img report-img-full"
                               style="background-image: url('{{ asset('storage/'.$report->image) }}');">
                            </a>

                            <div class="text p-3 p-md-4">

                                <!-- TITLE -->
                                <h3>
                                    <a href="{{ route('reports.show',$report->id) }}">
                                        {{ $report->title }}
                                    </a>
                                </h3>

                                <!-- DESCRIPTION -->
                                <p>
                                    {{ Str::limit($report->description,120) }}
                                </p>

                                <!-- DATE + VIEWS -->
                                <span class="donation-time mb-2 d-block">
                                    <i class="bi bi-calendar"></i>
                                    {{ $report->published_at }}
                                </span>

                                <span class="donation-time mb-3 d-block">
                                    <i class="bi bi-eye"></i>
                                    {{ $report->views }} views
                                </span>

                                <!-- AUTHOR -->
                                <small class="d-block mb-2">
                                    <i class="bi bi-person"></i>
                                    {{ $report->user->name }}
                                </small>

                                <!-- BUTTONS -->
                                <div class="d-flex justify-content-between">

                                    <a href="{{ route('reports.show',$report->id) }}"
                                       class="btn btn-sm btn-secondary">
                                        View
                                    </a>

                                    <a href="{{ route('reports.download',$report->id) }}"
                                       class="btn btn-sm btn-success">
                                        Download
                                    </a>

                                </div>

                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>

    </div>
</section>
<style>
/* ================= CARD CONTAINER ================= */
.cause-entry {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    width: 100%;
}

/* ================= CARD HOVER EFFECT ================= */
.cause-entry:hover {
    /* Remove transform to stop movement */
    transform: none; 
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

/* ================= IMAGE ================= */
.report-img-full {
    width: 100%;
    height: 200px; /* fixed height for all cards */
    background-size: contain !important; /* full image, no crop */
    background-position: center center;
    background-repeat: no-repeat;
    background-color: #f8f9fa;
    flex-shrink: 0; /* prevent shrinking */
}

/* ================= TEXT SECTION ================= */
.cause-entry .text {
    padding: 15px 20px;
    flex-grow: 1; /* fill remaining space to make card height equal */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* ================= TITLE ================= */
.cause-entry h3 a {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    text-decoration: none;
}

.cause-entry h3 a:hover {
    color: #0d6efd;
}

/* ================= DESCRIPTION ================= */
.cause-entry p {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    margin-bottom: 10px;
    flex-grow: 1; /* make description take space so buttons stay at bottom */
}

/* ================= META INFO ================= */
.donation-time,
.cause-entry small {
    font-size: 13px;
    color: #888;
    display: block;
    margin-bottom: 5px;
}

/* ================= BUTTONS ================= */
.cause-entry .btn {
    border-radius: 20px;
    font-size: 13px;
    padding: 5px 12px;
    margin-top: 5px;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .report-img-full {
        height: 150px;
    }
}

@media (max-width: 576px) {
    .report-img-full {
        height: 130px;
    }
    .cause-entry h3 a {
        font-size: 16px;
    }
    .cause-entry p {
        font-size: 13px;
    }
}

/* ================= CAROUSEL ITEM FIX ================= */
.carousel-cause .item {
    display: flex;
    justify-content: center;
}

/* Make sure all cards have same height dynamically */
</style>

<script>
$(document).ready(function(){

    // ================= Owl Carousel Init =================
    $('.carousel-cause').owlCarousel({
        loop:true,
        margin:20,
        nav:false,
        dots:true,
        autoplay:true,
        autoplayTimeout:3000,
        autoplayHoverPause:true,
        responsive:{
            0:{ items:1 },
            600:{ items:2 },
            1000:{ items:3 }
        }
    });

    // ================= Equal Height Cards =================
    function setEqualHeight() {
        var maxHeight = 0;
        $('.cause-entry').css('height','auto'); // reset first
        $('.cause-entry').each(function(){
            var h = $(this).outerHeight();
            if(h > maxHeight) maxHeight = h;
        });
        $('.cause-entry').css('height', maxHeight + 'px');
    }

    setEqualHeight(); // on page load
    $(window).on('resize', function(){
        setEqualHeight(); // adjust on resize
    });

});
</script>