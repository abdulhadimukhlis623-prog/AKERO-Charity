<!-- =========================
PARTNERS / DONORS SECTION (HOME)
========================== -->

<div class="container py-5">

    <!-- TITLE -->
    <div class="text-center mb-5">
        <h2 class="fw-bold section-title">
            Our Valued Partners
        </h2>

        <p class="text-muted col-md-7 mx-auto">
            These organizations and individuals support our mission in 
            <strong>Health, Education, Agriculture, and Social Services</strong>, 
            helping us create positive change for children and communities.
        </p>
    </div>

    <!-- DONOR LOGOS -->
    <div class="row g-4">

        @foreach($donors as $donor)
<div class="col-6 col-sm-6 col-md-4 col-lg-3">            <div class="donor-card">
                <img src="{{ asset('storage/'.$donor->photo) }}" class="img-fluid" alt="donor">
            </div>
        </div>
        @endforeach

    </div>

</div>

<style>
    /* =========================
DONOR CARD RESPONSIVE FIX
========================= */

.donor-card {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    transition: all 0.3s ease;

    display: flex;
    align-items: center;
    justify-content: center;

    height: 140px;
    padding: 12px;
}

.donor-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

.donor-card img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain; /* important */
    transition: transform 0.3s ease;
}

.donor-card:hover img {
    transform: scale(1.05);
}

/* =========================
RESPONSIVE HEIGHT ONLY
========================= */

@media (max-width: 992px) {
    .donor-card {
        height: 130px;
    }
}

@media (max-width: 768px) {
    .donor-card {
        height: 120px;
    }
}

@media (max-width: 576px) {
    .donor-card {
        height: 100px;
    }
}
</style>