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
           As a digital marketing company with a strong sense of priorities, we stay focused on the basics,
which is - Page One ranking for your website in the search results in Google and other search
engines as the primary Goal of your digital marketing investment!

Yes, we are talking about top quality Search Engine Optimization [SEO] here because three-
fourths of digital marketing comprises SEO or what is known as unpaid web promotion.

The term “unpaid” means, that the search engines will not charge you anything for the SEO that
you are doing. It does not mean you need not pay anything to service providers who manage
the SEO work for your website.
          </p>

          <!-- ✅ Image with Caption -->
  <div class="text-center mt-3">
  <figure>
    <img 
      src="https://capstonedigitalsolutions.com/wp-content/uploads/2025/09/about1.jpg"
      class="img-fluid"
      alt="About Us Image"
      style="display: inline-block; margin: 0; border: 2px solid #ddd;overflow: hidden;">
    
    <figcaption 
      class="text-muted fw-semibold"
      style="font-size: 1.2rem; text-align: left; border: 2px solid #2847e6; border-top: none; padding: 2rem; border-radius: 0 0 5px 5px;">
      We Mean Business... and we Will be Happy to see You Gain Leads and Business!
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
            <p>Organic traffic flowing into your website means visitors who had searched for stuff you sell, found your webpage on Page One of Google search results.</p>
          </div>

          <!-- Lead Content -->
          <div class="card-item tall-card lead-card text-white" data-aos="fade-right" data-aos-delay="200">
            <h5 class="fw-bold text-white">Get Higher Click-Through Rates</h5>
            <p>When you get relevant visitors to your website looking for what you sell, chances of such visitors clicking your products are very high.</p>
          </div>

          <!-- Extra Card -->
          <div class="card-item medium-card extra-card text-white" data-aos="fade-left" data-aos-delay="250">
            <h5 class="fw-bold text-white">More Credibility and Authority</h5>
            <p>Your audience trusts Page One ranking on Google search results because they know that only genuine and authentic websites rank so high.</p>
          </div>

          <!-- Competitive Advantage -->
          <div class="card-item medium-card apps-card text-white" data-aos="flip-left" data-aos-delay="300">
            <h5 class="fw-bold text-white">Get Competitive Advantage</h5>
            <p>Over 99% of users don't look beyond Page One of Google search results for whatever they search. Getting a website to rank on Page One is challenging though.</p>
          </div>

          <!-- High Quality Leads -->
          <div class="card-item medium-card social-card text-white" data-aos="zoom-in" data-aos-delay="400">
            <h5 class="fw-bold text-white">Genuine and High Quality Leads</h5>
            <p>Organic traffic flowing into your website and indicating purchase intent are high quality leads that your competitors keep chasing all the time.</p>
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
                <h2 class="fw-bold mt-2" style="color:#2847e6;">Why Choose Us?</h2>
                <p class="text-muted">We are fully committed to elevating our clients to new heights.</p>
                <hr>
            </div>
        </div>

        <!-- Services Rows -->
        <div class="row g-4 mb-4 align-items-center">
            <!-- Row 1: Image | Text | Image -->
            <div class="col-md-4">
                <div class="service-box ratio ratio-1x1 d-flex align-items-center justify-content-center">
                    <img src="https://capstonedigitalsolutions.com/wp-content/uploads/2025/09/Pic-4-Service-Highlight-1.jpg" alt="Service 1" class="img-fluid rounded" style="margin-top: 2.4rem;
">
                </div>
            </div>
    <div class="col-md-4">
    <div class="service-box service-text" 
         style="margin-top:; border: 2px solid #312fbd; border-radius: 5px; padding: 1rem;">
        <h4>Digital Marketing is all About Getting Traffic Flowing to Your Website</h4>
        <p>Your digital marketing doesn't start without a website and if you don't have one, you need to get
        one to get started with SEO before anything else.</p>
        <a href="https://capstonedigitalsolutions.com/services/" class="learn-more">— Learn more</a>
    </div>
</div>

            <div class="col-md-4">
                <div class="service-box ratio ratio-1x1 d-flex align-items-center justify-content-center">
                    <img src="https://capstonedigitalsolutions.com/wp-content/uploads/2025/09/Pic-4-Service-Highlight-3.jpg" alt="Service 2" class="img-fluid rounded" style="margin-top:52px">
                </div>
            </div>
        </div>

        <div class="row g-4 align-items-center">
            <!-- Row 2: Text | Image | Text -->
            <div class="col-md-4">
                <div class="service-box service-text"style="margin-bottom: 12rem !important; 
            border: 2px solid #3d484c; 
            border-top: 0; 
            border-radius: 0 0 5px 5px; 
            padding: 2rem;">
                    <h4>9 Customers out of 10 Search Online Before Buying Anything</h4>
                    <p>Almost all these customers do their search on Google and all of them choose a seller from Page
                     One of the search results that they come across.</p>
                    <a href="https://capstonedigitalsolutions.com/services/" class="learn-more">— Learn more</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-box ratio ratio-1x1 d-flex align-items-center justify-content-center">
                    <img src="https://capstonedigitalsolutions.com/wp-content/uploads/2025/09/Pic-4-Service-Highlight-2.jpg" alt="Service 3" class="img-fluid rounded">
                </div>
            </div>
            <div class="col-md-4">
 <div class="service-box service-text"style="margin-bottom: 12rem !important; 
            border: 2px solid #312fbd; 
            border-top: 0; 
            border-radius: 0 0 5px 5px; 
            padding: 2rem;">                    <h4>Also Known as Paid Promotion on the web, PPC Boosts Your Campaign</h4>
                    <p>PPC advertising is necessary if not unavoidable when launching a promotional campaign for a
new product, service or event and a lot more.</p>
                    <a href="https://capstonedigitalsolutions.com/services/" class="learn-more">— Learn more</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>