<?php get_header(); ?>
<main>
  <section class="hero" id="home">
    <div class="container hero-grid">
      <div class="hero-copy">
        <p class="eyebrow">Fast. Safe. Local.</p>
        <h1>Reliable Packers & Movers for Every Move</h1>
        <p>From home relocation to office shifting, PackPro Movers delivers a smooth moving experience with trusted professionals, secure packing, and on-time delivery.</p>
        <div class="hero-actions">
          <a href="#contact" class="btn btn-primary">Book a Free Estimate</a>
          <a href="#services" class="btn btn-secondary">View Services</a>
        </div>
      </div>
      <div class="hero-card">
        <div class="hero-card-inner">
          <h2>Why Choose Us?</h2>
          <ul>
            <li>Trusted local moving specialists</li>
            <li>Secure packing & custom crates</li>
            <li>Transparent pricing with no hidden fees</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="services-section" id="services">
    <div class="container section-header">
      <span class="section-label">Our Services</span>
      <h2>Comprehensive Moving Solutions</h2>
      <p>Choose the service that fits your move. We handle residential, commercial, and specialty relocation with care and expertise.</p>
    </div>
    <div class="container services-grid">
      <article class="service-card fade-up">
        <div class="service-icon">🏠</div>
        <h3>Residential Moving</h3>
        <p>Full-service home relocation including packing, loading, transport, and unpacking so your move is effortless.</p>
      </article>
      <article class="service-card fade-up delay-1">
        <div class="service-icon">🏢</div>
        <h3>Office Relocation</h3>
        <p>Minimize downtime with efficient office shifting, equipment handling, and precise setup support.</p>
      </article>
      <article class="service-card fade-up delay-2">
        <div class="service-icon">📦</div>
        <h3>Specialty Packing</h3>
        <p>Expert packing for fragile, bulky, or high-value items to secure everything from antiques to electronics.</p>
      </article>
    </div>
  </section>

  <section class="process-section" id="process">
    <div class="container section-header">
      <span class="section-label">How It Works</span>
      <h2>Three Simple Steps to Move</h2>
    </div>
    <div class="container process-grid">
      <div class="process-step fade-up">
        <h3>1. Request a Quote</h3>
        <p>Fill the form or call our team to get a custom moving plan and cost estimate quickly.</p>
      </div>
      <div class="process-step fade-up delay-1">
        <h3>2. Pack with Care</h3>
        <p>Our crew packs belongings using premium materials and handles items with professional care.</p>
      </div>
      <div class="process-step fade-up delay-2">
        <h3>3. Move & Deliver</h3>
        <p>We transport your goods safely and deliver on schedule so you can settle in without stress.</p>
      </div>
    </div>
  </section>

  <section class="contact-section" id="contact">
    <div class="container contact-grid">
      <div class="contact-copy fade-up">
        <span class="section-label">Get In Touch</span>
        <h2>Start Your Move Today</h2>
        <p>Complete the form below and our relocation specialists will contact you with a tailored moving plan.</p>
      </div>
      <form class="contact-form fade-up delay-1" id="contactForm">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="Your full name" required />

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder="(123) 456-7890" pattern="[0-9()\-\s]+" required />

        <label for="service">Service Selection</label>
        <select id="service" name="service" required>
          <option value="">Choose a service</option>
          <option>Residential Moving</option>
          <option>Office Relocation</option>
          <option>Specialty Packing</option>
        </select>

        <button type="submit" class="btn btn-primary">Submit Request</button>
        <p class="form-message" id="formMessage" aria-live="polite"></p>
      </form>
    </div>
  </section>
</main>
<?php get_footer(); ?>
