<header>
    <nav class="container">
        <a href="index.php?page=landing" class="logo">🍽️ BiteRate</a>
        <div class="nav-links">
            <a href="index.php?page=landing">Home</a>
            <a href="index.php?page=home">Foodie</a>
            <a href="index.php?page=offers">Offers</a>
            <?php if (!isset($_SESSION['user'])): ?>
                <div id="guestNav">
                    <a href="index.php?page=login">Login</a>
                    <a href="index.php?page=register" class="btn btn-primary">Sign Up</a>
                </div>
            <?php else: ?>
                <div id="userNav">
                    <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
                    <?php if ($_SESSION['user']['role'] === 'owner'): ?>
                        <a href="index.php?page=dashboard">Dashboard</a>
                    <?php endif; ?>
                    <a href="index.php?action=logout" class="btn btn-secondary">Logout</a>
                </div>
            <?php endif; ?>
            <button id="themeToggle" type="button" class="btn btn-secondary" aria-pressed="false" aria-label="Toggle light theme">Theme</button>
        </div>
    </nav>
</header>