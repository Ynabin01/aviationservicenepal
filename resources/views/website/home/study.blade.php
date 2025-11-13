<div class="py-5 abroad-section">
  <div class="container">
    <div class="abroad-container">
      <!-- Section Header -->
      <div class="col-12 mb-5 text-center" data-aos="fade-up" data-aos-duration="1200">
        <h2 class="abroad-title-main">
          <span class="highlight">Top Global</span> Destinations for <span class="highlight">Studying Abroad</span>
        </h2>
        <p class="abroad-subtext">Explore the most popular countries where dreams meet opportunities.</p>
      </div>

      <!-- Grid of Cards -->
      <div class="abroad-grid">
        @foreach ($abroad as $sub)
        <a href="{{$sub->icon_image_caption ?? ''}}" class="abroad-card" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
          <div class="abroad-card-inner">
            <img src="{{$sub->banner_image ?? ''}}" alt="{{$sub->caption}}" class="abroad-card-img">
            <div class="abroad-overlay">
              <h5 class="abroad-card-title">{{$sub->caption}}</h5>
              <span class="abroad-arrow"><i class="fas fa-arrow-right"></i></span>
            </div>
          </div>
        </a>
        @endforeach
      </div>
    </div>
  </div>
</div>

<!-- Font Awesome & AOS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init();</script>

<style>

</style>
