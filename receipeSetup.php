<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>ReceipeSetup - FoodFusion</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
<body>
<?php
  include('dbconnect.php');
  $message = "";

  if (isset($_POST['btnSave'])) {
    $title = $_POST['title'];
    $description = $_POST['des'];
    $ctype = $_POST['ctype'];
    $diet = $_POST['dpre'];
    $cook = $_POST['cookd'];

    if (isset($_FILES['img']) && $_FILES['img']['error'] == 0) {
      $filename = $_FILES['img']['name'];
      $filepath = $_FILES['img']['tmp_name'];
      $uploadDir = "image/" . basename($filename);

      $sql = "INSERT INTO recipes (recipe_id, title, description, cuisine_type, dietary_preference, difficulty_level, image_url, created_by, created_at)
              VALUES (NULL, '$title', '$description', '$ctype', '$diet', '$cook', '$filename', 'admin@gmail.com', current_timestamp())";

      if ($connect->query($sql) === TRUE) {
        move_uploaded_file($filepath, $uploadDir);
        $message = "✅ Recipe added successfully!";
      } else {
        $message = "❌ Error adding recipe: " . $connect->error;
      }
    }
  }
  if(isset($_GET['deleteid']))
    {
      $did=$_GET['deleteid'];
      $sql="DELETE FROM recipes WHERE recipe_id='$did'";
      if($connect->query($sql)==TRUE)
        header("location:receipeSetup.php");
    }
      $sql="SELECT * FROM recipes";
    $result=$connect->query($sql);
?>

<?php include("headeradmin.php"); ?>

<main>
  <h2>Recipe Setup</h2>

  <?php if (isset($message) && $message != ""): ?>
    <div class="success-message"><?php echo $message; ?></div>
  <?php endif; ?>

  <form action="#" method="POST" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="form-group full-width">
        <label>Recipe Title</label>
        <input type="text" name="title" placeholder="Enter Recipe Title" required />
      </div>

      <div class="form-group full-width">
        <label>Description</label>
        <textarea name="des" placeholder="Write a short description..." rows="5"></textarea>
      </div>

      <div class="form-group">
        <label>Cuisine Type</label>
        <select name="ctype" required>
          <option value="">Select One</option>
          <option value="Burmese Cuisine">Burmese</option>
          <option value="Chinese Cuisine">Chinese</option>
          <option value="Thai Cuisine">Thai</option>
          <option value="Korean Cuisine">Korean</option>
          <option value="Japan Cuisine">Japan</option>
        </select>
      </div>

      <div class="form-group">
        <label>Dietary Preference</label>
        <select name="dpre" required>
          <option value="">Select One</option>
          <option value="Normal">Normal</option>
          <option value="Vegan">Vegan</option>
          <option value="Low-fat">Low-fat</option>
          <option value="Halal">Halal</option>
          <option value="Dairy-Free">Dairy-Free</option>
        </select>
      </div>

      <div class="form-group">
        <label>Cooking Difficulty</label>
        <select name="cookd" required>
          <option value="">Select One</option>
          <option value="Very Easy">Very Easy</option>
          <option value="Easy">Easy</option>
          <option value="Medium">Medium</option>
          <option value="Hard">Hard</option>
        </select>
      </div>

      <div class="form-group">
        <label>Cuisine Image</label>
        <input type="file" name="img" required />
      </div>

      <div class="form-group center full-width">
        <button type="submit" name="btnSave">Save Recipe</button>
      </div>
    </div>
  </form>
<?php
if ($result->num_rows > 0) {
?>
<section class="recent-activity">
  <h2 class="recipe-heading">Recipe List</h2>
  <table class="recipe-list-table">
    <thead>
      <tr>
        <th>Recipe ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Cuisine Type</th>
        <th>Dietary Preference</th>
        <th>Difficulty Level</th>
        <th>Image</th>
        <th>Created By</th>
        <th>Created At</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $row['recipe_id']; ?></td>
          <td><?php echo $row['title']; ?></td>
          <td><?php echo $row['description']; ?></td>
          <td><?php echo $row['cuisine_type']; ?></td>
          <td><?php echo $row['dietary_preference']; ?></td>
          <td><?php echo $row['difficulty_level']; ?></td>
          <td>
            <img class="recipe-thumbnail" src="<?php echo "image/" . $row['image_url']; ?>" alt="Recipe Image">
          </td>
          <td><?php echo $row['created_by']; ?></td>
          <td><?php echo $row['created_at']; ?></td>
          <td>
            <a class="action-btn btn-edit" href="receipeSetup.php?editid=<?php echo $row['recipe_id']; ?>">Edit</a>
            <a class="action-btn btn-delete" href="receipeSetup.php?deleteid=<?php echo $row['recipe_id']; ?>">Delete</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
<?php
} else {
  echo "<p class='no-records'>There is no data in the recipe table.</p>";
}
?>
</section>
</main>


<?php include("footer.php"); ?>

  <script>
    // Highlight current nav link
    document.addEventListener("DOMContentLoaded", function () {
      const currentPage = window.location.pathname;
      document.querySelectorAll("nav a").forEach(link => {
        if (currentPage.endsWith(link.getAttribute("href"))) {
          link.classList.add("active");
        }
      });
    });
  </script>
</body>
</html>
