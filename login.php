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
session_start();
include("dbconnect.php");

$message = "";

if (isset($_POST['btnLogin'])) {

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // Fetch user from DB
    $stmt = $connect->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Check lockout
        if ($user['failed_attempts'] >= 3 && $user['lockout_time'] != NULL) {
            $lockTime = strtotime($user['lockout_time']);
            if (time() - $lockTime < 300) { // 5 minutes lock
                $remaining = 300 - (time() - $lockTime);
                $message = "Account locked. Try again in ".ceil($remaining/60)." minute(s).";
            } else {
                // Reset failed attempts after lockout
                $stmt = $connect->prepare("UPDATE users SET failed_attempts=0, lockout_time=NULL WHERE email=?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $user['failed_attempts'] = 0;
            }
        }

        // If not locked, check password
        if ($message === "") {
            $passwordCorrect = false;

            if ($user['usertype'] == 1) {
                // Admin: plain text password
                if ($pass === $user['password_hash']) { // admin password stored plain
                    $passwordCorrect = true;
                }
            } else {
                // Regular user: hashed password
                if (password_verify($pass, $user['password_hash'])) {
                    $passwordCorrect = true;
                }
            }

            if ($passwordCorrect) {
                // Reset failed attempts
                $stmt = $connect->prepare("UPDATE users SET failed_attempts=0, lockout_time=NULL WHERE email=?");
                $stmt->bind_param("s", $email);
                $stmt->execute();

                // Set session
                $_SESSION['email'] = $email;
                $_SESSION['name']  = $user['first_name']." ".$user['last_name'];

                // Redirect based on usertype
                if ($user['usertype'] == 1) {
                    header("Location: admin.php");
                    exit();
                } else {
                    header("Location: home.php");
                    exit();
                }

            } else {
                // Wrong password
                $attempts = $user['failed_attempts'] + 1;
                if ($attempts >= 3) {
                    $stmt = $connect->prepare("UPDATE users SET failed_attempts=?, lockout_time=NOW() WHERE email=?");
                    $stmt->bind_param("is", $attempts, $email);
                    $stmt->execute();
                    $message = "Account locked for 5 minutes due to 3 failed attempts.";
                } else {
                    $stmt = $connect->prepare("UPDATE users SET failed_attempts=? WHERE email=?");
                    $stmt->bind_param("is", $attempts, $email);
                    $stmt->execute();
                    $message = "Invalid password. Attempt $attempts of 3.";
                }
            }
        }

    } else {
        $message = "Email not registered.";
    }
}
?>



  <?php include("headerindex.php"); ?>
  <main>
    <h2>Login</h2>

    <?php if ($message != ""): ?>
      <div class="success-message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form action="#" method="POST">
      <div class="form-grid">
        <div class="form-group full-width">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" required />
        </div>
        <div class="form-group full-width">
          <label>Your Password</label>
          <input type="password" name="password" placeholder="Enter your password" required />
        </div>

        <div class="form-group center full-width">
          <button type="submit" name="btnLogin">Login</button>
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
