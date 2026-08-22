<?php
session_start();
include("dbconnect.php");

// Only allow logged-in users
if(!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$name  = $_SESSION['name'];

// Fetch latest 4 recipes
$resultRecipes = $connect->query("SELECT * FROM recipes LIMIT 3");

// Fetch latest 4 resources
$resultResources = $connect->query("SELECT * FROM resources LIMIT 3");

// Static events array (can later be dynamic from DB)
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
    ],
    [
        'title'=>'Gordon Ramsay Demonstrates How To French Trim A Rack Of Lamb | Season 8 Ep. 6 | MASTERCHEF',
        'desc'=>'The chefs watch in awe as Gordon Ramsay expertly demonstrates how to French Trim a rack of lamb.',
        'video'=>'https://www.youtube.com/embed/mcSugD-uNKM'
    ],
    [
        'title'=>'Gordon Ramsay\'s Guide To Steak',
        'desc'=>'Learn the different cuts of beef, and what to look for in a steak.',
        'video'=>'https://www.youtube.com/embed/uNT_AxXrUGs'
    ],
        [
        'title'=>'Important Cooking Skills With Gordon Ramsay',
        'desc'=>'Gordon Ramsay shows how to fillet a salmon into 10 equal pieces, remove all the meat from a lobster, fillet a pork steak from a loin plus some basic and important knife skills to use on peppers and herbs.',
        'video'=>'https://www.youtube.com/embed/If2rE7Sagyw'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FoodFusion - Home</title>
<link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<?php include("headeruser.php"); ?>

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
            
        </div>
    </div>

    <div class="mySlides fade">
        <img 
        src="https://images.unsplash.com/photo-1512152272829-e3139592d56f?auto=format&fit=crop&w=800&q=80" 
        alt="Korean Fried Chicken Bao"/>
        <div class="slide-content">
            <h3>Cook Along With the Experts</h3>
            <p>Sharpen your skills in our live weekly workshops. Connect with top chefs and a community that shares your passion.</p>
            
        </div>
    </div>

    <div class="mySlides fade">
        <img src="https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=1600&h=800&q=80" alt="Gourmet Desserts" />
        <div class="slide-content">
            <h3>Every Meal Deserves a Grand Finale</h3>
            <p>Explore our curated collection of artisanal desserts, from classic French pastries to modern guilt-free treats.</p>
           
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


<?php include("footer.php"); ?>

<!-- SLIDESHOW SCRIPT -->
<script>
let slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n){ showSlides(slideIndex += n); }
function currentSlide(n){ showSlides(slideIndex = n); }

function showSlides(n){
    let i;
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    if(n > slides.length){ slideIndex = 1; }
    if(n < 1){ slideIndex = slides.length; }
    for(i=0; i<slides.length; i++){ slides[i].style.display = "none"; }
    for(i=0; i<dots.length; i++){ dots[i].className = dots[i].className.replace(" active-dot",""); }
    slides[slideIndex-1].style.display = "block";
    dots[slideIndex-1].className += " active-dot";
}

// Auto-slide every 5 seconds
setInterval(()=>plusSlides(1),5000);
</script>

</body>
</html>
