<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Recipes - FoodFusion</title>
    <link rel="stylesheet" href="style.css" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
  <?php

include("dbconnect.php");
session_start();
if(!isset($_SESSION['email']))
{
  header("location:login.php");
}
$email=$_SESSION['email'];
$name=$_SESSION['name'];
$sql="SELECT * FROM recipes";
$result=$connect->query($sql);

?>
  <body>
    <?php include("headeruser.php"); ?>

    <div class="container">
  <h1 class="section-title">Recipe Collection</h1>
  <p style="text-align:center; color:#555; margin-bottom:30px;">
    Explore recipes from around the world.
  </p>

  <div class="re-container">
    <?php while($row=$result->fetch_assoc()) { ?>
      <div class="item1 recipe-card">
        <img src="<?php echo "image/".$row['image_url']; ?>" alt="<?php echo $row['title']; ?>" class="recipe-img">
        
        <h3 class="item-title"><i><?php echo $row['title']; ?></i></h3>
        <p class="item-text"><?php echo $row['description']; ?></p>
        
        <p class="item-info">
          <b>Dietary Preference:</b> <?php echo $row['dietary_preference']; ?><br>
          <b>Category:</b> <?php echo $row['cuisine_type']; ?> | 
          <b>Difficulty:</b> <?php echo $row['difficulty_level']; ?>
        </p>

        <a href="recipes.php" class="item-link">View Recipe →</a>
      </div>
    <?php } ?>
  </div>
</div>

<?php include("footer.php"); ?>


    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const currentPage = window.location.pathname;
        const navLinks = document.querySelectorAll("nav a");

        // Remove active class from all links
        navLinks.forEach((link) => {
          link.classList.remove("active");
        });

        // Add active class to current page link
        navLinks.forEach((link) => {
          const linkHref = link.getAttribute("href");
          if (currentPage.endsWith(linkHref)) {
            link.classList.add("active");
          }
        });
      });
    </script>
  </body>
</html>
