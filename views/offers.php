<?php
// Expects $offers array from index.php
?>
<div id="offersPage" class="page active">
  <section class="container">
    <header class="restaurant-header" style="margin-top:1rem;">
      <h1>Current Offers</h1>
      <p class="hero-tag">Discover promotions from restaurant owners near you.</p>
    </header>

    <?php if (empty($offers)): ?>
      <p class="no-data-text">No active offers at the moment. Please check back later.</p>
    <?php else: ?>
      <div class="cards-grid">
        <?php foreach ($offers as $offer): ?>
          <article class="card has-score" style="--score-color: var(--color-primary);">
            <header class="dish-header" style="margin-bottom:0.5rem;">
              <h3><?php echo htmlspecialchars($offer['title']); ?></h3>
              <?php if (!is_null($offer['discount_percent'])): ?>
                <span class="score-badge score-90"><?php echo htmlspecialchars(number_format($offer['discount_percent'], 0)); ?>% OFF</span>
              <?php endif; ?>
            </header>
            <p style="margin-bottom:0.75rem;"><?php echo nl2br(htmlspecialchars($offer['description'])); ?></p>
            <div class="rating-summary" style="display:flex; gap:0.5rem; flex-wrap:wrap;">
              <span class="rating-count" title="Restaurant">🍽️ <?php echo htmlspecialchars($offer['restaurant_name']); ?></span>
              <?php if (!empty($offer['restaurant_address'])): ?>
                <span class="rating-count" title="Address">📍 <?php echo htmlspecialchars($offer['restaurant_address']); ?></span>
              <?php endif; ?>
              <?php if (!is_null($offer['valid_until'])): ?>
                <span class="rating-count" title="Valid until">⏰ Valid until: <?php echo htmlspecialchars($offer['valid_until']); ?></span>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
