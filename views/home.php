<div id="homePage" class="page active">
    <div class="container">
        <div class="hero">
            <h1>Find the Best Dishes</h1>
            <p>Rate and discover amazing food items, not just restaurants</p>
            <div class="search-container">
                <form action="index.php" method="GET">
                    <input type="hidden" name="action" value="search">
                    <input type="text" class="search-input" placeholder="Search for dishes like 'best burger', 'pizza', 'sushi'..." name="query" id="searchInput">
                    <button type="submit" class="search-btn">🔍</button>
                </form>
            </div>
        </div>

        <div class="cards-grid" id="featuredRestaurants">
            <?php 
            // $data is set in index.php (either searchResults or featuredRestaurants)
            if (empty($data)): ?>
                <div class="card">
                    <h3>No results  found.</h3>
                    <p>Try searching  for something else!</p>
                </div>
            <?php else: ?>
                <?php foreach ($data as $item): ?>
                    <div class="card">
                        <?php if ($page === 'search'): // Display Dish Card from searchDishes() ?>
                            <div class="card-info">
                                <h3 class="dish-title">Dish: <?php echo htmlspecialchars($item['item_name']); ?></h3>
                                <p class="dish-price-tag">$<?php echo htmlspecialchars(number_format($item['price'] ?? 0, 2)); ?></p>
                                <p class="restaurant-link">From: <?php echo htmlspecialchars($item['restaurant_name'] ?? 'Unknown Restaurant'); ?></p>
                            </div>
                            <div class="rating-summary">
                                <div class="stars">
                                    <?php echo generateStarDisplay($item['avg_rating'] ?? 0); ?>
                                </div>
                                <span class="avg-value"><?php echo number_format($item['avg_rating'] ?? 0, 1); ?>/5</span>
                                <span class="rating-count">(<?php echo $item['total_reviews'] ?? 0; ?> reviews)</span>
                            </div>
                            <a href="index.php?page=restaurant&id=<?php echo $item['restaurant_id']; ?>" class="btn btn-secondary card-btn">View Restaurant Menu</a>
                        <?php else: // Display Restaurant Card from getFeaturedRestaurants() ?>
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="restaurant-address"><?php echo htmlspecialchars($item['address'] ?? 'Address not available'); ?></p>
                            <div class="rating-summary">
                                <div class="stars">
                                    <?php echo generateStarDisplay($item['avg_rating'] ?? 0); ?>
                                </div>
                                <span class="avg-value"><?php echo number_format($item['avg_rating'] ?? 0, 1); ?>/5</span>
                                <span class="rating-count">(<?php echo $item['total_reviews'] ?? 0; ?> reviews)</span>
                            </div>
                            <p class="dish-count-text"><?php echo $item['total_dishes'] ?? 0; ?> dishes available</p>
                            <a href="index.php?page=restaurant&id=<?php echo $item['restaurant_id']; ?>" class="btn btn-primary card-btn">View Menu</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>