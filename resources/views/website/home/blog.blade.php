<div class="recent-blog-section py-6" style="background-color: #f5f5f5;">
    <div class="container">

        <!-- Section Header -->

        <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="abroad-title-main">
                <span>Recent</span> Blog <span>Posts</span>
            </h2>
            <p class="abroad-subtitle">Your journey to global education begins with the right preparation and expert support.</p>
        </div>
        <!-- Blog Cards Grid -->
        <div class="blog-gallery">
            @foreach ($blogs->childs->sortByDesc('updated_at') as $blog)
            @if ($loop->iteration < 5) <div class="blog-gallery-item" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <a href="{{$blogs->nav_name}}/{{$blog->nav_name}}">
                    <div class="blog-card">
                        <img src="{{$blog->banner_image ?? ''}}" alt="{{$blog->caption}}">
                        <div class="blog-overlay">
                            <div class="blog-info">
                                <!-- Semi-transparent background for text -->
                                <div class="blog-text-bg">
                                    <p class="blog-desc">{{$blog->page_description ?? ''}}</p>
                                    <h5 class="blog-title">{{$blog->caption}}</h5>
                                    <span class="blog-readmore">&plus; See Details</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
        </div>
        @endif
        @endforeach
    </div>

    <!-- View All Button -->
    <div class="text-center mt-4">
        <a href="/blog?content=blogs" class="view-all-btn">
            View All <span>&rarr;</span>
        </a>
    </div>
</div>
</div>

<style>
    /* Grid Layout */
    .blog-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 25px;
    }

    /* Blog Card */
    .blog-card {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        transition: transform 0.5s ease, box-shadow 0.5s ease;
        background: #fff;
    }

    .blog-card img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        transition: transform 0.6s ease, filter 0.6s ease;
        border-radius: 15px;
    }

    /* Hover Effect */
    .blog-card:hover img {
        transform: scale(1.12);
        filter: brightness(1.15);
    }

    /* Overlay */
    .blog-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        opacity: 0;
        transition: opacity 0.5s ease;
        padding: 15px;
    }

    .blog-card:hover .blog-overlay {
        opacity: 1;
    }

    /* Text Background */
    .blog-text-bg {
        background: rgba(0, 0, 0, 0.55);
        /* semi-transparent dark */
        padding: 15px 20px;
        border-radius: 12px;
        color: #fff !important;
        /* text is fully white */
    }

    /* Info inside overlay */
    .blog-desc {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        opacity: 0.9;
    }

    .blog-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 12px;
        color: #fff !important;
    }

    .blog-readmore {
        display: inline-block;
        font-size: 14px;
        font-weight: 600;
        color: #ffcc00;
        background: rgba(255, 255, 255, 0.15);
        padding: 6px 14px;
        border-radius: 25px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .blog-readmore:hover {
        transform: translateY(-2px);
        background: rgba(255, 255, 255, 0.3);
    }

    /* View All Button */
    .view-all-btn {
        background: linear-gradient(90deg, #007bff, #00c6ff);
        color: #fff;
        font-weight: 600;
        padding: 10px 25px;
        border-radius: 40px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .view-all-btn:hover {
        background: linear-gradient(90deg, #00c6ff, #007bff);
        transform: translateY(-3px);
    }

    /* Responsive */
    @media(max-width: 768px) {
        .blog-card img {
            height: 220px;
        }

        .blog-title {
            font-size: 18px;
        }
    }

    @media(max-width: 480px) {
        .blog-card img {
            height: 180px;
        }

        .blog-title {
            font-size: 16px;
        }

        .blog-desc {
            font-size: 11px;
        }
    }

</style>
