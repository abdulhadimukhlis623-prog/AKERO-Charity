<section class="ftco-section">
  <div class="container">
    <div class="row">

      <!-- Donation -->
      <div class="col-md-4 mb-4">
        <a href="{{ route('donation.index') }}" class="text-decoration-none d-block h-100">
          <div class="service-box text-center p-4 h-100">
            
            <div class="icon mb-3">
              <span class="flaticon-donation-1"></span>
            </div>

            <h3 class="heading mb-3">Make a Donation</h3>

            <p class="mb-4">
              Your support helps us deliver education, healthcare, agriculture, 
              and social services across Afghanistan. Every donation creates real impact.
            </p>

            <div class="mt-auto">
              <span class="btn btn-primary px-4 py-2">Donate Now</span>
            </div>

          </div>
        </a>
      </div>

      <!-- Work With Us -->
      <div class="col-md-4 mb-4">
        <a href="{{ route('contact.page') }}" class="text-decoration-none d-block h-100">
          <div class="service-box text-center p-4 h-100">
            
            <div class="icon mb-3">
              <span class="flaticon-charity"></span>
            </div>

            <h3 class="heading mb-3">Work With Us</h3>

            <p class="mb-4">
              Join our team and help improve lives through education, social services, 
              agriculture, and healthcare programs.
            </p>

            <div class="mt-auto">
              <span class="btn btn-primary px-4 py-2">Contact Us</span>
            </div>

          </div>
        </a>
      </div>

      <!-- Volunteer -->
      <div class="col-md-4 mb-4">
        <a href="{{ route('contact.page') }}" class="text-decoration-none d-block h-100">
          <div class="service-box text-center p-4 h-100">
            
            <div class="icon mb-3">
              <span class="flaticon-donation"></span>
            </div>

            <h3 class="heading mb-3">Volunteer</h3>

            <p class="mb-4">
              Become a volunteer and make a real difference in communities by supporting 
              education, health, and social development initiatives.
            </p>

            <div class="mt-auto">
              <span class="btn btn-primary px-4 py-2">Contact Us</span>
            </div>

          </div>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- Custom Styling -->
<style>
.service-box {
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  transition: 0.3s;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.service-box:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.service-box .icon span {
  font-size: 50px;
  color: #007bff;
}

.service-box .heading {
  font-size: 20px;
  font-weight: 600;
  color: #333;
}

.service-box p {
  font-size: 15px;
  color: #666;
}

.service-box .btn {
  border-radius: 30px;
  font-weight: 500;
}

/* Responsive Fix */
@media (max-width: 768px) {
  .service-box {
    padding: 25px 20px;
  }
}
</style>