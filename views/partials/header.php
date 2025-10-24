<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiteRate - Find the Best Dishes</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
</head>
<body>
    <?php 
    // Check for alerts stored in session (e.g., after a redirect from RatingController)
    if (isset($_SESSION['alert_message'])) {
        $alertMessage = $_SESSION['alert_message'];
        $alertType = $_SESSION['alert_type'];
        unset($_SESSION['alert_message'], $_SESSION['alert_type']);
    }
    require 'nav.php'; 
    ?>
    <script src="assets/js/landing.js"></script>
    <script>
      (function(){
        const btn = document.getElementById('themeToggle');
        const key = 'theme-invert-enabled';
        function applyState(on){
          document.body.classList.toggle('theme-invert', !!on);
          if (btn) btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        }
        // init from storage
        try { applyState(localStorage.getItem(key) === '1'); } catch(e) {}
        if (btn){
          btn.addEventListener('click', function(){
            const on = !document.body.classList.contains('theme-invert');
            applyState(on);
            try { localStorage.setItem(key, on ? '1' : '0'); } catch(e) {}
          });
        }
      })();
    </script>
    <main>
        <?php if ($alertMessage): // Display alert if set ?>
            <div class="container">
                <div class="alert <?php echo $alertType; ?> show"><?php echo htmlspecialchars($alertMessage); ?></div>
            </div>
        <?php endif; ?>