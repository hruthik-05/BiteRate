<div id="dashboardPage" class="page active">
    <div class="container">
        <h1 class="page-title">Restaurant Dashboard</h1>
        <?php
            // $ownerRestaurant is set in index.php
            $dashboardTab = $_GET['tab'] ?? 'menu';
        ?>
        <div class="dashboard-nav">
            <a href="index.php?page=dashboard&tab=menu" class="btn <?php echo $dashboardTab === 'menu' ? 'active' : ''; ?>">Menu Management</a>
            <a href="index.php?page=dashboard&tab=offers" class="btn <?php echo $dashboardTab === 'offers' ? 'active' : ''; ?>">Offers</a>
            <a href="index.php?page=dashboard&tab=restaurant" class="btn <?php echo $dashboardTab === 'restaurant' ? 'active' : ''; ?>">Restaurant Info</a>
            <a href="index.php?page=dashboard&tab=feedback" class="btn <?php echo $dashboardTab === 'feedback' ? 'active' : ''; ?>">Customer Feedback</a>
        </div>

        <div id="menuTab" class="dashboard-tab" style="display: <?php echo $dashboardTab === 'menu' ? 'block' : 'none'; ?>">
            <div class="dashboard-content">
                <div class="dashboard-header-group">
                    <h2 class="dashboard-section-title">Menu Items</h2>
                </div>
                
                <form action="index.php" method="POST" class="add-item-form">
                    <input type="hidden" name="action" value="addMenuItem">
                    <h3 class="form-section-title">Add New Menu Item</h3>
                    <div class="grid-form">
                        <div class="form-group">
                            <label for="itemName">Item Name</label>
                            <input type="text" id="itemName" name="itemName" placeholder="e.g., Classic Burger" required>
                        </div>
                        <div class="form-group">
                            <label for="itemPrice">Price ($)</label>
                            <input type="number" id="itemPrice" name="itemPrice" step="0.01" placeholder="12.99" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary form-submit-btn">Add Item</button>
                </form>
                
                <div id="menuItems" class="menu-list">
                    <?php if ($ownerRestaurant): ?>
                        <?php $menuItems = DatabaseFunctions::getMenuItems($ownerRestaurant['restaurant_id']); ?>
                        <?php if (empty($menuItems)): ?>
                            <p class="no-data-text">No menu items yet. Add your first dish!</p>
                        <?php else: ?>
                            <?php foreach ($menuItems as $item): ?>
                                <div class="menu-item">
                                    <div class="menu-item-info">
                                        <h4><?php echo htmlspecialchars($item['item_name']); ?></h4>
                                        <p class="item-price-text">$<?php echo htmlspecialchars(number_format($item['price'], 2)); ?></p>
                                        <div class="rating-summary">
                                            <span class="avg-rating-text">Average Rating: <?php echo number_format($item['avg_rating'], 1); ?></span>
                                            <span class="rating-count">(<?php echo $item['total_reviews']; ?> reviews)</span>
                                        </div>
                                    </div>
                                    <div class="menu-item-actions">
                                        <form action="index.php" method="POST" class="inline-form">
                                            <input type="hidden" name="action" value="deleteMenuItem">
                                            <input type="hidden" name="itemId" value="<?php echo $item['item_id']; ?>">
                                            <button type="submit" class="btn btn-secondary btn-small action-btn-danger" onclick="return confirm('Are you sure you want to delete this menu item?')">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div id="offersTab" class="dashboard-tab" style="display: <?php echo $dashboardTab === 'offers' ? 'block' : 'none'; ?>;">
            <div class="dashboard-content">
                <h2 class="dashboard-section-title">Offers</h2>
                <?php if ($ownerRestaurant): ?>
                <form action="index.php" method="POST" class="add-item-form">
                    <input type="hidden" name="action" value="addOffer">
                    <h3 class="form-section-title">Create New Offer</h3>
                    <div class="grid-form">
                        <div class="form-group">
                            <label for="offerTitle">Title</label>
                            <input type="text" id="offerTitle" name="offerTitle" placeholder="e.g., Weekend Special" required>
                        </div>
                        <div class="form-group">
                            <label for="offerDiscount">Discount (%)</label>
                            <input type="number" id="offerDiscount" name="offerDiscount" step="0.01" min="0" max="100" placeholder="e.g., 20">
                        </div>
                        <div class="form-group">
                            <label for="offerValidUntil">Valid Until</label>
                            <input type="date" id="offerValidUntil" name="offerValidUntil">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="offerDescription">Description</label>
                        <textarea id="offerDescription" name="offerDescription" rows="3" placeholder="Describe the offer details" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Offer</button>
                </form>

                <div id="offersList" class="menu-list" style="margin-top: 1rem;">
                    <?php $offers = DatabaseFunctions::getOffersByRestaurant($ownerRestaurant['restaurant_id']); ?>
                    <?php if (empty($offers)): ?>
                        <p class="no-data-text">No offers yet. Create your first promotion!</p>
                    <?php else: ?>
                        <?php foreach ($offers as $offer): ?>
                            <div class="menu-item">
                                <div class="menu-item-info">
                                    <h4><?php echo htmlspecialchars($offer['title']); ?></h4>
                                    <p><?php echo nl2br(htmlspecialchars($offer['description'])); ?></p>
                                    <div class="rating-summary">
                                        <?php if (!is_null($offer['discount_percent'])): ?>
                                            <span class="avg-rating-text">Discount: <?php echo htmlspecialchars(number_format($offer['discount_percent'], 2)); ?>%</span>
                                        <?php endif; ?>
                                        <?php if (!is_null($offer['valid_until'])): ?>
                                            <span class="rating-count">Valid until: <?php echo htmlspecialchars($offer['valid_until']); ?></span>
                                        <?php endif; ?>
                                        <span class="rating-count">Status: <?php echo $offer['is_active'] ? 'Active' : 'Inactive'; ?></span>
                                    </div>
                                </div>
                                <div class="menu-item-actions">
                                    <form action="index.php" method="POST" class="inline-form">
                                        <input type="hidden" name="action" value="toggleOffer">
                                        <input type="hidden" name="offerId" value="<?php echo (int)$offer['offer_id']; ?>">
                                        <input type="hidden" name="active" value="<?php echo $offer['is_active'] ? 0 : 1; ?>">
                                        <button type="submit" class="btn btn-secondary btn-small"><?php echo $offer['is_active'] ? 'Deactivate' : 'Activate'; ?></button>
                                    </form>
                                    <form action="index.php" method="POST" class="inline-form">
                                        <input type="hidden" name="action" value="deleteOffer">
                                        <input type="hidden" name="offerId" value="<?php echo (int)$offer['offer_id']; ?>">
                                        <button type="submit" class="btn btn-secondary btn-small action-btn-danger" onclick="return confirm('Delete this offer?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                    <p class="no-data-text">You don't have a restaurant registered.</p>
                <?php endif; ?>
            </div>
        </div>

        <div id="restaurantTab" class="dashboard-tab" style="display: <?php echo $dashboardTab === 'restaurant' ? 'block' : 'none'; ?>">
            <div class="dashboard-content">
                <h2 class="dashboard-section-title">Restaurant Information</h2>
                <?php if ($ownerRestaurant): ?>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="updateRestaurantInfo">
                    <input type="hidden" name="restaurantId" value="<?php echo $ownerRestaurant['restaurant_id']; ?>">
                    <div class="form-group">
                        <label for="editRestaurantName">Restaurant Name</label>
                        <input type="text" id="editRestaurantName" name="editRestaurantName" value="<?php echo htmlspecialchars($ownerRestaurant['name']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="editRestaurantAddress">Address</label>
                        <input type="text" id="editRestaurantAddress" name="editRestaurantAddress" value="<?php echo htmlspecialchars($ownerRestaurant['address']); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Information</button>
                </form>
                <?php else: ?>
                    <p class="no-data-text">You don't have a restaurant registered. Please add one during registration.</p>
                <?php endif; ?>
            </div>
        </div>

        <div id="feedbackTab" class="dashboard-tab" style="display: <?php echo $dashboardTab === 'feedback' ? 'block' : 'none'; ?>">
            <div class="dashboard-content">
                <h2 class="dashboard-section-title">Customer Feedback</h2>
                <div id="feedbackList">
                    <?php if ($ownerRestaurant): ?>
                        <?php $feedback = DatabaseFunctions::getFeedbackForRestaurant($ownerRestaurant['restaurant_id']); ?>
                        <?php if (empty($feedback)): ?>
                            <p class="no-data-text">No customer feedback yet.</p>
                        <?php else: ?>
                            <?php foreach ($feedback as $comment): ?>
                                <div class="comment">
                                    <div class="comment-header">
                                        <span class="comment-author"><?php echo htmlspecialchars($comment['user_name']); ?></span>
                                        <span class="comment-date"><?php echo date('Y-m-d', strtotime($comment['created_at'])); ?></span>
                                    </div>
                                    <div class="comment-dish-info">
                                        <strong>Dish:</strong> <?php echo htmlspecialchars($comment['item_name']); ?>
                                    </div>
                                    <div class="stars comment-stars">
                                        <?php echo generateStarDisplay($comment['stars']); ?>
                                    </div>
                                    <p class="comment-body"><?php echo htmlspecialchars($comment['comment'] ?? 'No comment provided'); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="no-data-text">You don't have a restaurant registered to receive feedback.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>