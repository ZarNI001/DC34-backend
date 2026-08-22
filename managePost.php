<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Community Cookbook - FoodFusion</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<?php
include('dbconnect.php');

$sql = "SELECT * FROM community_cookbook";
$result = $connect->query($sql);
?>
<body>
<?php include("headeradmin.php"); ?>

<main>
    <?php if ($result->num_rows > 0) { ?>
      <section class="recent-activity">
        <h2 class="table-title">Community Cookbook - Post List</h2>
        <table class="recipe-table">
            <thead>
                <tr>
                    <th>CookBook ID</th>
                    <th>Recipe Title</th>
                    <th>Instructions</th>
                    <th>Ingredients</th>
                    <th>Post By</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['cookbook_id']; ?></td>
                        <td><?php echo $row['recipe_title']; ?></td>
                        <td><?php echo $row['instructions']; ?></td>
                        <td><?php echo $row['ingredients']; ?></td>
                        <td><?php echo $row['submitted_by']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>

                            <a class="btn delete-btn" href="managePost.php?deleteid=<?php echo $row['cookbook_id']; ?>">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p class="no-data">There are no posts in the community cookbook.</p>
    <?php } ?>
    </section>
</main>

<?php include("footer.php"); ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const currentPage = window.location.pathname;
    const navLinks = document.querySelectorAll("nav a");

    // Remove active class from all links
    navLinks.forEach((link) => link.classList.remove("active"));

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
