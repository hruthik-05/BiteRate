<?php
// Handles customer rating submission logic.

class RatingController {
    
    public static function handleRateDish() {
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'customer') {
            DatabaseFunctions::rateDish($_POST['itemId'], $_SESSION['user']['user_id'], $_POST['stars'], $_POST['comment']);
            
            // Use session variables to pass success message across the redirect
            $_SESSION['alert_message'] = 'Thank you for your rating!';
            $_SESSION['alert_type'] = 'success';
            
            // Redirect back to the restaurant page
            header("Location: index.php?page=restaurant&id=" . $_POST['restaurantId']);
            exit();
        }
    }
}
?>