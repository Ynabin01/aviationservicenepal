<!-- Include Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />

<!-- Testimonial Section -->
<div class="container-xxl py-6 testimonial-section">
    <div class="container text-center">

        <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="abroad-title-main">
                <span>What Our</span> Clients <span>Say</span>
            </h2>
        </div>
        <!-- Swiper -->
        <div class="swiper testimonial-swiper">
            <div class="swiper-wrapper">
                @foreach ($testimonial as $test)
                <div class="swiper-slide">
                    <div class="testimonial-card p-4">
                        <div class="avatar-wrapper mx-auto mb-3">
                            <img src="{{ $test->banner_image ?? '' }}" alt="Avatar" class="testimonial-avatar">
                        </div>
                        <p class="testimonial-text">“{!! htmlspecialchars_decode($test->long_content ?? '') !!}”</p>
                        <h5 class="testimonial-name">{!! htmlspecialchars_decode($test->caption ?? '') !!}</h5>
                        <p class="testimonial-short">{!! htmlspecialchars_decode($test->short_content ?? '') !!}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Include Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

<script>
    const swiper = new Swiper('.testimonial-swiper', {
        slidesPerView: 3
        , spaceBetween: 30
        , loop: true
        , speed: 2500
        , autoplay: {
            delay: 0
            , disableOnInteraction: false
        }
        , freeMode: true
        , freeModeMomentum: false
        , breakpoints: {
            0: {
                slidesPerView: 1
                , spaceBetween: 15
            }
            , 768: {
                slidesPerView: 2
                , spaceBetween: 20
            }
            , 992: {
                slidesPerView: 3
                , spaceBetween: 30
            }
        , }
    , });

</script>

 