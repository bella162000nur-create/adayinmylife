<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = $isLoggedIn && (($_SESSION['role'] ?? '') === 'admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>A Day in My Life</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">
    <div class="container navbar">

        <a href="index.php" class="logo">
            A Day in My Life
        </a>

        <nav class="nav-links">

            <a href="index.php"
               class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">
                Home
            </a>

            <a href="explore.php"
               class="<?= $currentPage == 'explore.php' ? 'active' : '' ?>">
                Explore
            </a>

            <a href="student_voices.php"
               class="<?= $currentPage == 'student_voices.php' ? 'active' : '' ?>">
                Student Voices (SDG 9)
            </a>

            <?php if ($isLoggedIn): ?>

                <a href="create_post.php"
                   class="<?= $currentPage == 'create_post.php' ? 'active' : '' ?>">
                    Write Story
                </a>

                <?php if ($isAdmin): ?>
                    <a href="admin_dashboard.php"
                       class="<?= $currentPage == 'admin_dashboard.php' ? 'active' : '' ?>">
                        Admin Dashboard
                    </a>
                <?php else: ?>
                    <a href="my_dashboard.php"
                       class="<?= $currentPage == 'my_dashboard.php' ? 'active' : '' ?>">
                        My Dashboard
                    </a>
                <?php endif; ?>

                <a href="login.php?action=logout">Logout</a>

            <?php else: ?>

                <a href="login.php"
                   class="<?= $currentPage == 'login.php' ? 'active' : '' ?>">
                    Login
                </a>

            <?php endif; ?>

        </nav>

        <div class="accessibility-controls">

            <button type="button" id="contrastBtn"
                    aria-pressed="false">
                High Contrast
            </button>

            <button type="button" id="increaseFont"
                    aria-label="Increase text size">
                A+
            </button>

            <button type="button" id="resetFont"
                    aria-label="Reset text size">
                A
            </button>

        </div>

    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const contrastBtn = document.getElementById("contrastBtn");
    const increaseFont = document.getElementById("increaseFont");
    const resetFont = document.getElementById("resetFont");

    let fontScale = 1;

    // Elements whose text size can be adjusted
    const textElements = document.querySelectorAll(
        "h1, h2, h3, h4, h5, h6, p, a, span, li, label, " +
        "button, input, textarea, select, small, strong, em"
    );

    // Save original font sizes
    textElements.forEach(function (element) {

        element.dataset.originalFontSize =
            window.getComputedStyle(element).fontSize;

    });

    // Apply font size
    function updateFontSize() {

        textElements.forEach(function (element) {

            const originalSize =
                parseFloat(element.dataset.originalFontSize);

            const newSize = originalSize * fontScale;

            element.style.fontSize = newSize + "px";

        });

    }

    // Increase text size
    increaseFont.addEventListener("click", function () {

        if (fontScale < 1.5) {
            fontScale = Math.min(fontScale + 0.15, 1.5);
            updateFontSize();
        }

    });

    // Reset text size
    resetFont.addEventListener("click", function () {

        fontScale = 1;

        textElements.forEach(function (element) {
            element.style.fontSize = "";
        });

    });

    // High contrast mode
    contrastBtn.addEventListener("click", function () {

        document.body.classList.toggle("high-contrast");

        const enabled =
            document.body.classList.contains("high-contrast");

        contrastBtn.setAttribute("aria-pressed", enabled);

    });

});
</script>