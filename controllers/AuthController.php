<?php
// Handles registration, login, logout, and password reset logic.

class AuthController {
    
    public static function handleRegistration() {
        $result = DatabaseFunctions::registerUser($_POST['regName'], $_POST['regEmail'], $_POST['regPassword'], $_POST['regRole'], $_POST['restaurantName'] ?? null, $_POST['restaurantAddress'] ?? null);
        $page = $result['success'] ? 'login' : 'register';
        return ['result' => $result, 'page' => $page];
    }

    public static function handleLogin() {
        $result = DatabaseFunctions::loginUser($_POST['loginEmail'], $_POST['loginPassword']);
        if ($result['success']) {
            $_SESSION['user'] = $result['user'];
            $page = ($result['user']['role'] === 'owner') ? 'dashboard' : 'home';
            $result['message'] = 'Login successful!';
        } else {
            $page = 'login';
        }
        return ['result' => $result, 'page' => $page];
    }
    
    public static function handleRequestPasswordReset() {
        $result = DatabaseFunctions::requestPasswordReset($_POST['email'], $_POST['name']);
        $page = $result['success'] ? 'reset' : 'forgot';
        
        if ($result['success']) {
            $_SESSION['reset_user_id'] = $result['user_id']; // Store user ID in session
        }
        return ['result' => $result, 'page' => $page];
    }

    public static function handleResetPassword() {
        $page = 'reset';
        if (isset($_SESSION['reset_user_id']) && !empty($_POST['newPassword'])) {
            $result = DatabaseFunctions::resetUserPassword($_SESSION['reset_user_id'], $_POST['newPassword']);
            if ($result['success']) {
                unset($_SESSION['reset_user_id']);
                $page = 'login';
            }
        } else {
            $result = ['success' => false, 'message' => 'Invalid request or empty password.'];
        }
        return ['result' => $result, 'page' => $page];
    }

    public static function handleLogout() {
        session_destroy();
        header("Location: index.php");
        exit();
    }
}
?>