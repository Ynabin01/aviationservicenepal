<!-- 🚀 TEAM SECTION -->
<section class="modern-team py-5">
  <div class="team-bg-overlay"></div>
  <div class="container position-relative">
      <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
      <h2 class="abroad-title-main">
        <span>Meet</span> Our <span>Creative</span>  
      </h2>
      <p class="abroad-subtitle"> The brilliant minds driving innovation and excellence</p>
    </div>

    <div class="row g-4 justify-content-center" style="margin-left: 10px;">
      @foreach($goal as $member)
      <div class="col-lg-3 col-md-6 col-sm-10">
        <div class="team-box" data-aos="zoom-in">
          <div class="team-img">
            <img src="{{ $member->banner_image ?? '/website/img/default-profile.png' }}" alt="Team Member">
            <div class="team-overlay">
              <h5>{!! htmlspecialchars_decode($member->short_content ?? '') !!}</h5>
              <p>{{ $member->caption ?? '' }}</p>
            </div>
          </div>
          <div class="team-footer">
            <div class="social-icons">
              <a href="{{ $member->fb_link ?? '#' }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
              <a href="{{ $member->twit_link ?? '#' }}" target="_blank"><i class="fab fa-twitter"></i></a>
              <a href="{{ $member->link_link ?? '#' }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <div class="bio d-none">{!! htmlspecialchars_decode($member->long_content ?? '') !!}</div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- 🪟 SIDE MODAL -->
<div class="side-modal" id="teamSideModal">
  <div class="modal-bg"></div>
  <div class="modal-panel">
    <button class="close-side-modal">&times;</button>
    <div class="modal-profile">
      <img src="" alt="Team Member" class="profile-img">
      <div>
        <h3 class="profile-name"></h3>
        <p class="profile-role"></p>
      </div>
    </div>
    <div class="profile-bio"></div>
    <div class="profile-socials">
      <a href="#" class="fb" target="_blank"><i class="fab fa-facebook-f"></i></a>
      <a href="#" class="tw" target="_blank"><i class="fab fa-twitter"></i></a>
      <a href="#" class="li" target="_blank"><i class="fab fa-linkedin-in"></i></a>
    </div>
  </div>
</div>

<!-- 🌈 STYLES -->
<style>
:root {
  --gradient: linear-gradient(135deg, #6a11cb, #2575fc);
  --accent: #2575fc;
  --white: #fff;
  --dark: #1a1a1a;
  --gray: #777;
  --radius: 18px;
  --transition: all 0.4s ease;
}
</style>

<!-- ⚙️ SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('teamSideModal');
  const overlay = modal.querySelector('.modal-bg');
  const closeBtn = modal.querySelector('.close-side-modal');

  document.querySelectorAll('.team-box').forEach(box => {
    box.addEventListener('click', () => {
      const imgSrc = box.querySelector('img').src;
      const name = box.querySelector('.team-overlay h5').textContent;
      const role = box.querySelector('.team-overlay p').textContent;
      const bio = box.querySelector('.bio').innerHTML;
      const socials = box.querySelectorAll('.social-icons a');

      modal.querySelector('.profile-img').src = imgSrc;
      modal.querySelector('.profile-name').textContent = name;
      modal.querySelector('.profile-role').textContent = role;
      modal.querySelector('.profile-bio').innerHTML = bio;
      modal.querySelector('.fb').href = socials[0]?.href || '#';
      modal.querySelector('.tw').href = socials[1]?.href || '#';
      modal.querySelector('.li').href = socials[2]?.href || '#';
      modal.classList.add('active');
    });
  });

  [overlay, closeBtn].forEach(el => el.addEventListener('click', () => modal.classList.remove('active')));
});
</script>
