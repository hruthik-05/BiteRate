<div id="resetPage" class="page active">
    <div class="container">
        <div class="form-container">
            <h2 class="form-title error-title">Set New Password</h2>
            
            <?php if (isset($_SESSION['reset_user_id'])): ?>
                <p class="form-description">Please enter and confirm your new password.</p>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="resetPassword">
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="newPassword" required>
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" required>
                    </div>
                    <button type="submit" class="btn btn-primary full-width">Set New Password</button>
                </form>
            <?php else: ?>
                <p class="form-description expired-session">Password reset session expired or invalid. Please request a new reset link from the <a href="index.php?page=forgot">Forgot Password</a> page.</p>
            <?php endif; ?>
        </div>
    </div>
</div>