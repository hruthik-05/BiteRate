<div id="forgotPage" class="page active">
    <div class="container">
        <div class="form-container">
            <h2 class="form-title error-title">Reset Password Request</h2>
            <p class="form-description">Enter your email and full name to confirm your identity and proceed with the password reset.</p>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="requestPasswordReset">
                <div class="form-group">
                    <label for="resetEmail">Email</label>
                    <input type="email" id="resetEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="resetName">Full Name</label>
                    <input type="text" id="resetName" name="name" required>
                </div>
                <button type="submit" class="btn btn-primary full-width action-btn-danger">Confirm Details</button>
            </form>
            <p class="form-footer-text">
                <a href="index.php?page=login" class="form-link">Back to Login</a>
            </p>
        </div>
    </div>
</div>