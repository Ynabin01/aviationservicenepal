<!-- AOS for animations -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true });
</script>


<div id="unique-container" class="container">
  <div class="advanced-section">

    <!-- Left Image -->
    <div class="advanced-image-wrapper" data-aos="fade-right" data-aos-duration="1200">
      <img src="{!! htmlspecialchars_decode($about->banner_image ?? '') !!}" alt="About Banner">
    </div>

    <!-- Right Content -->
    <div class="advanced-content" data-aos="fade-left" data-aos-duration="1200">

      <!-- Title -->
      <h2 class="advanced-title">
        {!! htmlspecialchars_decode($about->caption ?? '') !!}
      </h2>

      <!-- Description -->
      <p class="advanced-description">
        {!! htmlspecialchars_decode($about->short_content ?? '') !!}
      </p>

      <p class="text-dark">
        {!! htmlspecialchars_decode($about->long_content ?? '') !!}
      </p>

      <!-- Explore Button -->
      <a href="/about-one/about-us-two" class="btn btn-advance">
        Explore More &rarr;
      </a>

    </div>
  </div>
</div>
