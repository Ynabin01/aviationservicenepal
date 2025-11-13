@extends("layouts.master")

@section('content')
<!-- ✅ Keep breadcrumb as it is -->
<div class="container-xxl custom-header-page position-relative text-center text-white" style="background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), url('/website/img/bcumb.jpg') center/cover no-repeat; height: 280px;">
    <div class="container custom-header-content h-100 d-flex flex-column justify-content-center align-items-center">
        <div class="custom-breadcrumb d-flex flex-wrap align-items-center justify-content-center mb-2 text-uppercase fw-medium small text-white-50">
            <span>Home</span>
            <span class="mx-2">/</span>
            <span>Contact</span>
        </div>
        <h1 class="custom-header-title display-6 fw-bold text-white">
            Contact
        </h1>
    </div>
</div>
<!-- ✅ Breadcrumb end -->


<!-- 🌟 Redesigned Contact Section -->
<section class="contact-section-modern py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3 wow animate__fadeInUp" data-wow-delay="0.2s">
                <span class="text-primary"></span>  <span class="text-success"></span>
            </h2>
            <p class="text-muted wow animate__fadeInUp" data-wow-delay="0.4s">
                
        </div>
         <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="abroad-title-main">
                <span>Let’s Get</span> In <span>Touch</span>
            </h2>
            <p class="abroad-subtitle">We’d love to hear from you! Reach out to us for any inquiries, feedback, or collaboration ideas.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Address -->
            <div class="col-md-4">
                <div class="info-card h-100 text-center p-4 shadow-sm wow animate__fadeInUp" data-wow-delay="0.3s">
                    <div class="icon-box mb-3">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h5 class="fw-bold">Address</h5>
                    <p class="text-muted mb-0">{{ $global_setting->website_full_address }}</p>
                </div>
            </div>

            <!-- Phone -->
            <div class="col-md-4">
                <div class="info-card h-100 text-center p-4 shadow-sm wow animate__fadeInUp" data-wow-delay="0.5s">
                    <div class="icon-box mb-3">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h5 class="fw-bold">Phone Number</h5>
                    <p class="text-muted mb-0">{{ $global_setting->phone }}</p>
                </div>
            </div>

            <!-- Email -->
            <div class="col-md-4">
                <div class="info-card h-100 text-center p-4 shadow-sm wow animate__fadeInUp" data-wow-delay="0.7s">
                    <div class="icon-box mb-3">
                        <i class="far fa-envelope"></i>
                    </div>
                    <h5 class="fw-bold">Email Address</h5>
                    <p class="text-muted mb-0">{{ $global_setting->site_email }}</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-7">
                <div class="contact-form-card p-4 shadow-sm rounded-4 wow animate__fadeInUp" data-wow-delay="0.8s">
                    <form role="form" action="{{ route('contactstore') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="first_name" id="name" placeholder="Your Name" required>
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject">
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave a message here" name="message" id="message" style="height: 150px"></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button class="btn btn-primary px-5 py-2" type="submit">
                                    <i class="fas fa-paper-plane me-2"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="mt-5 wow animate__fadeInUp" data-wow-delay="1s">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d44668.46432989629!2d85.28493276485202!3d27.70903024219139!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb198a307baabf%3A0xb5137c1bf18db1ea!2sKathmandu%2044600!5e1!3m2!1sen!2snp!4v1755687932394!5m2!1sen!2snp"
                width="100%" height="320" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    body {
        background-color: #fff;
    }

    .info-card {
        background-color: #fff;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .icon-box {
        background: linear-gradient(135deg, #0d6efd, #00bfff);
        color: #fff;
        width: 55px;
        height: 55px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        margin: 0 auto;
        transition: transform 0.3s ease;
    }

    .info-card:hover .icon-box {
        transform: scale(1.1);
    }

    .contact-form-card {
        background: #fff;
        border-left: 5px solid #0d6efd;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }

    .btn-primary {
        background: linear-gradient(135deg, #0d6efd, #00bfff);
        border: none;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0830cb, #0095ff);
        transform: translateY(-2px);
    }
</style>
@endpush
