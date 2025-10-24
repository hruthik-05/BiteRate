<?php

session_start();


require_once 'core/Database.php';           // PDO connection setup
require_once 'models/DatabaseFunctions.php'; // All database CRUD functions
require_once 'lib/Helpers.php';             // Utility functions like star display
require_once 'controllers/AuthController.php';
require_once 'controllers/RestaurantController.php';
require_once 'controllers/RatingController.php';

// Initialize variables
$page = $_GET['page'] ?? 'landing';
$alertMessage = '';
$alertType = '';
$searchResults = []; // Initialize for search page

// --- STEP 1: Handle Form Submissions (POST Requests) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'register':
            ['result' => $result, 'page' => $page] = AuthController::handleRegistration();
            $alertMessage = $result['message'];
            $alertType = $result['success'] ? 'success' : 'error';
            break;
        case 'login':
            ['result' => $result, 'page' => $page] = AuthController::handleLogin();
            $alertMessage = $result['message'];
            $alertType = $result['success'] ? 'success' : 'error';
            break;
        case 'addMenuItem':
            $page = RestaurantController::handleAddMenuItem();
            break;
        case 'rateDish':
            // RatingController handles redirect, so no $page update here
            RatingController::handleRateDish();
            break;
        case 'updateRestaurantInfo':
            ['alertMessage' => $alertMessage, 'alertType' => $alertType, 'page' => $page] = RestaurantController::handleUpdateRestaurantInfo();
            break;
        case 'deleteMenuItem':
            $page = RestaurantController::handleDeleteMenuItem();
            break;
        case 'addOffer':
            $page = RestaurantController::handleAddOffer();
            break;
        case 'toggleOffer':
            $page = RestaurantController::handleToggleOffer();
            break;
        case 'deleteOffer':
            $page = RestaurantController::handleDeleteOffer();
            break;
        case 'requestPasswordReset':
            ['result' => $result, 'page' => $page] = AuthController::handleRequestPasswordReset();
            $alertMessage = $result['message'];
            $alertType = $result['success'] ? 'success' : 'error';
            break;
        case 'resetPassword':
            ['result' => $result, 'page' => $page] = AuthController::handleResetPassword();
            $alertMessage = $result['message'];
            $alertType = $result['success'] ? 'success' : 'error';
            break;
    }
}

// --- STEP 2: Handle URL Actions (GET Requests) ---
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'search':
            $searchResults = DatabaseFunctions::searchDishes($_GET['query'] ?? '');
            $page = 'search';
            break;
        case 'logout':
            AuthController::handleLogout(); // This function exits after redirect
            break;
    }
}

// --- STEP 3: Load the View (Presentation) ---
require 'views/partials/header.php';

// Determine which content to load
if ($page === 'home' || $page === 'search') {
    $data = ($page === 'search') ? $searchResults : DatabaseFunctions::getFeaturedRestaurants();
   
    require 'views/home.php';

} elseif ($page === 'register') {
    require 'views/auth/register.php';
} elseif ($page === 'login') {
    require 'views/auth/login.php';
} elseif ($page === 'forgot') {
    require 'views/auth/forgot.php';
} elseif ($page === 'reset') {
    require 'views/auth/reset.php';
} elseif ($page === 'dashboard' && isset($_SESSION['user']) && $_SESSION['user']['role'] === 'owner') {
    $ownerRestaurant = DatabaseFunctions::getRestaurantByOwnerId($_SESSION['user']['user_id']);
    require 'views/restaurant/dashboard.php';
} elseif ($page === 'restaurant' && (isset($_GET['restaurant_id']) || isset($_GET['id']))) {
    $restaurantId = (int)($_GET['restaurant_id'] ?? $_GET['id']);
    $restaurant = DatabaseFunctions::getRestaurantDetails($restaurantId);
    $menuItems = DatabaseFunctions::getMenuItems($restaurantId);
    require  'views/restaurant/restaurant_detail.php';
} elseif ($page === 'rate' && isset($_GET['itemId'])) {
    $currentDish = DatabaseFunctions::getMenuItemById((int)$_GET['itemId']);
    require 'views/restaurant/rate_dish.php';
} elseif ($page === 'landing') {
    require 'views/landing.php';
} elseif ($page === 'offers') {
    $offers = DatabaseFunctions::getActiveOffers();
    require 'views/offers.php';
}

 else {
    // Default fallback
   
     $data = DatabaseFunctions::getFeaturedRestaurants();
    require 'views/home.php';
}

echo '</main>';
?>
<script>
    // JavaScript for dynamic client-side interactions

    // This function sets up the event listeners for the rating page
    function initRatePage() {
        const starsContainer = document.getElementById('ratingStars');
        const ratingNumberInput = document.getElementById('ratingNumberInput');

        if (starsContainer && ratingNumberInput) {
            // Initial display update based on the input value
            updateStarDisplay(ratingNumberInput.value);

            starsContainer.addEventListener('click', (event) => {
                const star = event.target.closest('.star');
                if (star) {
                    const rating = parseInt(star.dataset.rating);
                    ratingNumberInput.value = rating;
                    updateStarDisplay(rating);
                }
            });
            
            ratingNumberInput.addEventListener('input', (event) => {
                const rating = parseInt(event.target.value);
                if (rating >= 1 && rating <= 5) {
                    updateStarDisplay(rating);
                }
            });

            function updateStarDisplay(rating) {
                const stars = starsContainer.querySelectorAll('.star');
                stars.forEach((star, index) => {
                    if (index < rating) {
                        star.classList.add('active');
                    } else {
                        star.classList.remove('active');
                    }
                });
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Event listener for the role select on the registration page
        const regRoleSelect = document.getElementById('regRole');
        const restaurantFields = document.getElementById('restaurantFields');
        if (regRoleSelect && restaurantFields) {
            // The PHP has set the initial display style, but we retain the JS for interactivity
            regRoleSelect.addEventListener('change', () => {
                if (regRoleSelect.value === 'owner') {
                    restaurantFields.style.display = 'block';
                } else {
                    restaurantFields.style.display = 'none';
                }
            });
        }

        // Call the page-specific initialization function when the page loads
        const urlParams = new URLSearchParams(window.location.search);
        const page = urlParams.get('page');
        if (page === 'rate') {
            initRatePage();
        }
        
        // NEW: Password reset form validation
        const resetForm = document.querySelector('#resetPage form');
        if (resetForm) {
            resetForm.addEventListener('submit', function(event) {
                const newPass = document.getElementById('newPassword').value;
                const confPass = document.getElementById('confirmPassword').value;

                if (newPass !== confPass) {
                    event.preventDefault();
                    alert('Error: New password and confirmation password do not match.');
                }
            });
        }
    });

</script>
</body>
</html>
?>