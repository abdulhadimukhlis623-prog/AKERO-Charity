@php
use App\Models\HeroSlider;
$sliders = HeroSlider::where('status',1)->latest()->get();
@endphp

<link rel="stylesheet" href="{{ asset('frontend/css/hero.css') }}">
<div class="hero-slider-wrapper">

@foreach($sliders as $slider)

<div class="hero-wrap" style="background-image:url('{{ asset('storage/'.$slider->image) }}')">

<div class="overlay"></div>

<div class="container hero-container">

<div class="hero-content">

@if($slider->subtitle)
<h5 class="hero-subtitle">{{ $slider->subtitle }}</h5>
@endif

<h1 class="hero-title">{{ $slider->title }}</h1>

@if($slider->description)
<p class="hero-description">{{ $slider->description }}</p>
@endif

@if($slider->button_text)
<a href="{{ $slider->button_link }}" class="hero-btn">
{{ $slider->button_text }}
</a>
@endif

</div>

</div>

</div>

@endforeach




</div>

<script>
    let slides = document.querySelectorAll('.hero-wrap');
let currentSlide = 0;

function showSlide(index){

slides.forEach((slide,i)=>{
slide.style.display = "none";
});

slides[index].style.display = "flex";

}

showSlide(currentSlide);

setInterval(()=>{

currentSlide++;
if(currentSlide >= slides.length){
currentSlide = 0;
}

showSlide(currentSlide);

},5000);
</script>