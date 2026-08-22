<?php
session_start();
include("dbconnect.php");
if(!isset($_SESSION['email'])) {
    header("location:login.php");
    exit();
}

$email = $_SESSION['email'];

/* ================= DASHBOARD COUNTS ================= */
$recipeCount   = $connect->query("SELECT COUNT(*) AS total FROM recipes")->fetch_assoc()['total'];
$userCount     = $connect->query("SELECT COUNT(*) AS total FROM users WHERE usertype=0")->fetch_assoc()['total'];
$adminCount    = $connect->query("SELECT COUNT(*) AS total FROM users WHERE usertype=1")->fetch_assoc()['total'];
$commentCount  = $connect->query("SELECT COUNT(*) AS total FROM comments")->fetch_assoc()['total'];
$postCount     = $connect->query("SELECT COUNT(*) AS total FROM community_cookbook")->fetch_assoc()['total'];
$messageCount  = $connect->query("SELECT COUNT(*) AS total FROM contact_messages")->fetch_assoc()['total'];
$resourceCount = $connect->query("SELECT COUNT(*) AS total FROM resources")->fetch_assoc()['total'];

/* ================= RECENT POSTS ================= */
$recentPosts = $connect->query("SELECT * FROM community_cookbook ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FoodFusion - Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include("headeradmin.php"); ?>
<div class="container">
  <h2>Welcome Admin</h2>
  <p>Overview of FoodFusion system activities</p>

  <!-- DASHBOARD CARDS -->
  <section class="admin-dashboard">
    <div class="admin-card card-recipes">
      <h3><i class="fas fa-utensils"></i> Total Recipes</h3>
      <p><?php echo $recipeCount; ?></p>
      <a href="receipeSetup.php">Manage Recipes</a>
    </div>
    <div class="admin-card card-posts">
      <h3><i class="fas fa-book-open"></i> Community Posts</h3>
      <p><?php echo $postCount; ?></p>
      <a href="managePost.php">View Posts</a>
    </div>
    <div class="admin-card card-comments">
      <h3><i class="fas fa-comments"></i> Total Comments</h3>
      <p><?php echo $commentCount; ?></p>
      <a href="manageCom.php">View Comments</a>
    </div>
    <div class="admin-card card-resources">
      <h3><i class="fas fa-graduation-cap"></i> Resources</h3>
      <p><?php echo $resourceCount; ?></p>
      <a href="educationSetup.php">Manage Resources</a>
    </div>
    <div class="admin-card card-users">
      <h3><i class="fas fa-user"></i> Registered Users</h3>
      <p><?php echo $userCount; ?></p>
      <a href="manageUser.php">Manage Users</a>
    </div>
    <div class="admin-card card-admins">
      <h3><i class="fas fa-user-shield"></i> Admins</h3>
      <p><?php echo $adminCount; ?></p>
      <a href="manageUser.php">Admin Accounts</a>
    </div>
    <div class="admin-card card-messages">
      <h3><i class="fas fa-envelope"></i> Contact Messages</h3>
      <p><?php echo $messageCount; ?></p>
      <a href="manageContact.php">View Messages</a>
    </div>
  </section>

  <!-- RECENT ACTIVITY -->
  <section class="recent-activity">
  <h2>Recent Community Posts</h2>
  <?php if($recentPosts->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Submitted By</th>
          <th>Created At</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $recentPosts->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['cookbook_id']; ?></td>
          <td><?php echo $row['recipe_title']; ?></td>
          <td><?php echo $row['submitted_by']; ?></td>
          <td><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No recent posts found.</p>
  <?php endif; ?>
</section>


</div>

<?php include("footer.php"); ?>
</body>
</html>