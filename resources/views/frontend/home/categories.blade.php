<style>
    /* PROGRAM SECTION - ADVANCED DESIGN */
    .programs-section {
        background-color: #f8fafc;
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    /* Animated background elements */
    .programs-section::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(13,110,253,0.08) 0%, rgba(13,110,253,0) 70%);
        border-radius: 50%;
        z-index: 0;
        pointer-events: none;
    }

    .programs-section::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(13,110,253,0.05) 0%, rgba(13,110,253,0) 70%);
        border-radius: 50%;
        z-index: 0;
        pointer-events: none;
    }

    .program-card {
        text-decoration: none;
        display: block;
        position: relative;
        z-index: 1;
    }

    .program-card-inner {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.12);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(0px);
        transform: translateY(0);
    }

    .program-card-inner:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 30px 50px -15px rgba(0, 0, 0, 0.2);
        background: white;
        backdrop-filter: blur(0);
    }

    /* IMAGE with Parallax effect on hover */
    .program-image {
        height: 300px;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        overflow: hidden;
    }

    .program-card-inner:hover .program-image {
        transform: scale(1.05);
    }

    /* MODERN OVERLAY - Glassmorphism + Gradient */
    .program-overlay {
        background: linear-gradient(135deg, 
            rgba(0, 0, 0, 0.65) 0%, 
            rgba(0, 0, 0, 0.4) 50%,
            rgba(0, 0, 0, 0.7) 100%);
        backdrop-filter: blur(3px);
        color: white;
        padding: 30px 25px;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        transition: all 0.4s ease;
        position: relative;
        z-index: 2;
    }

    .program-card-inner:hover .program-overlay {
        background: linear-gradient(135deg, 
            rgba(0, 0, 0, 0.75) 0%, 
            rgba(13, 110, 253, 0.35) 50%,
            rgba(0, 0, 0, 0.75) 100%);
        backdrop-filter: blur(4px);
    }

    /* TITLE with decorative line */
    .program-overlay h4 {
        font-weight: 800;
        font-size: 26px;
        color: white;
        margin-bottom: 16px;
        letter-spacing: -0.02em;
        position: relative;
        display: inline-block;
        text-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }

    .program-overlay h4::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 3px;
        background: linear-gradient(90deg, #0d6efd, #60a5fa);
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    .program-card-inner:hover .program-overlay h4::after {
        width: 70px;
    }

    /* DESCRIPTION */
    .program-overlay p {
        font-size: 15px;
        color: rgba(255, 255, 255, 0.92);
        max-width: 90%;
        line-height: 1.5;
        margin-top: 12px;
        font-weight: 400;
        text-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }

    /* MODERN BUTTON */
    .program-btn {
        width: 100%;
        border-radius: 0;
        padding: 16px 14px;
        font-weight: 700;
        font-size: 15px;
        letter-spacing: 0.5px;
        background: linear-gradient(105deg, #0d6efd 0%, #0b5ed7 100%);
        color: white;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        z-index: 1;
        overflow: hidden;
        text-transform: uppercase;
    }

    .program-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(105deg, #0b5ed7 0%, #0a58ca 100%);
        transition: left 0.3s ease;
        z-index: -1;
    }

    .program-btn:hover {
        color: white;
        letter-spacing: 1px;
    }

    .program-btn:hover::before {
        left: 0;
    }

    /* Section header styling */
    .programs-section .text-center h2 {
        font-size: 2.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        margin-bottom: 16px;
        letter-spacing: -0.02em;
    }

    .programs-section .text-center .text-muted {
        font-size: 1.15rem;
        color: #475569 !important;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        position: relative;
    }

    /* RESPONSIVE BREAKPOINTS */
    @media (max-width: 1200px) {
        .program-image {
            height: 280px;
        }
        .program-overlay h4 {
            font-size: 24px;
        }
    }

    @media (max-width: 992px) {
        .program-image {
            height: 260px;
        }
        .program-overlay h4 {
            font-size: 22px;
        }
        .program-overlay p {
            font-size: 14px;
        }
        .programs-section .text-center h2 {
            font-size: 2.4rem;
        }
    }

    @media (max-width: 768px) {
        .program-image {
            height: 250px;
        }
        .program-overlay {
            padding: 20px 18px;
        }
        .program-overlay h4 {
            font-size: 20px;
        }
        .programs-section .text-center h2 {
            font-size: 2rem;
        }
    }

    @media (max-width: 576px) {
        .program-image {
            height: 220px;
        }
        .program-overlay h4 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        .program-overlay p {
            font-size: 13px;
            max-width: 95%;
        }
        .program-btn {
            padding: 12px 12px;
            font-size: 13px;
        }
        .programs-section .text-center h2 {
            font-size: 1.8rem;
        }
        .programs-section .text-center .text-muted {
            font-size: 1rem;
        }
    }

    /* Smooth grid gap adjustment */
    @media (max-width: 576px) {
        .row.g-4 {
            --bs-gutter-y: 1.2rem;
        }
    }
</style>

<section class="programs-section py-5">
    <div class="container position-relative" style="z-index: 2;">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Programs</h2>
            <p class="text-muted mx-auto">
                Explore our key program areas and initiatives making real impact.
            </p>
        </div>

        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                <a href="{{ route('category.projects', $category->slug) }}" class="program-card">
                    <div class="card program-card-inner">
                        <div class="program-image"
                             style="background-image:url('{{ asset('storage/'.$category->image) }}')">
                            <div class="program-overlay">
                                <h4>{{ $category->name }}</h4>
                                <p>
                                    {{ Str::limit($category->description, 120) }}
                                </p>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <a href="{{ route('category.projects', $category->slug) }}"
                               class="btn program-btn">
                                View Program Details →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>