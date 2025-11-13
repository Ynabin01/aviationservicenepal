<?php
use App\Models\NavigationItems;
?>
<div class="modern-gallery py-5">
  <div class="container">
    <!-- Title -->
    <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1200">
      <h2 class="gallery-title">
        <span>Explore Our</span> <span class="highlight">Gallery</span>
      </h2>
      <p class="gallery-subtitle">Captured memories and moments from our incredible journeys.</p>
    </div>

    <!-- Gallery Grid -->
    <div class="modern-gallery-grid">
      @foreach ($photos->childs->sortByDesc('updated_at') as $photo)
        @if ($loop->iteration < 5)
          <?php
          $images = NavigationItems::query()->where('navigation_id', $photo->id)->latest()->get();
          ?>
          <a href="{{ route('GOTOGALLERY', $photo->nav_name) }}" class="modern-gallery-card" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="gallery-img">
              <img src="{{ $photo->banner_image }}" alt="{{ $photo->caption }}">
            </div>
            <div class="gallery-info">
              <h4>{{ $photo->caption }}</h4>
              <p>{{ count($images) }} Photos • {{ \Carbon\Carbon::parse($photo->updated_at)->format('M d, Y') }}</p>
            </div>
          </a>
        @endif
      @endforeach
    </div>
  </div>
</div>

<!-- AOS Animation -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init();</script>

<style>
/* 🌅 Background */
.modern-gallery {
  background: linear-gradient(135deg, #fff8ee, #ffe7c5, #ffd8a3);
  position: relative;
  overflow: hidden;
}
.modern-gallery::before {
  content: '';
  position: absolute;
  width: 180px;
  height: 180px;
  background: radial-gradient(circle, rgba(255, 155, 50, 0.25), transparent 70%);
  top: -60px;
  right: -60px;
  filter: blur(40px);
}

/* Title */
.gallery-title {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  font-size: 2.4rem;
  color: #222;
}
.gallery-title .highlight {
  color: #f37b22;
}
.gallery-subtitle {
  color: #555;
  font-size: 15px;
  max-width: 600px;
  margin: 0 auto;
}

/* Grid */
.modern-gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
  justify-content: center;
}

/* Cards */
.modern-gallery-card {
  position: relative;
  border-radius: 18px;
  overflow: hidden;
  background: rgba(255, 255, 255, 0.3);
  backdrop-filter: blur(8px);
  text-decoration: none;
  color: inherit;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
  transition: transform 0.5s ease, box-shadow 0.4s ease;
}
.modern-gallery-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
}

/* Image */
.gallery-img {
  position: relative;
  overflow: hidden;
  height: 200px;
}
.gallery-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 1s ease;
}
.modern-gallery-card:hover img {
  transform: scale(1.15) rotate(1deg);
}

/* Info */
.gallery-info {
  padding: 18px 15px 20px;
  background: rgba(255, 255, 255, 0.6);
  backdrop-filter: blur(10px);
  text-align: center;
  border-top: 1px solid rgba(255, 255, 255, 0.4);
  transition: all 0.4s ease;
}
.gallery-info h4 {
  font-size: 1.1rem;
  font-weight: 600;
  color: #222;
  margin-bottom: 5px;
}
.gallery-info p {
  font-size: 0.9rem;
  color: #666;
  margin: 0;
}

/* Hover Glow Border */
.modern-gallery-card::after {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 18px;
  border: 2px solid transparent;
  background: linear-gradient(135deg, #ffb264, #ff814a) border-box;
  mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
  mask-composite: exclude;
  opacity: 0;
  transition: opacity 0.5s ease;
}
.modern-gallery-card:hover::after {
  opacity: 1;
}

/* Responsive */
@media (max-width: 768px) {
  .gallery-img {
    height: 180px;
  }
  .gallery-info h4 {
    font-size: 1rem;
  }
}
@media (max-width: 480px) {
  .gallery-title {
    font-size: 1.8rem;
  }
  .gallery-img {
    height: 160px;
  }
}
</style>
