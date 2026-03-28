<?php
/**
 * Moving Quotes Landing Page
 * Custom-coded, no plugins
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iHateMoving - Get Discounted Quotes</title>

    <!-- Styles -->
    <link rel="stylesheet" href="assets/css/styles.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Scripts -->
    <script src="assets/js/ui-controls.js" defer></script>
    <script src="assets/js/form-handler.js" defer></script>
    <script src="assets/js/recorder.js" defer></script>
</head>

<body>

    <header class="site-header">
        <img src="assets/images/logo.png" alt="iHateMoving Logo" class="logo">
    </header>

    <div class="container">

        <section class="hero">
            <h1>Get Your Discounted Moving Quotes</h1>
            <p>Choose how you want to tell us about your move.</p>
        </section>

        <!-- Toggle Buttons -->
        <div class="toggle-wrapper">
            <button id="manualToggle" class="toggle-btn active">Fill in Form</button>
            <button id="audioToggle" class="toggle-btn">Record Your Move 🎤</button>
        </div>

        <!-- Manual Form -->
        <div id="manualFormWrapper">
            <?php include 'templates/manual-form.php'; ?>
        </div>

        <!-- Audio Form -->
        <div id="audioFormWrapper" style="display:none;">
            <?php include 'templates/audio-form.php'; ?>
        </div>

    </div>

    <footer class="site-footer">
        <p>&copy; 2026 iHateMoving | Making moving less stressful.</p>
    </footer>

</body>
</html>
