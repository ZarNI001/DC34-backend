<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>EducationalSetup - FoodFusion</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
 <body>

<?php
include 'dbconnect.php';
$message = "";
    session_start();
    if(!isset($_SESSION['email']))
    {
      header("location:login.php");
    }
    $email=$_SESSION['email'];
if (isset($_POST['btnSave'])) {
    $title = $_POST['title'];
    $description = $_POST['des'];
    $category = $_POST['CT'];

    if (isset($_FILES['img']) && $_FILES['img']['error'] == 0) {
        $filename = $_FILES['img']['name'];
        $filepath = $_FILES['img']['tmp_name'];
    } else {
        $filename = "";
    }

    $sql = "INSERT INTO resources (resource_id, title, description, category, file_url, created_at) 
            VALUES (NULL, '$title', '$description', '$category', '$filename', current_timestamp())";

    if ($connect->query($sql) === TRUE) {
        if (!empty($filename)) {
            move_uploaded_file($filepath, "image/" . $filename);
        }
        $message = "Education resource added successfully!";
    } else {
        $message = "Error: " . $connect->error;
    }
}
     if(isset($_GET['deleteid']))
    {
      $did=$_GET['deleteid'];
      $sql="DELETE FROM resources WHERE resource_id='$did'";
      if($connect->query($sql)==TRUE)
        header("location:educationSetup.php");
    }
    $sql="SELECT * FROM resources";
    $result=$connect->query($sql);
?>

<?php include("headeradmin.php"); ?>

<main>
  <h2>Education Set Up</h2>

  <?php if ($message != ""): ?>
    <div class="success-message"><?php echo $message; ?></div>
  <?php endif; ?>

  <form action="#" method="POST" enctype="multipart/form-data">
    <div class="form-grid">

      <div class="form-group full-width">
        <label>Education Title</label>
        <input type="text" name="title" placeholder="Enter Education Title" required />
      </div>

      <div class="form-group full-width">
        <label>Description</label>
        <textarea name="des" placeholder="Write a short description..." rows="5"></textarea>
      </div>

      <div class="form-group">
        <label>Category</label>
        <select name="CT" required>
          <option value="">Select One</option>
          <option value="educational-resources">Educational Resources</option>
          <option value="culinary-resources">Culinary Resources</option>
        </select>
      </div>

      <div class="form-group">
        <label>Educational Image</label>
        <input type="file" name="img" required />
      </div>

      <div class="form-group center full-width">
        <button type="submit" name="btnSave">Save Education</button>
      </div>

    </div>
  </form>
  <?php
if ($result->num_rows > 0) {
?>
<section class="recent-activity">
  <h2 class="table-title">Educational List</h2>
  <table class="recipe-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Category</th>
        <th>Image / File</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $row['resource_id']; ?></td>
          <td><?php echo $row['title']; ?></td>
          <td><?php echo $row['description']; ?></td>
          <td><?php echo $row['category']; ?></td>
          <td>
            <img class="recipe-img" src="<?php echo "image/" . $row['file_url']; ?>" alt="Recipe Image">
          </td>
          <td><?php echo $row['created_at']; ?></td>
          <td>
            <a class="btn edit-btn" href="educationSetup.php?editid=<?php echo $row['resource_id']; ?>">Edit</a>
            <a class="btn delete-btn" href="educationSetup.php?deleteid=<?php echo $row['resource_id']; ?>">Delete</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
<?php
} else {
  echo "<p class='no-data'>There is no data in the education resources table.</p>";
}
?>
</section>
</main>

<?php include("footer.php"); ?>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const currentPage = window.location.pathname;
    const navLinks = document.querySelectorAll("nav a");

    navLinks.forEach((link) => link.classList.remove("active"));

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