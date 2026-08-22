<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>FoodFusion - Home</title>
    <link rel="stylesheet" href="style.css" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
<?php
include("dbconnect.php");

// Fetch recipes and resources
$sqlRecipes = "SELECT * FROM recipes LIMIT 3";
$resultRecipes = $connect->query($sqlRecipes);

$sqlResources = "SELECT * FROM resources LIMIT 3";
$resultResources = $connect->query($sqlResources);

// Registration logic
$success_message = "";
$error_message = "";

if(isset($_POST['btnReg'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['pass'];
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $usertype = 0; // regular user

    // Check if email already exists using prepared statement
    $stmtCheck = $connect->prepare("SELECT * FROM users WHERE email=?");
    $stmtCheck->bind_param("s", $email);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if($resultCheck->num_rows > 0){
        $error_message = "Email already registered. Please use another email.";
    } else {
        // Insert new user using prepared statement
        $stmtInsert = $connect->prepare("INSERT INTO users (first_name, last_name, email, password_hash, created_at, usertype) VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP(), ?)");
        $stmtInsert->bind_param("ssssi", $fname, $lname, $email, $password_hash, $usertype);
        if($stmtInsert->execute()){
            $success_message = "Registration successful! You can now log in.";
        } else {
            $error_message = "Registration failed. Please try again.";
        }
    }
}
$events = [
    [
        'title'=>'50 Cooking Tips With Gordon Ramsay | Part One',
        'desc'=>'Here are 50 cooking tips to help you become a better chef!',
        'video'=>'https://www.youtube.com/embed/BHcyuzXRqLs'
    ],
    [
        'title'=>'Gordon Ramsay\'s Thanksgiving Recipe Guide',
        'desc'=>'As it Thanksgiving in the USA, here are some delicious recipes, including two Turkey recipes!',
        'video'=>'https://www.youtube.com/embed/dJZeAAs2V2c'
    ],
    [
        'title'=>'How To Master 5 Basic Cooking Skills | Gordon Ramsay',
        'desc'=>'We haveve compiled five previous videos into one, helping you to master your basic skills in the kitchen. ',
        'video'=>'https://www.youtube.com/embed/ZJy1ajvMU1k'
    ]
];
?>

<?php include("headerindex.php"); ?>


<div class="container">
    <h1>Welcome to FoodFusion</h1>
    <p>Connecting food lovers through recipes, cooking tips, and community stories.</p>

    <!-- Slideshow -->
    <div class="slideshow-container">
    <div class="mySlides fade">
        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1600&h=800&q=80" alt="Healthy Salad" />
        <div class="slide-content">
            <h3>Master the Art of Healthy Living</h3>
            <p>From vibrant seasonal salads to protein-packed bowls, fuel your body with recipes designed for energy and flavor.</p>
            <div class="joinButton">
                <button onclick="showJoinPopup()">Get Free Recipes</button>
            </div>
        </div>
    </div>

    <div class="mySlides fade">
    <img 
        src="https://images.unsplash.com/photo-1512152272829-e3139592d56f?auto=format&fit=crop&w=800&q=80" 
        alt="Korean Fried Chicken Bao"/> 

    <div class="slide-content">
        <h3>Cook Along With the Experts</h3>
        <p>Sharpen your skills in our live weekly workshops. Connect with top chefs and a community that shares your passion.</p>
        <div class="joinButton">
            <a href="/signup" class="btn-primary">Join the Workshop</a>
        </div>
    </div>
    </div>

    <div class="mySlides fade">
        <img src="https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=1600&h=800&q=80" alt="Gourmet Desserts" />
        <div class="slide-content">
            <h3>Every Meal Deserves a Grand Finale</h3>
            <p>Explore our curated collection of artisanal desserts, from classic French pastries to modern guilt-free treats.</p>
            <div class="joinButton">
                <button onclick="showJoinPopup()">View Sweet Collection</button>
            </div>
        </div>
    </div>
</div>

    <div class="dots">
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
    </div>

    <!-- Culinary Trends -->
    <h2 class="section-title">🍽️ Culinary Trends</h2>
    <div class="re-container">
        <?php while($row = $resultResources->fetch_assoc()) { ?>
            <div class="item1 trend-card">
                <h3 class="item-title"><?php echo $row['title']; ?></h3>
                <p class="item-text"><?php echo $row['description']; ?></p>
            </div>
        <?php } ?>
    </div>

    <!-- Featured Recipes -->
    <h2 class="section-title">👨‍🍳 Featured Recipes</h2>
    <div class="re-container">
        <?php while($row = $resultRecipes->fetch_assoc()) { ?>
            <div class="item1 recipe-card">
                <img src="<?php echo "image/".$row['image_url']; ?>" alt="Recipe Image">
                <h3 class="item-title"><?php echo $row['title']; ?></h3>
                <p class="item-info"><b>Category:</b> <?php echo $row['cuisine_type']; ?> | <b>Difficulty:</b> <?php echo $row['difficulty_level']; ?></p>
            </div>
        <?php } ?>
    </div>

    <!-- Upcoming Events -->
    <section id="carou">
    <h2 class="section-title">🎉 Upcoming Events</h2>
    <div class="re-container">
        <?php foreach($events as $ev) { ?>
            <div class="item1 event-card">
                <div class="video-container">
                    <iframe src="<?php echo htmlspecialchars($ev['video']); ?>" allowfullscreen></iframe>
                </div>
                <h3><?php echo htmlspecialchars($ev['title']); ?></h3>
                <p><?php echo htmlspecialchars($ev['desc']); ?></p>
            </div>
        <?php } ?>
    </div>
</section>
</div>

<!-- Join Us Popup -->
<div id="joinPopup">
    <div class="popup-content">
        <h3>Join FoodFusion</h3>

        <!-- Success / Error Messages -->
        <?php if(!empty($success_message)): ?>
            <p style="color:green; text-align:center;"><?php echo $success_message; ?></p>
        <?php elseif(!empty($error_message)): ?>
            <p style="color:red; text-align:center;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="#" method="POST">
            <input type="text" placeholder="First Name" name="fname" required />
            <input type="text" placeholder="Last Name" name="lname" required />
            <input type="email" placeholder="Email" name="email" required />
            <input type="password" placeholder="Password" name="pass" required />
            <div class="popup-buttons">
                <button type="submit" name="btnReg">Register</button>
                <button type="button" onclick="hideJoinPopup()">Close</button>
            </div>
        </form>
    </div>
</div>



<?php include("footer_1.php"); ?>

<script>
    // Slideshow
    let slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) { showSlides(slideIndex += n); }
    function currentSlide(n) { showSlides(slideIndex = n); }

    function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        if (n > slides.length) { slideIndex = 1; }
        if (n < 1) { slideIndex = slides.length; }
        for (i = 0; i < slides.length; i++) { slides[i].style.display = "none"; }
        for (i = 0; i < dots.length; i++) { dots[i].className = dots[i].className.replace(" active-dot", ""); }
        slides[slideIndex - 1].style.display = "block";
        dots[slideIndex - 1].className += " active-dot";
    }

    setInterval(function () { plusSlides(1); }, 5000);

    // Join popup
    function showJoinPopup() { document.getElementById("joinPopup").style.display = "flex"; }
    function hideJoinPopup() { document.getElementById("joinPopup").style.display = "none"; }

    // Active nav
    document.addEventListener("DOMContentLoaded", function () {
        const currentPage = window.location.pathname;
        const navLinks = document.querySelectorAll("nav a");
        navLinks.forEach((link) => link.classList.remove("active"));
        navLinks.forEach((link) => {
            if (currentPage.endsWith(link.getAttribute("href"))) link.classList.add("active");
        });
    });
</script>
</body>
</html>
