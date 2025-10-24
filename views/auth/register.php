<div id="registerPage" class="page active">
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">Create Account</h2>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="register">
                <div class="form-group">
                    <label for="regName">Full Name</label>
                    <input type="text" id="regName" name="regName" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" name="regEmail" required>
                </div>
                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" name="regPassword" required>
                </div>
                <div class="form-group">
                    <label for="regRole">Account Type</label>
                    <select id="regRole" name="regRole" required>
                        <option value="">Select account type</option>
                        <option value="customer" <?php echo ($_POST['regRole'] ?? '') === 'customer' ? 'selected' : ''; ?>>Customer</option>
                        <option value="owner" <?php echo ($_POST['regRole'] ?? '') === 'owner' ? 'selected' : ''; ?>>Restaurant Owner</option>
                    </select>
                </div>
                <div id="restaurantFields" class="restaurant-fields" style="display: <?php echo ($_POST['regRole'] ?? '') === 'owner' ? 'block' : 'none'; ?>">
                    <div class="form-group">
                        <label for="restaurantName">Restaurant Name</label>
                        <input type="text" id="restaurantName" name="restaurantName" >
                    </div>
                    <div class="form-group">
                        <label for="restaurantAddress">Restaurant Address</label>
                        <input type="text" id="restaurantAddress" name="restaurantAddress" >
                    </div>
                </div>
                <button type="submit" class="btn btn-primary full-width">Create Account</button>
            </form>
            <p class="form-footer-text">
                Already have an account? <a href="index.php?page=login" class="form-link">Login here</a>
            </p>
        </div>
    </div>
</div>