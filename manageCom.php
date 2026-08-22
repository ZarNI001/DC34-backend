<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Comments - FoodFusion</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<?php
include('dbconnect.php');

$sql = "SELECT * FROM comments";
$result = $connect->query($sql);
?>
<body>
<?php include("headeradmin.php"); ?>

<main>
        <section class="recent-activity">
    <?php if ($result->num_rows > 0) { ?>

        <h2 class="table-title">Comment List</h2>
        <table class="recipe-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>CookBook ID / Post ID</th>
                    <th>Comment Text</th>
                    <th>By</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['comment_id']; ?></td>
                        <td><?php echo $row['cookbook_id']; ?></td>
                        <td><?php echo $row['comment_text']; ?></td>
                        <td><?php echo $row['commented_by']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p class="no-data">There are no comments in the table.</p>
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
