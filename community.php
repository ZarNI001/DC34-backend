<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Community Cookbook</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body class="community-body">

<?php
include("dbconnect.php");
session_start();
if(!isset($_SESSION['email'])) header("location:login.php");
$email = $_SESSION['email'];
$name  = $_SESSION['name'];

// Recipe submission
if(isset($_POST['submit_recipe'])){
    $recipe_title = $connect->real_escape_string($_POST['recipe_title']);
    $ingredients  = $connect->real_escape_string($_POST['ingredients']);
    $instructions = $connect->real_escape_string($_POST['instructions']);
    $connect->query("INSERT INTO community_cookbook (recipe_title, ingredients, instructions, submitted_by)
                    VALUES ('$recipe_title', '$ingredients', '$instructions', '$name')");
    header("location:community.php");
}

// Comment submission
if(isset($_POST['submit_comment'])){
    $cookbook_id  = intval($_POST['cookbook_id']);
    $comment_text = $connect->real_escape_string($_POST['comment_text']);
    $connect->query("INSERT INTO comments (cookbook_id, comment_text, commented_by)
                    VALUES ('$cookbook_id','$comment_text','$name')");
    header("location:community.php");
}
?>


<?php include("headeruser.php"); ?>

<main class="community-main">
    <div class="community-intro">
        <h2>Community Cookbook</h2>
        <p>Discover, share, and comment on secret recipes from chefs around the world.</p>
        <button class="btn-primary" onclick="openRecipePopup()">
            <i class="fas fa-plus"></i> Share Your Recipe
        </button>
    </div>

    <div id="recipePopup" class="popup-overlay">
        <div class="popup-box">
            <span class="close-btn" onclick="closeRecipePopup()">&times;</span>
            <h3><i class="fas fa-utensils"></i> Share Your Recipe</h3>
            <form method="POST">
                <input type="text" name="recipe_title" placeholder="What's the dish name?" required>
                <textarea name="ingredients" placeholder="List your ingredients here..." required></textarea>
                <textarea name="instructions" placeholder="Step-by-step instructions..." required></textarea>
                <button type="submit" name="submit_recipe" class="btn-primary">Post to Cookbook</button>
            </form>
        </div>
    </div>

    <section class="recipes-list">
    <?php
        $recipes = $connect->query("SELECT * FROM community_cookbook ORDER BY created_at DESC");
        while($row = $recipes->fetch_assoc()):
            $id = $row['cookbook_id'];
    ?>
        <article class="recipe-card">
            <div class="card-header">
                <h4><?php echo htmlspecialchars($row['recipe_title']); ?></h4>
                <p class="author">
                    <i class="fas fa-user-circle"></i> Shared by <?php echo htmlspecialchars($row['submitted_by']); ?>
                </p>
            </div>
            
            <div class="card-content">
                <div class="info-group">
                    <strong><i class="fas fa-list-ul"></i> Ingredients:</strong>
                    <p><?php echo nl2br(htmlspecialchars($row['ingredients'])); ?></p>
                </div>
                <div class="info-group">
                    <strong><i class="fas fa-mortar-pestle"></i> Instructions:</strong>
                    <p><?php echo nl2br(htmlspecialchars($row['instructions'])); ?></p>
                </div>
            </div>

            <div class="comments-section">
                <h5><i class="far fa-comments"></i> Community Feedback</h5>
                
                <div class="comment-container">
                <?php
                    $comments = $connect->query("SELECT * FROM comments WHERE cookbook_id=$id ORDER BY created_at DESC");
                    if($comments->num_rows > 0):
                        while($c = $comments->fetch_assoc()):
                ?>
                    <div class="comment">
                        <p>
                            <strong>@<?php echo htmlspecialchars($c['commented_by']); ?>:</strong> 
                            <?php echo nl2br(htmlspecialchars($c['comment_text'])); ?>
                        </p>
                        <small><i class="far fa-clock"></i> <?php echo date('M d, Y', strtotime($c['created_at'])); ?></small>
                    </div>
                <?php endwhile; else: ?>
                    <p class="no-comments">No comments yet. Be the first to try this!</p>
                <?php endif; ?>
                </div>
                
                <button class="btn-secondary" onclick="openCommentPopup(<?php echo $id; ?>)">
                    <i class="fas fa-comment-alt"></i> Add Comment
                </button>
            </div>
        </article>

        <div id="commentPopup<?php echo $id; ?>" class="popup-overlay">
            <div class="popup-box">
                <span class="close-btn" onclick="closeCommentPopup(<?php echo $id; ?>)">&times;</span>
                <h3>Add a Comment</h3>
                <p class="popup-subtitle">Sharing your thoughts on <strong><?php echo htmlspecialchars($row['recipe_title']); ?></strong></p>
                <form method="POST">
                    <input type="hidden" name="cookbook_id" value="<?php echo $id; ?>">
                    <textarea name="comment_text" placeholder="Tell the chef what you think..." required></textarea>
                    <button type="submit" name="submit_comment" class="btn-primary">Post Comment</button>
                </form>
            </div>
        </div>

    <?php endwhile; ?>
    </section>
</main>
<?php include("footer.php"); ?>

<script>
function openRecipePopup() { document.getElementById("recipePopup").style.display = "flex"; }
function closeRecipePopup() { document.getElementById("recipePopup").style.display = "none"; }
function openCommentPopup(id) { document.getElementById("commentPopup"+id).style.display = "flex"; }
function closeCommentPopup(id) { document.getElementById("commentPopup"+id).style.display = "none"; }
</script>

</body>
</html>
