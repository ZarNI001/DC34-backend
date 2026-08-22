<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Contact Us - FoodFusion</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
  <body>
        <?php
    include('dbconnect.php');
    $message = "";

   if (isset($_POST['btnSend'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $msg = $_POST['message'];


    $sql = "INSERT INTO contact_messages (message_id, name, email, subject, message, created_at) VALUES (NULL, '$name', '$email', '$subject', '$msg', current_timestamp());";


      if ($connect->query($sql) === TRUE) {
        
        $message = "✅ Message sent successfully!";
      } else {
        $message = "❌ Error adding recipe: " . $connect->error;
      }
  }
?>
  <?php include("headerindex.php"); ?>

  <main>
    <h2>Contact Us</h2>

    <?php if ($message != ""): ?>
      <div class="success-message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form action="#" method="POST">
      <div class="form-grid">
        <div class="form-group full-width">
          <label>Your Name</label>
          <input type="text" name="name" placeholder="Enter your name" required />
        </div>

        <div class="form-group full-width">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" required />
        </div>

        <div class="form-group full-width">
          <label>Subject</label>
          <input type="text" name="subject" placeholder="Enter subject" />
        </div>

        <div class="form-group full-width">
          <label>Your Message</label>
          <textarea name="message" placeholder="Write your message..." rows="6" required></textarea>
        </div>

        <div class="form-group center full-width">
          <button type="submit" name="btnSend">Send Message</button>
        </div>
      </div>
    </form>
  </main>

<?php include("footer_1.php"); ?>
    <script>
      // Set active navigation based on current page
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
