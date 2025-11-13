 
 @if(isset($banners) && count($banners) > 0)
<div class="carousel">
    <div class="list">
        @foreach($banners as $key => $banner)
        <div class="item @if($key == 0) active @endif">
            
            {{-- Main Image --}}
            @if(!empty($banner->banner_image) || !empty($banner->main_attachment))
                <img src="{{ $banner->banner_image ?? '/uploads/main_attachment/' . $banner->main_attachment }}" class="d-block w-100 carousel-media" alt="Banner Image">
            @endif

            <div class="author">LUNDEV</div>
                <div class="title">DESIGN SLIDER</div>
                <div class="topic">ANIMAL</div>
                <div class="des">Lorem ipsum dolor sit amet consectetur adipisicing elit.</div>

            {{-- Content Section --}}
            <div class="content">
                <div class="author">{!! htmlspecialchars_decode($banner->page_title ?? '') !!}</div>
                <div class="title">{!! htmlspecialchars_decode($banner->caption ?? 'No Title') !!}</div>
                <div class="topic">{!! htmlspecialchars_decode($banner->short_content ?? '') !!}</div>
                <div class="des">{!! htmlspecialchars_decode($banner->long_content ?? '') !!}</div>
              <div class="buttons">
                    <button onclick="window.location.href='/services'">SERVICES</button>
                    <button onclick="window.location.href='/about-one/about-us-two'">ABOUT US</button>
              </div>

                
            </div>
        </div>
        @endforeach
    </div>

    {{-- Thumbnails --}}
    <div class="thumbnail">
        @foreach($banners as $key => $banner)
        <div class="item @if($key == 0) active @endif">
            <img src="{{ $banner->banner_image ?? '/uploads/main_attachment/' . $banner->main_attachment }}" alt="Thumbnail">
        </div>
        @endforeach
    </div>

    {{-- Arrows --}}
    <div class="arrows">
        <button id="prev">&#10094;</button>
        <button id="next">&#10095;</button>
    </div>

    <div class="time"></div>
</div>
@endif

<script>
// DOM
const carousel = document.querySelector('.carousel');
const slides = carousel.querySelectorAll('.list .item');
const thumbs = carousel.querySelectorAll('.thumbnail .item');
const nextBtn = carousel.querySelector('#next');
const prevBtn = carousel.querySelector('#prev');

let current = 0;
let intervalTime = 7000;
let timeout;

// functions
function goToSlide(index){
    slides.forEach((slide,i) => slide.classList.toggle('active', i===index));
    thumbs.forEach((thumb,i) => thumb.classList.toggle('active', i===index));
    current = index;
}

function nextSlide(){
    let next = (current + 1) % slides.length;
    goToSlide(next);
}

function prevSlide(){
    let prev = (current - 1 + slides.length) % slides.length;
    goToSlide(prev);
}

// auto slide
function autoSlide(){
    timeout = setTimeout(() => {
        nextSlide();
        autoSlide();
    }, intervalTime);
}

// click events
nextBtn.addEventListener('click', () => {
    nextSlide();
    clearTimeout(timeout);
    autoSlide();
});
prevBtn.addEventListener('click', () => {
    prevSlide();
    clearTimeout(timeout);
    autoSlide();
});

// thumbnail click
thumbs.forEach((thumb, idx) => {
    thumb.addEventListener('click', () => {
        goToSlide(idx);
        clearTimeout(timeout);
        autoSlide();
    });
});

// initialize
goToSlide(0);
autoSlide();
</script>
