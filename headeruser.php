<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
include("dbconnect.php");

// Check if user is logged in
$isLoggedIn = isset($_SESSION['email']);
$name = $isLoggedIn ? $_SESSION['name'] : '';

// Get current page for active navigation
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
</head>
<body>
    <header>
    <div class="header-container">
        <div class="logo">
            <h1>FoodFusion</h1>
        </div>
        <nav>
            <a href="home.php" <?php if($currentPage == 'home.php') echo 'class="active"'; ?>>
                <i class="fas fa-home"></i> Home
            </a>
            <a href="about.php" <?php if($currentPage == 'about.php') echo 'class="active"'; ?>>
                <i class="fas fa-info-circle"></i> About Us
            </a>
            <a href="recipes.php" <?php if($currentPage == 'recipes.php') echo 'class="active"'; ?>>
                <i class="fas fa-book-open"></i> Recipe Collection
            </a>
            <a href="community.php" <?php if($currentPage == 'community.php') echo 'class="active"'; ?>>
                <i class="fas fa-users"></i> Community Cookbook
            </a>
            <a href="contact.php" <?php if($currentPage == 'contact.php') echo 'class="active"'; ?>>
                <i class="fas fa-envelope"></i> Contact Us
            </a>
            <a href="culinary-resources.php" <?php if($currentPage == 'culinary-resources.php') echo 'class="active"'; ?>>
                <i class="fas fa-utensils"></i> Culinary Resources
            </a>
            <a href="educational-resources.php" <?php if($currentPage == 'educational-resources.php') echo 'class="active"'; ?>>
                <i class="fas fa-book"></i> Educational Resources
            </a>

            <?php if($isLoggedIn): ?>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
</body>
</html>

