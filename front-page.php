<?php
/**
 * Template Name: Front Page
 * This is the template for the front page when a static page is set.
 */

get_header(); ?>

<section id="hero" class="mt-0">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <?php for($i=0; $i<5; $i++): ?>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo $i; ?>"
                class="<?php echo $i === 0 ? 'active' : ''; ?>"
                aria-current="<?php echo $i===0 ? 'true' : 'false'; ?>"></button>
            <?php endfor; ?>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <?php for($i=1; $i<=5; $i++): 
        $image_url = get_theme_mod("slider_image_$i");
        if($image_url):
      ?>
            <div class="carousel-item <?php echo $i===1 ? 'active' : ''; ?>">
                <img src="<?php echo esc_url($image_url); ?>" class="hero-slide-img" alt="Slide <?php echo $i; ?>">
            </div>
            <?php endif; endfor; ?>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Next</span>
        </button>

    </div>
</section>
<!-- About Section -->
<section id="about" class="about section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-5">

            <!-- Left Column -->
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                <div class="content-wrapper">
                    <div class="section-header">
                        <h2>Who we are</h2>
                    </div>

                    <p class="description-text">
                        Welcome! We're privileged to have you visit us. Capstone Digital Solutions is
                        a digital marketing services provider wherein we ensure that your website ranks on Page One
                        of search results on Google and other search engines. We also build websites and if you don't
                        have
                        one, we'll build it for you and thereafter promote it on the web so that it appears on Page One
                        of
                        the search results on Google and other search engines.
                    </p>

                    <!-- ✅ Image with Caption -->
                    <div class="text-center mt-3">
                        <figure>
                            <img src="#" class="img-fluid rounded shadow-sm" alt="About Us Image"
                                style="max-width: 100%; object-fit: cover; border: 2px solid #ddd;">
                            <figcaption class="mt-2 text-muted fw-semibold" style="font-size: 1.1rem;">
                                We Mean Business... and we will be happy to see you gain leads and business!
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                <div class="masonry">

                    <!-- SEO Service -->
                    <div class="card-item small-card seo-card text-white" data-aos="fade-up" data-aos-delay="100">
                        <h5 class="fw-bold text-white">More Organic Visibility and Traffic</h5>
                        <p>Organic traffic flowing into your website means visitors who had searched for stuff you sell,
                            found your webpage on Page One of Google search results.</p>
                    </div>

                    <!-- Lead Content -->
                    <div class="card-item tall-card lead-card text-white" data-aos="fade-right" data-aos-delay="200">
                        <h5 class="fw-bold text-white">Get Higher Click-Through Rates</h5>
                        <p>When you get relevant visitors to your website looking for what you sell, chances of such
                            visitors clicking your products are very high.</p>
                    </div>

                    <!-- Extra Card -->
                    <div class="card-item medium-card extra-card text-white" data-aos="fade-left" data-aos-delay="250">
                        <h5 class="fw-bold text-white">More Credibility and Authority</h5>
                        <p>Your audience trusts Page One ranking on Google search results because they know that only
                            genuine and authentic websites rank so high.</p>
                    </div>

                    <!-- Competitive Advantage -->
                    <div class="card-item medium-card apps-card text-white" data-aos="flip-left" data-aos-delay="300">
                        <h5 class="fw-bold text-white">Get Competitive Advantage</h5>
                        <p>Over 99% of users don't look beyond Page One of Google search results for whatever they
                            search. Getting a website to rank on Page One is challenging though.</p>
                    </div>

                    <!-- High Quality Leads -->
                    <div class="card-item medium-card social-card text-white" data-aos="zoom-in" data-aos-delay="400">
                        <h5 class="fw-bold text-white">Genuine and High Quality Leads</h5>
                        <p>Organic traffic flowing into your website and indicating purchase intent are high quality
                            leads that your competitors keep chasing all the time.</p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<section id="why-choose-us" class="py-5">
    <div class="container">

        <!-- Heading -->
        <div class="row mb-5">
            <div class="col-lg-8">
                <small class="text-primary fw-bold text-uppercase">What We Do</small>
                <h2 class="fw-bold mt-2" style="color:#2847e6;">Why Choose Us?</h2>
                <p class="text-muted">We are fully committed to elevating our clients to new heights.</p>
                <hr>
            </div>
        </div>

        <!-- Services Rows -->
        <div class="row g-4 mb-4 align-items-center">
            <!-- Row 1: Border Placeholder | Text | Border Placeholder -->
            <div class="col-md-4">
                <div
                    class="service-box border border-primary rounded ratio ratio-1x1 d-flex align-items-center justify-content-center">
                    <!-- Placeholder Content -->
                    <span class="text-primary fw-bold"></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-box service-text">
                    <h4>Coming Soon</h4>
                    <p>Details will be available soon. Stay tuned for updates.</p>

                    <a href="#" class="learn-more">— Learn more</a>
                </div>
            </div>
            <div class="col-md-4">
                <div
                    class="service-box border border-primary rounded ratio ratio-1x1 d-flex align-items-center justify-content-center">
                    <span class="text-primary fw-bold"></span>
                </div>
            </div>
        </div>

        <div class="row g-4 align-items-center">
            <!-- Row 2: Text | Border Placeholder | Text -->
            <div class="col-md-4">
                <div class="service-box service-text">
                    <h4>Coming Soon</h4>
                    <p>Details will be available soon. Stay tuned for updates.</p>

                    <a href="#" class="learn-more">— Learn more</a>
                </div>
            </div>
            <div class="col-md-4">
                <div
                    class="service-box border border-primary rounded ratio ratio-1x1 d-flex align-items-center justify-content-center">
                    <span class="text-primary fw-bold"></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-box service-text">
                    <h4>Coming Soon</h4>
                    <p>Details will be available soon. Stay tuned for updates.</p>

                    <a href="#" class="learn-more">— Learn more</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>