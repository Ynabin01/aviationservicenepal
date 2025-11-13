<div class="abroad-advanced-section py-5">
  <div class="container">
    <!-- Title -->
    <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
      <h2 class="abroad-title-main">
        <span>Prepare</span> for <span>Studying</span> Abroad
      </h2>
      <p class="abroad-subtitle">Your journey to global education begins with the right preparation and expert support.</p>
    </div>

    <!-- Cards -->
    <div class="row g-4 justify-content-center"  style="margin-left: 10px;">
      @foreach ($services->childs->sortByDesc('created_at') as $sub)
        @if ($loop->iteration > 4) @break @endif
        <div class="col-lg-3 col-md-6 col-sm-10" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
          <div class="abroad-card-adv">
            <div class="card-image">
              <img src="{{ $sub->banner_image }}" alt="{{ $sub->caption }}">
              <div class="sunrise-overlay"></div>
            </div>
            <div class="card-body-adv">
              <h5 class="card-title-adv">{{ $sub->caption }}</h5>
              <p class="card-text-adv">@php echo $sub->short_content; @endphp</p>
              <a href="{{ $sub->nav_name }}/@if ($child = $sub->childs->first()){{ $child->nav_name }}@endif" class="learn-more-btn">
                Learn More <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>

<!-- Font Awesome & AOS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init();</script>

