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
      $sql="DELETE FROM contact_messages WHERE message_id='$did'";
      if($connect->query($sql)==TRUE)
        header("location:manageUser.php");
    }
    $sql="SELECT * FROM contact_messages";
    $result=$connect->query($sql);
  ?>
  <body>
<?php include("headeradmin.php"); ?>
    <main>
  <?php
  if ($result->num_rows > 0) {
  ?>
  <section class="recent-activity">
  <h2 class="table-title">Contact List</h2>
  <table class="recipe-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>subject</th>
        <th>Message</th>
        <th>CreatedAt</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $row['message_id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['subject']; ?></td>
          <td><?php echo $row['message']; ?></td>
          <td><?php echo $row['created_at']; ?></td>
          <td>
            <a class="btn delete-btn" href="manageContact.php?deleteid=<?php echo $row['message_id']; ?>">Delete</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
<?php
} else {
  echo "<p class='no-data'>There is no data in the contat message table.</p>";
}
?>
</section>
</main>
<?php include("footer.php"); ?>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const currentPage = window.location.pathname;
        co
        nst navLinks = document.querySelectorAll("nav a");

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
