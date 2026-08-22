<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Culinary Resources</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
<?php
session_start();
if(!isset($_SESSION['email'])){
    header("location:login.php");
    exit();
}

include("dbconnect.php");

$email = $_SESSION['email'];
$name  = $_SESSION['name'];

// Fetch Culinary Resources only
$sql = "SELECT * FROM resources WHERE category='culinary-resources'";
$result = $connect->query($sql);
?>
  <body>
    <?php include("headeruser.php"); ?>

    <main>
      <h2>Culinary Resources</h2>
       <div class="resources-grid">
       <?php
        while($row=$result->fetch_assoc())
        {
      ?>
      <div class="resource-card">
        <h3><b><i><?php echo $row['title']; ?></i></b></h3>
        <?php if(!empty($row['file_url'])) { ?>
        <img src="<?php echo "image/".$row['file_url']; ?>" alt="<?php echo $row['title']; ?>">
        <?php } ?>
        <p><?php echo $row['description']; ?></p>
        <a href="<?php echo "image//".$row['file_url']; ?>" download> <?php echo $row['file_url']; ?></a>
      </div>
      <?php
        }
      ?>
    </div>
    </main>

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
