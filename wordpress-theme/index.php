<?php get_header(); ?>

<main>
  <section class="hero" id="home">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow">Building Digital Experiences That Drive Results</span>
        <h1>We help businesses grow with innovative digital solutions, beautiful design, and powerful technology.</h1>
        <p>Custom websites, e-commerce growth, and brand experiences built for speed, conversion, and reliability.</p>
        <div class="hero-actions">
          <a class="button button-primary" href="#services">Our Services</a>
          <a class="button button-secondary" href="#portfolio">View Portfolio</a>
        </div>
        <ul class="hero-stats" aria-label="Agency highlights">
          <li><strong>10+</strong> Years Experience</li>
          <li><strong>200+</strong> Projects Completed</li>
          <li><strong>50+</strong> Happy Clients</li>
          <li><strong>24/7</strong> Support Available</li>
        </ul>
      </div>
      <div class="hero-image" aria-hidden="true">
        <div class="hero-image-card">
          <div class="hero-image-label">Nexora</div>
        </div>
      </div>
    </div>
  </section>

  <section class="section services" id="services">
    <div class="container">
      <div class="section-heading">
        <p class="section-subtitle">What We Do</p>
        <h2>We provide end-to-end digital solutions to help your business grow in the digital world.</h2>
      </div>
      <div class="service-grid">
        <article class="card">
          <h3>Web Development</h3>
          <p>Custom websites and web applications built to scale with your business and drive results.</p>
        </article>
        <article class="card">
          <h3>E-commerce Solutions</h3>
          <p>Powerful online stores that convert visitors into customers and improve shopping experience.</p>
        </article>
        <article class="card">
          <h3>UI/UX Design</h3>
          <p>Beautiful, intuitive designs that enhance engagement and customer satisfaction.</p>
        </article>
        <article class="card">
          <h3>Digital Marketing</h3>
          <p>Data-driven campaigns and strategy to maximize visibility, traffic, and conversions.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section features">
    <div class="container feature-grid">
      <div class="feature-item">
        <h3>Custom Solutions</h3>
        <p>Tailored solutions designed to meet your unique business requirements.</p>
      </div>
      <div class="feature-item">
        <h3>Modern Design</h3>
        <p>Stunning, user-friendly designs that create lasting impressions.</p>
      </div>
      <div class="feature-item">
        <h3>Latest Technology</h3>
        <p>We use cutting-edge technologies to build scalable and secure solutions.</p>
      </div>
      <div class="feature-item">
        <h3>Dedicated Support</h3>
        <p>Our team is always here to support you every step of the way.</p>
      </div>
    </div>
  </section>

  <section class="section stats">
    <div class="container stats-grid">
      <div class="stat-card"><span>10+</span><p>Years Experience</p></div>
      <div class="stat-card"><span>200+</span><p>Projects Completed</p></div>
      <div class="stat-card"><span>50+</span><p>Happy Clients</p></div>
      <div class="stat-card"><span>24/7</span><p>Support Available</p></div>
    </div>
  </section>

  <section class="section testimonials" id="testimonials">
    <div class="container">
      <p class="section-subtitle">Testimonials</p>
      <h2>What Our Clients Say</h2>
      <div class="testimonial-grid">
        <article class="testimonial-card">
          <p>“Nexora transformed our online presence completely. Their team is professional, creative, and delivers exceptional results.”</p>
          <footer><strong>James Carter</strong><span>CEO, TechBridge</span></footer>
        </article>
        <article class="testimonial-card">
          <p>“Highly recommended! They understood our needs perfectly and delivered a solution that exceeded our expectations.”</p>
          <footer><strong>Sarah Mitchell</strong><span>Marketing Director, GrowthLab</span></footer>
        </article>
        <article class="testimonial-card">
          <p>“Excellent communication, on-time delivery, and outstanding support. We’re very happy with the results.”</p>
          <footer><strong>David Anderson</strong><span>Founder, StartUpX</span></footer>
        </article>
      </div>
    </div>
  </section>

  <section class="section articles" id="portfolio">
    <div class="container">
      <div class="section-heading">
        <p class="section-subtitle">Latest News</p>
        <h2>Our Latest Articles</h2>
      </div>
      <div class="article-grid">
        <article class="article-card">
          <h3>Web Development in 2026</h3>
          <p>Top trends that every company should consider for a modern digital presence.</p>
          <a href="#">Read More</a>
        </article>
        <article class="article-card">
          <h3>UI/UX Design Trends</h3>
          <p>Design patterns that create strong brand connection and better conversions.</p>
          <a href="#">Read More</a>
        </article>
        <article class="article-card">
          <h3>SEO Best Practices</h3>
          <p>How to rank higher in search results with quality content and technical SEO.</p>
          <a href="#">Read More</a>
        </article>
      </div>
    </div>
  </section>

  <section class="section products" id="products">
    <div class="container">
      <div class="section-heading">
        <p class="section-subtitle">Featured Products</p>
        <h2>Explore Our Product Grid</h2>
        <p>Search and filter without reloading the page.</p>
      </div>
      <div class="product-filter-row">
        <label>
          Search products
          <input id="product-search" type="search" placeholder="Search by name or tag" aria-label="Search products" />
        </label>
        <label>
          Category
          <select id="category-filter" aria-label="Filter by category">
            <option value="all">All categories</option>
          </select>
        </label>
      </div>
      <div id="product-loading" class="product-loading">Loading products...</div>
      <?php echo do_shortcode( '[shopify_products]' ); ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
