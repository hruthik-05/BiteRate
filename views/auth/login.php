<div id="loginPage" class="page active">
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">Login</h2>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label for="loginEmail">Email</label>
                    <input type="email" id="loginEmail" name="loginEmail" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="loginPassword" required>
                </div>
                <button type="submit" class="btn btn-primary full-width">Login</button>
            </form>
            <p class="form-footer-text">
                <a href="index.php?page=forgot" class="error-link">Forgot Password?</a>
            </p>
            <p class="form-footer-text secondary-footer">
                Don't have an account? <a href="index.php?page=register" class="form-link">Sign up here</a>
            </p>
        </div>
    </div>
</div>