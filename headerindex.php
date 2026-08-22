<?php
// Determine current page for active class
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
            <a href="index.php" <?php if($currentPage == 'index.php') echo 'class="active"'; ?>>
                <i class="fas fa-home"></i> Home
            </a>
            <a href="about_1.php" <?php if($currentPage == 'about_1.php') echo 'class="active"'; ?>>
                <i class="fas fa-info-circle"></i> About Us
            </a>
            <a href="recipes_1.php" <?php if($currentPage == 'recipes_1.php') echo 'class="active"'; ?>>
                <i class="fas fa-book-open"></i> Recipe Collection
            </a>
            <a href="contact_1.php" <?php if($currentPage == 'contact_1.php') echo 'class="active"'; ?>>
                <i class="fas fa-envelope"></i> Contact Us
            </a>
            <a href="login.php" <?php if($currentPage == 'login.php') echo 'class="active"'; ?>>
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        </nav>
    </div>
</header>
</body>
</html>

