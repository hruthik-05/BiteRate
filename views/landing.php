<div id="landingPage" class="page active landing">
  <section class="landing-hero">
    <div class="particles" aria-hidden="true"><canvas id="particlesCanvas"></canvas></div>
    <div class="container hero-inner">
      <h1 class="hero-title" id="heroTitle">
        <span class="hero-3d">Welcome to Biterate</span>
      </h1>
      <p class="hero-tag">Smart restaurant management and real user ratings — discover, rate, and manage with delight.</p>
      <div class="hero-ctas">
        <a href="index.php?page=register" class="btn btn-primary glow-btn">Get Started</a>
        <a href="index.php?page=home" class="btn btn-secondary">Explore Restaurants</a>
      </div>
      <div class="floating-shapes" aria-hidden="true">
        <span class="shape s1"></span>
        <span class="shape s2"></span>
        <span class="shape s3"></span>
      </div>
    </div>
  </section>

  <section class="container features" id="features">
    <h2 class="section-title">Core Modules</h2>
    <div class="cards-grid">
      <div class="card feature-card" data-tilt data-tilt-max="8" data-tilt-speed="600">
        <div class="feature-icon">🍽️</div>
        <h3>Restaurants</h3>
        <p>Manage menus, details, and availability with sleek, intuitive controls.</p>
      </div>
      <div class="card feature-card" data-tilt data-tilt-max="8" data-tilt-speed="600">
        <div class="feature-icon">⭐</div>
        <h3>Ratings</h3>
        <p>Dish-level ratings with glowing stars and instant feedback delight.</p>
      </div>
      <div class="card feature-card" data-tilt data-tilt-max="8" data-tilt-speed="600">
        <div class="feature-icon">🔒</div>
        <h3>Auth</h3>
        <p>Secure authentication for diners and owners with a smooth experience.</p>
      </div>
      <div class="card feature-card" data-tilt data-tilt-max="8" data-tilt-speed="600">
        <div class="feature-icon">📊</div>
        <h3>Dashboard</h3>
        <p>At-a-glance insights with clean visuals and effortless navigation.</p>
      </div>
    </div>
  </section>

  <section class="about" id="about">
    <div class="container about-inner">
      <div class="about-text reveal">
        <h2 class="section-title">About Biterate</h2>
        <p>Biterate blends intuitive UX with powerful tools to make restaurant discovery and management a joy. Built for speed, clarity, and delight.</p>
        <p>From dish-level ratings to owner dashboards, everything is designed to feel modern, polished, and responsive.</p>
      </div>
    </div>
  </section>

  <footer class="landing-footer">
    <div class="container footer-inner">
      <div class="socials">
        <a href="#" aria-label="Twitter" class="social"></a>
        <a href="#" aria-label="Instagram" class="social"></a>
        <a href="#" aria-label="GitHub" class="social"></a>
      </div>
      <p class="copy">© <?php echo date('Y'); ?> Biterate. All rights reserved.</p>
    </div>
  </footer>
</div>

<!-- VanillaTilt CDN -->
<script src="https://unpkg.com/vanilla-tilt@1.8.1/dist/vanilla-tilt.min.js"></script>
<!-- Landing JS -->
<script src="assets/js/landing.js"></script>
