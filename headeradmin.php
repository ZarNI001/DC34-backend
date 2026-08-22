<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: check if admin is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Current page for active link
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
            <nav class="nav">
                <a href="admin.php" <?php if($currentPage == 'admin.php') echo 'class="active"'; ?>>
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="receipeSetup.php" <?php if($currentPage == 'receipeSetup.php') echo 'class="active"'; ?>>
                    <i class="fas fa-utensils"></i> Recipe Setup
                </a>
                <a href="educationSetup.php" <?php if($currentPage == 'educationSetup.php') echo 'class="active"'; ?>>
                    <i class="fas fa-book"></i> Education Resources
                </a>
                <a href="manageContact.php" <?php if($currentPage == 'manageContact.php') echo 'class="active"'; ?>>
                    <i class="fas fa-envelope"></i> Manage Contact
                </a>
                <a href="managePost.php" <?php if($currentPage == 'managePost.php') echo 'class="active"'; ?>>
                    <i class="fas fa-users"></i> Manage Community Post
                </a>
                <a href="manageCom.php" <?php if($currentPage == 'manageCom.php') echo 'class="active"'; ?>>
                    <i class="fas fa-comments"></i> Manage Comment
                </a>
                <a href="manageUser.php" <?php if($currentPage == 'manageUser.php') echo 'class="active"'; ?>>
                    <i class="fas fa-user"></i> Manage User
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>
    </header>
</body>
</html>
