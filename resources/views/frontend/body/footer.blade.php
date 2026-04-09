@php
    $setting = \App\Models\SiteSetting::first();
@endphp 
 
 <footer class="ftco-footer ftco-section img">
    	<div class="overlay"></div>
      <div class="container">
        <div class="row mb-5">
          <div class="col-md-3">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">About Us</h2>
              <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">

    @if(!empty($setting->twitter))
        <li class="ftco-animate">
            <a href="{{ str_starts_with($setting->twitter, 'http') ? $setting->twitter : 'https://' . $setting->twitter }}" target="_blank">
                <span class="icon-twitter"></span>
            </a>
        </li>
    @endif

    @if(!empty($setting->facebook))
        <li class="ftco-animate">
            <a href="{{ str_starts_with($setting->facebook, 'http') ? $setting->facebook : 'https://' . $setting->facebook }}" target="_blank">
                <span class="icon-facebook"></span>
            </a>
        </li>
    @endif

    @if(!empty($setting->instagram))
        <li class="ftco-animate">
            <a href="{{ str_starts_with($setting->instagram, 'http') ? $setting->instagram : 'https://' . $setting->instagram }}" target="_blank">
                <span class="icon-instagram"></span>
            </a>
        </li>
    @endif

    @if(!empty($setting->linkedin))
        <li class="ftco-animate">
            <a href="{{ str_starts_with($setting->linkedin, 'http') ? $setting->linkedin : 'https://' . $setting->linkedin }}" target="_blank">
                <span class="icon-linkedin"></span>
            </a>
        </li>
    @endif

    @if(!empty($setting->youtube))
        <li class="ftco-animate">
            <a href="{{ str_starts_with($setting->youtube, 'http') ? $setting->youtube : 'https://' . $setting->youtube }}" target="_blank">
                <span class="icon-youtube"></span>
            </a>
        </li>
    @endif

    @if(!empty($setting->whatsapp))
        <li class="ftco-animate">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank">
                <span class="icon-whatsapp"></span>
            </a>
        </li>
    @endif

</ul>
<style>
.ftco-footer .overlay {
    pointer-events: none;
}

.ftco-footer-social {
    position: relative;
    z-index: 10;
}

.ftco-footer-social li a {
    display: inline-block;
    cursor: pointer;
}
</style>
            </div>
          </div>
          <div class="col-md-4">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Recent Blog</h2>
              <div class="block-21 mb-4 d-flex">
                <a class="blog-img mr-4" style="background-image: url(images/image_1.jpg);"></a>
                <div class="text">
                  <h3 class="heading"><a href="#">Even the all-powerful Pointing has no control about</a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="icon-calendar"></span> July 12, 2018</a></div>
                    <div><a href="#"><span class="icon-person"></span> Admin</a></div>
                    <div><a href="#"><span class="icon-chat"></span> 19</a></div>
                  </div>
                </div>
              </div>
              <div class="block-21 mb-4 d-flex">
                <a class="blog-img mr-4" style="background-image: url(images/image_2.jpg);"></a>
                <div class="text">
                  <h3 class="heading"><a href="#">Even the all-powerful Pointing has no control about</a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="icon-calendar"></span> July 12, 2018</a></div>
                    <div><a href="#"><span class="icon-person"></span> Admin</a></div>
                    <div><a href="#"><span class="icon-chat"></span> 19</a></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-2">
             <div class="ftco-footer-widget mb-4 ml-md-4">
              <h2 class="ftco-heading-2">Site Links</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">Home</a></li>
                <li><a href="#" class="py-2 d-block">About</a></li>
                <li><a href="#" class="py-2 d-block">Donate</a></li>
                <li><a href="#" class="py-2 d-block">Causes</a></li>
                <li><a href="#" class="py-2 d-block">Event</a></li>
                <li><a href="#" class="py-2 d-block">Blog</a></li>
              </ul>
            </div>
          </div>
       <div class="col-md-3">
    <div class="ftco-footer-widget mb-4">
        <h2 class="ftco-heading-2">Have a Questions?</h2>
        <div class="block-23 mb-3">
            <ul>

                {{-- Address --}}
                <li>
                    <span class="icon icon-map-marker"></span>
                    <span class="text">
                        {{ $setting->address ?? 'No Address Available' }}
                    </span>
                </li>

                {{-- Phone --}}
                <li>
                    <a href="tel:{{ $setting->phone }}">
                        <span class="icon icon-phone"></span>
                        <span class="text">
                            {{ $setting->phone ?? 'No Phone' }}
                        </span>
                    </a>
                </li>

                {{-- Email --}}
                <li>
                    <a href="mailto:{{ $setting->email }}">
                        <span class="icon icon-envelope"></span>
                        <span class="text">
                            {{ $setting->email ?? 'No Email' }}
                        </span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>
        <div class="row">
          <div class="col-md-12 text-center">

<p>
    Copyright &copy;
    <script>document.write(new Date().getFullYear());</script>
    
    {{ $setting->site_name ?? 'Your Website' }}
    
    All rights reserved |
    
    {{ $setting->footer_description ?? 'All rights reserved.' }}
</p>
          </div>
        </div>
      </div>
    </footer>