<div id="homePage" class="page active">
  <div class="container">
        <?php if (!$restaurant): ?>
            <div class="card">
                <h3>Restaurant not found.</h3>
                <p>Please go back and select a valid restaurant.</p>
            </div>
        <?php else: ?>
            <div class="restaurant-header">
                <h1><?php echo htmlspecialchars($restaurant['name']); ?></h1>
                <p class="restaurant-address"><?php echo htmlspecialchars($restaurant['address'] ?? 'Address not available'); ?></p>
            </div>

            <div class="menu-section">
                <h2>Menu</h2>
                <?php if (empty($menuItems)): ?>
                    <p class="no-data-text">No menu items available yet.</p>
                <?php else: ?>
                    <div class="menu-list">
                        <?php foreach ($menuItems as $item): ?>
                            <div class="menu-item">
                                <div class="menu-item-info">
                                    <h3 class="dish-title"><?php echo htmlspecialchars($item['item_name']); ?></h3>
                                    <p class="dish-price-tag">$<?php echo htmlspecialchars(number_format($item['price'] ?? 0, 2)); ?></p>
                                    <div class="rating-summary">
                                        <div class="stars">
                                            <?php echo generateStarDisplay($item['avg_rating'] ?? 0); ?>
                                        </div>
                                        <span class="avg-value"><?php echo number_format($item['avg_rating'] ?? 0, 1); ?>/5</span>
                                        <span class="rating-count">(<?php echo $item['total_reviews'] ?? 0; ?> reviews)</span>
                                    </div>
                                </div>
                                <div class="menu-item-actions">
                                    <a class="btn btn-secondary" href="index.php?page=rate&itemId=<?php echo $item['item_id']; ?>&restaurantId=<?php echo $restaurant['restaurant_id']; ?>">Rate this dish</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>