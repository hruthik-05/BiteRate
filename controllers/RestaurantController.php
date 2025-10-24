<?php
// Handles owner dashboard actions like menu management and info updates.

class RestaurantController {
    
    public static function handleAddMenuItem() {
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'owner') {
            $ownerRestaurant = DatabaseFunctions::getRestaurantByOwnerId($_SESSION['user']['user_id']);
            if ($ownerRestaurant) {
                DatabaseFunctions::addMenuItem($ownerRestaurant['restaurant_id'], $_POST['itemName'], $_POST['itemPrice']);
            }
        }
        return 'dashboard';
    }

    public static function handleUpdateRestaurantInfo() {
        $alertMessage = '';
        $alertType = '';
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'owner') {
            // Update the restaurant info (using direct PDO query from your original code)
            global $pdo; 
            $stmt = $pdo->prepare("UPDATE restaurants SET name = ?, address = ? WHERE owner_id = ?");
            $stmt->execute([$_POST['editRestaurantName'], $_POST['editRestaurantAddress'], $_SESSION['user']['user_id']]);
            $alertMessage = 'Restaurant information updated successfully!';
            $alertType = 'success';
        }
        return [
            'alertMessage' => $alertMessage, 
            'alertType' => $alertType, 
            'page' => 'dashboard'
        ];
    }

    public static function handleDeleteMenuItem() {
        DatabaseFunctions::deleteMenuItem($_POST['itemId']);
        return 'dashboard';
    }

    public static function handleAddOffer() {
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'owner') {
            $ownerRestaurant = DatabaseFunctions::getRestaurantByOwnerId($_SESSION['user']['user_id']);
            if ($ownerRestaurant) {
                $title = trim($_POST['offerTitle'] ?? '');
                $desc = trim($_POST['offerDescription'] ?? '');
                $discount = $_POST['offerDiscount'] !== '' ? (float)$_POST['offerDiscount'] : null;
                $validUntil = $_POST['offerValidUntil'] !== '' ? $_POST['offerValidUntil'] : null;
                if ($title !== '' && $desc !== '') {
                    DatabaseFunctions::addOffer($ownerRestaurant['restaurant_id'], $title, $desc, $discount, $validUntil);
                }
            }
        }
        return 'dashboard';
    }

    public static function handleToggleOffer() {
        if (isset($_POST['offerId']) && isset($_POST['active'])) {
            DatabaseFunctions::toggleOfferActive((int)$_POST['offerId'], (int)$_POST['active']);
        }
        return 'dashboard';
    }

    public static function handleDeleteOffer() {
        if (isset($_POST['offerId'])) {
            DatabaseFunctions::deleteOffer((int)$_POST['offerId']);
        }
        return 'dashboard';
    }
}
?>