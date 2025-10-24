<div id="ratePage" class="page active">
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">Rate This Dish</h2>
            
            <?php 
                // $currentDish is set in index.php
                $restaurantId = (int)$_GET['restaurantId'];
            ?>
            <div id="dishInfo" class="dish-info-section">
                <h3 class="dish-name"><?php echo htmlspecialchars($currentDish['item_name']); ?></h3>
                <p class="restaurant-name"><?php echo htmlspecialchars($currentDish['restaurant_name']); ?></p>
                <p class="dish-price-large">$<?php echo htmlspecialchars($currentDish['price']); ?></p>
            </div>

            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="rateDish">
                <input type="hidden" name="itemId" value="<?php echo htmlspecialchars($_GET['itemId']); ?>">
                <input type="hidden" name="restaurantId" value="<?php echo htmlspecialchars($restaurantId); ?>">
                <div class="form-group">
                    <label>Your Rating</label>
                    <div class="rating-input-group">
                        <div class="stars" id="ratingStars">
                            <span class="star" data-rating="1">⭐</span>
                            <span class="star" data-rating="2">⭐</span>
                            <span class="star" data-rating="3">⭐</span>
                            <span class="star" data-rating="4">⭐</span>
                            <span class="star" data-rating="5">⭐</span>
                        </div>
                        <input type="number" id="ratingNumberInput" name="stars" min="1" max="5" value="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="ratingComment">Your Review (Optional)</label>
                    <textarea id="ratingComment" name="comment" rows="4" placeholder="Tell others about your experience with this dish..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary full-width">Submit Rating</button>
            </form>
        </div>
    </div>
</div>