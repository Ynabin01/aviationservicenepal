<!-- Partner Section -->
<div class="py-5 partner-section">
    <div class="container-xxl">
        <!-- Section Title -->
        <div class="col-12 mb-5 text-center" data-aos="fade-up" data-aos-duration="1200">
            <h2 class="partner-title">
                <span>Our</span> <span class="highlight">Partners</span>
            </h2>
        </div>

        <!-- Carousel -->
        <div class="owl-carousel partner-carousel">
            @if(isset($partners))
                @foreach($partners as $partner)
                    <div class="partner-card text-center">
                        <a href="#" class="partner-link">
                            <div class="partner-logo-wrapper">
                                <img src="{{ $partner->banner_image }}" alt="Partner Logo" class="partner-logo">
                            </div>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

<!-- Owl Carousel CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(document).ready(function(){
    $('.partner-carousel').owlCarousel({
        loop:true,
        margin:30,
        autoplay:true,
        autoplayTimeout:2000,
        smartSpeed:1200,
        autoplayHoverPause:false,
        center:true,
        responsive:{
            0:{ items:1 },
            576:{ items:2 },
            768:{ items:3 },
            992:{ items:5 }
        }
    });
});
</script>

<style>
/* Section Background */
.partner-section {
    background: linear-gradient(135deg, #fff4e6, #ffe0b3);
    padding: 80px 0;
    font-family: 'Poppins', sans-serif;
}

/* Section Title */
.partner-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #222;
}
.partner-title .highlight {
    color: #ff7b3f;
}

/* Carousel Card */
.partner-card {
    display: flex;
    justify-content: center;
    align-items: center;
    transition: transform 0.5s ease, box-shadow 0.4s ease;
}
.partner-card:hover {
    transform: scale(1.1);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Logo Wrapper */
.partner-logo-wrapper {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: linear-gradient(145deg, #ff7b3f, #ffbb7b);
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    transition: transform 0.5s ease, box-shadow 0.5s ease;
}
.partner-logo-wrapper:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 30px rgba(0,0,0,0.25);
}

/* Partner Logo */
.partner-logo {
    max-width: 80%;
    max-height: 80%;
    object-fit: contain;
    transition: transform 0.5s ease;
}
.partner-logo-wrapper:hover .partner-logo {
    transform: scale(1.15);
}

/* Responsive Adjustments */
@media(max-width: 768px){
    .partner-logo-wrapper {
        width: 120px;
        height: 120px;
    }
}
@media(max-width: 480px){
    .partner-logo-wrapper {
        width: 100px;
        height: 100px;
    }
    .partner-title {
        font-size: 1.8rem;
    }
}
</style>
