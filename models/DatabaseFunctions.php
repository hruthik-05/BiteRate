<?php
// This file is the Model layer (M) - it handles all direct database interaction.

/**
 * Handles all database interactions (CRUD).
 */
class DatabaseFunctions {
    
    // Helper function to get the global PDO object
    private static function getPdo() {
        global $pdo;
        return $pdo;
    }

    /**
     * Registers a new user and, if applicable, a restaurant.
     */
    public static function registerUser($name, $email, $password, $role, $restaurantName = null, $restaurantAddress = null) {
        $pdo = self::getPdo();

        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already registered!'];
        }

        // Hash the password for security
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password_hash, $role]);
        $userId = $pdo->lastInsertId();

        // If role is owner, insert restaurant details
        if ($role === 'owner') {
            $stmt = $pdo->prepare("INSERT INTO restaurants (owner_id, name, address) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $restaurantName, $restaurantAddress]);
        }

        return ['success' => true, 'message' => 'Account created successfully!'];
    }

    /**
     * Logs in a user by verifying their credentials.
     */
    public static function loginUser($email, $password) {
        $pdo = self::getPdo();

        $stmt = $pdo->prepare("SELECT user_id, name, password_hash, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            return ['success' => true, 'user' => $user];
        } else {
            return ['success' => false, 'message' => 'Invalid email or password!'];
        }
    }

    /**
     * Validates user's email and name to initiate password reset.
     */
    public static function requestPasswordReset($email, $name) {
        $pdo = self::getPdo();

        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND name = ?");
        $stmt->execute([$email, $name]);
        $user = $stmt->fetch();

        if ($user) {
            return [
                'success' => true, 
                'message' => 'Identity confirmed. Please set your new password.',
                'user_id' => $user['user_id']
            ];
        } else {
            return [
                'success' => false, 
                'message' => 'Could not find a user matching the provided email and full name.'
            ];
        }
    }

    /**
     * Resets the user's password using the confirmed user ID.
     */
    public static function resetUserPassword($userId, $newPassword) {
        $pdo = self::getPdo();
        
        // Hash the new password
        $password_hash = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
        $success = $stmt->execute([$password_hash, $userId]);

        if ($success) {
            return ['success' => true, 'message' => 'Password reset successfully. Please log in with your new password.'];
        } else {
            return ['success' => false, 'message' => 'Failed to update password.'];
        }
    }

    /**
     * Fetches a list of featured restaurants with their average ratings and review counts.
     */
    public static function getFeaturedRestaurants() {
        $pdo = self::getPdo();
        $sql = "SELECT r.restaurant_id, r.name, r.address, 
                COUNT(DISTINCT mi.item_id) AS total_dishes,
                IFNULL(AVG(rt.stars), 0) AS avg_rating,
                COUNT(DISTINCT rt.rating_id) AS total_reviews
                FROM restaurants r
                LEFT JOIN menu_items mi ON r.restaurant_id = mi.restaurant_id
                LEFT JOIN ratings rt ON mi.item_id = rt.item_id
                GROUP BY r.restaurant_id
                ORDER BY avg_rating DESC
                LIMIT 12";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Fetches a restaurant by its owner's ID.
     */
    public static function getRestaurantByOwnerId($ownerId) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("SELECT * FROM restaurants WHERE owner_id = ?");
        $stmt->execute([$ownerId]);
        return $stmt->fetch();
    }
    
    /**
     * Fetches a restaurant by its ID. (Helper function for view)
     */
    public static function getRestaurantDetails($restaurantId) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("SELECT * FROM restaurants WHERE restaurant_id = ?");
        $stmt->execute([$restaurantId]);
        return $stmt->fetch();
    }

    /**
     * Updates restaurant information.
     */
    public static function updateRestaurantInfo($name, $address, $ownerId) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("UPDATE restaurants SET name = ?, address = ? WHERE owner_id = ?");
        return $stmt->execute([$name, $address, $ownerId]);
    }

    /**
     * Fetches menu items for a specific restaurant, including their average ratings and review counts.
     */
    public static function getMenuItems($restaurantId) {
        $pdo = self::getPdo();
        $sql = "SELECT mi.*, IFNULL(AVG(r.stars), 0) AS avg_rating, COUNT(r.rating_id) AS total_reviews
                FROM menu_items mi
                LEFT JOIN ratings r ON mi.item_id = r.item_id
                WHERE mi.restaurant_id = ?
                GROUP BY mi.item_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$restaurantId]);
        return $stmt->fetchAll();
    }

    /**
     * Adds a new menu item to a restaurant.
     */
    public static function addMenuItem($restaurantId, $itemName, $price) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("INSERT INTO menu_items (restaurant_id, item_name, price) VALUES (?, ?, ?)");
        return $stmt->execute([$restaurantId, $itemName, $price]);
    }

    /**
     * Deletes a menu item from the database.
     */
    public static function deleteMenuItem($itemId) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE item_id = ?");
        return $stmt->execute([$itemId]);
    }

    /**
     * Fetches all feedback for a restaurant's menu items.
     */
    public static function getFeedbackForRestaurant($restaurantId) {
        $pdo = self::getPdo();
        $sql = "SELECT r.stars, r.comment, r.created_at, u.name AS user_name, mi.item_name
                FROM ratings r
                JOIN menu_items mi ON r.item_id = mi.item_id
                JOIN users u ON r.user_id = u.user_id
                WHERE mi.restaurant_id = ?
                ORDER BY r.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$restaurantId]);
        return $stmt->fetchAll();
    }

    /**
     * Submits a rating for a specific dish.
     */
    public static function rateDish($itemId, $userId, $stars, $comment) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("INSERT INTO ratings (item_id, user_id, stars, comment) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$itemId, $userId, $stars, $comment]);
    }

    /**
     * Fetches a single menu item by its ID.
     */
    public static function getMenuItemById($itemId) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("SELECT mi.*, r.name AS restaurant_name FROM menu_items mi JOIN restaurants r ON mi.restaurant_id = r.restaurant_id WHERE mi.item_id = ?");
        $stmt->execute([$itemId]);
        return $stmt->fetch();
    }

    /**
     * Fetches ratings for a single dish.
     */
    public static function getRatingsForDish($itemId) {
        $pdo = self::getPdo();
        $sql = "SELECT r.*, u.name AS user_name FROM ratings r JOIN users u ON r.user_id = u.user_id WHERE r.item_id = ? ORDER BY r.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$itemId]);
        return $stmt->fetchAll();
    }

    /**
     * Searches for dishes based on a query string.
     */
    public static function searchDishes($query) {
        $pdo = self::getPdo();
        $sql = "SELECT mi.*, r.name AS restaurant_name, r.address AS restaurant_address,
                IFNULL(AVG(rt.stars), 0) AS avg_rating, COUNT(rt.rating_id) AS total_reviews
                FROM menu_items mi
                LEFT JOIN restaurants r ON mi.restaurant_id = r.restaurant_id
                LEFT JOIN ratings rt ON mi.item_id = rt.item_id
                WHERE mi.item_name LIKE ?
                GROUP BY mi.item_id
                ORDER BY avg_rating DESC
                LIMIT 10";
        $stmt = $pdo->prepare($sql);
        $searchTerm = "%{$query}%";
        $stmt->execute([$searchTerm]);
        return $stmt->fetchAll();
    }

    /**
     * Search restaurants by name, cuisine, or address, with optional location filter.
     * Returns top 50 matching restaurants ordered by average rating desc.
     */
   /**
     * Search restaurants by name or address.
     * Returns top 50 matching restaurants ordered by average dish rating desc.
     */
    public static function searchRestaurants($query = '', $location = '') {
        $pdo = self::getPdo();
        $query = trim($query);

        $params = [];
        $whereParts = [];
        $searchTerms = [];

        // Combine query and location into one general search term for simplicity
        if ($query !== '') {
            $searchTerms[] = $query;
        }
        if ($location !== '') {
            $searchTerms[] = $location;
        }
        
        $fullQuery = implode(' ', $searchTerms);

        if ($fullQuery !== '') {
            // Search only on the available columns: name and address
            $whereParts[] = "(r.name LIKE ? OR r.address LIKE ?)";
            $qterm = "%{$fullQuery}%";
            $params[] = $qterm;
            $params[] = $qterm;
        }

        $whereSQL = '';
        if (!empty($whereParts)) {
            $whereSQL = 'WHERE ' . implode(' AND ', $whereParts);
        }

        // Calculate restaurant rating by averaging ratings across all its menu items
        $sql = "SELECT 
                    r.restaurant_id, r.name, r.address, 
                    COALESCE(AVG(rt.stars), 0) AS avg_rating, 
                    COUNT(DISTINCT rt.rating_id) AS total_reviews
                FROM restaurants r
                LEFT JOIN menu_items mi ON r.restaurant_id = mi.restaurant_id
                LEFT JOIN ratings rt ON mi.item_id = rt.item_id
                $whereSQL
                GROUP BY r.restaurant_id
                ORDER BY avg_rating DESC
                LIMIT 50";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /* ----------------------------------------------------------------------
     | Offers (Restaurant promotions)
     | Table expected: offers(offer_id PK AI, restaurant_id FK, title, description,
     | discount_percent DECIMAL(5,2) NULL, valid_until DATE NULL, is_active TINYINT(1) DEFAULT 1,
     | created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)
     |-----------------------------------------------------------------------*/
    public static function addOffer($restaurantId, $title, $description, $discountPercent = null, $validUntil = null) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("INSERT INTO offers (restaurant_id, title, description, discount_percent, valid_until, is_active) VALUES (?, ?, ?, ?, ?, 1)");
        return $stmt->execute([$restaurantId, $title, $description, $discountPercent, $validUntil]);
    }

    public static function getActiveOffers() {
        $pdo = self::getPdo();
        $sql = "SELECT o.*, r.name AS restaurant_name, r.address AS restaurant_address
                FROM offers o
                JOIN restaurants r ON o.restaurant_id = r.restaurant_id
                WHERE o.is_active = 1 AND (o.valid_until IS NULL OR o.valid_until >= CURDATE())
                ORDER BY o.created_at DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public static function getOffersByRestaurant($restaurantId) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("SELECT * FROM offers WHERE restaurant_id = ? ORDER BY created_at DESC");
        $stmt->execute([$restaurantId]);
        return $stmt->fetchAll();
    }

    public static function toggleOfferActive($offerId, $active) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("UPDATE offers SET is_active = ? WHERE offer_id = ?");
        return $stmt->execute([(int)$active, $offerId]);
    }

    public static function deleteOffer($offerId) {
        $pdo = self::getPdo();
        $stmt = $pdo->prepare("DELETE FROM offers WHERE offer_id = ?");
        return $stmt->execute([$offerId]);
    }
}
?>