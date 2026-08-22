<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Contact Us - FoodFusion</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
    <?php
    include('dbconnect.php');
          if(isset($_GET['deleteid']))
    {
      $did=$_GET['deleteid'];
      $sql="DELETE FROM users WHERE user_id='$did'";
      if($connect->query($sql)==TRUE)
        header("location:manageUser.php");
    }
    $sql="SELECT * FROM users";
    $result=$connect->query($sql);


?>
  <body>
<?php include("headeradmin.php"); ?>

    <main>
  <?php
  if ($result->num_rows > 0) {
  ?>
  <section class="recent-activity">
  <h2 class="table-title">User List</h2>
  <table class="recipe-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>First name</th>
        <th>Last name</th>
        <th>Email</th>
        <th>Failed_attepts</th>
        <th>lockout_time</th>
        <th>CreatedAt</th>
        <th>User Type</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $row['user_id']; ?></td>
          <td><?php echo $row['first_name']; ?></td>
          <td><?php echo $row['last_name']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['failed_attempts']; ?></td>
          <td><?php echo $row['lockout_time']; ?></td>
          <td><?php echo $row['created_at']; ?></td>
          <td><?php echo ($row['usertype']==0)? "Customer":"Admin"; ?></td>
          <td>
            <a class="btn delete-btn" href="manageUser.php?deleteid=<?php echo $row['user_id']; ?>">Delete</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
<?php
}
?>
</section>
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
