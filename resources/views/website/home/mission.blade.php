<!-- Unique Modern MVV Section -->
<div class="unique-mvv container py-5 position-relative overflow-hidden">
  <!-- Background diagonal shapes -->
  <div class="diag-shape diag-left"></div>
  <div class="diag-shape diag-right"></div>

  <div class="row align-items-center g-5">
    <!-- Left Images -->
    <div class="col-lg-6 position-relative d-flex justify-content-center justify-content-lg-start">
      <img src="/website/img/Good-Airline-Pilot.webp" alt="Big Image" class="umvv-big" data-aos="fade-right" data-aos-duration="1200">
      <img src="/website/img/mis.jpg" alt="Small Image" class="umvv-small" data-aos="fade-up" data-aos-duration="1200">
    </div>

    <!-- Right Content -->
    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1200">
      <div style="margin-left: 10px;">
      <span class="umvv-subtitle">Know About Us</span>
      <h2 class="umvv-title">Education Air <span>Hub Nepal</span></h2>
      <p class="umvv-desc">
        Aviation Hub Nepal is a trusted educational consultancy, providing expert guidance and support for students seeking higher education opportunities both locally and abroad.
      </p>
      </div>

      <div class="umvv-cards mt-4">
        <div class="umvv-card" data-aos="fade-up" data-aos-delay="100">
          <div class="umvv-icon mission"><i class="fas fa-bullseye"></i></div>
          <h5>Mission</h5>
          <p>Providing students with reliable, precise, and impartial information to foster effective learning.</p>
        </div>
        <div class="umvv-card" data-aos="fade-up" data-aos-delay="200">
          <div class="umvv-icon vision"><i class="fas fa-eye"></i></div>
          <h5>Vision</h5>
          <p>Aviation Hub Nepal aims to establish itself as the country's primary destination for international studies.</p>
        </div>
        <div class="umvv-card" data-aos="fade-up" data-aos-delay="300">
          <div class="umvv-icon values"><i class="fas fa-handshake"></i></div>
          <h5>Values</h5>
          <p>Integrity, Excellence, Commitment, and Innovation guide everything we do in helping students succeed.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Font Awesome & AOS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init();</script>

<style>
/* Background diagonal shapes */
.diag-shape {
  position: absolute;
  width: 150%;
  height: 100%;
  top: -20%;
  transform: rotate(-10deg);
  background: #f0f8ff;
  z-index: -1;
}

.diag-right {
  top: auto;
  bottom: -20%;
  transform: rotate(10deg);
  background: #ffe4e1;
}

/* Images */
.umvv-big {
  width: 350px;
  height: 500px;
  border-radius: 20px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.2);
  object-fit: cover;
  transition: transform 0.3s ease;
  position: relative;
  z-index: 2;
}

.umvv-big:hover {
  transform: translateY(-10px) scale(1.03);
}

.umvv-small {
  width: 180px;
  height: 180px;
  border-radius: 20px;
  position: absolute;
  bottom: -20px;
  left: 220px;
  box-shadow: 0 12px 30px rgba(0,0,0,0.2);
  object-fit: cover;
  transition: transform 0.3s ease;
  z-index: 3;
}

.umvv-small:hover {
  transform: translateY(-10px) scale(1.05);
}

/* Text content */
.umvv-subtitle {
  display: inline-block;
  color: #ff6b6b;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 0.9rem;
  margin-bottom: 0.5rem;
}

.umvv-title {
  font-size: 2.5rem;
  font-weight: 800;
  margin-bottom: 1rem;
}

.umvv-title span {
  color: #1e90ff;
}

.umvv-desc {
  font-size: 1rem;
  color: #555;
  line-height: 1.6;
}

/* MVV Cards */
.umvv-cards {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.umvv-card {
  background: #fff;
  border-radius: 20px;
  padding: 25px 20px;
  flex: 1 1 45%;
  min-width: 250px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  text-align: center;
}

.umvv-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.umvv-icon {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  margin: 0 auto 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 1.2rem;
}

.umvv-icon.mission { background: #ff6b6b; }
.umvv-icon.vision { background: #1e90ff; }
.umvv-icon.values { background: #ffa500; }

.umvv-card h5 {
  font-size: 1.2rem;
  font-weight: 700;
  margin-bottom: 8px;
}

.umvv-card p {
  font-size: 0.95rem;
  color: #555;
  line-height: 1.5;
}

/* Responsive */
@media (max-width: 992px) {
  .umvv-small {
    position: relative;
    bottom: 0;
    left: 0;
    margin-top: 20px;
  }

  .umvv-cards {
    justify-content: center;
  }
}

@media (max-width: 576px) {
  .umvv-big { width: 100%; height: auto; margin-bottom: 20px; }
  .umvv-title { font-size: 1.8rem; }
  .umvv-desc { font-size: 0.9rem; }
  .umvv-card { flex: 1 1 100%; }
}
</style>
