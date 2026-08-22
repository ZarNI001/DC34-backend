<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Privacy & Cookie Policy - FoodFusion</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
<body class="privacy-body">
<?php include("headerindex.php"); ?>

<main class="privacy-main">
  <h2>Privacy & Cookie Policy</h2>

  <!-- Privacy Section -->
  <h3>Privacy Policy</h3>
  <p>
    At FoodFusion, your privacy is very important to us. This Privacy Policy
    outlines how we collect, use, and protect your personal information.
  </p>

  <h4>Information We Collect</h4>
  <ul>
    <li>Personal information you provide when registering or submitting content (name, email, etc.).</li>
    <li>Usage information such as pages visited, time spent, and interactions with our site.</li>
    <li>Cookies and tracking data to improve your browsing experience.</li>
  </ul>

  <h4>How We Use Your Information</h4>
  <ul>
    <li>To provide and improve our services and website.</li>
    <li>To communicate important updates or respond to inquiries.</li>
    <li>To personalize content and suggest recipes or resources relevant to you.</li>
  </ul>

  <h4>Data Protection</h4>
  <p>
    We implement industry-standard security measures to protect your data. 
    However, no method of transmission over the Internet is completely secure.
  </p>

  <h4>Third-Party Services</h4>
  <p>
    We may use trusted third-party services (like YouTube embeds or analytics) 
    which may collect your data according to their own privacy policies.
  </p>

  <!-- Cookies Section -->
  <h3>Cookie Policy</h3>
  <p>
    We use cookies to enhance user experience and track website usage. Cookies are small text files stored on your device by websites you visit.
  </p>

  <h4>How We Use Cookies</h4>
  <ul>
    <li>To improve website functionality and performance.</li>
    <li>To personalize content, such as recommended recipes or resources.</li>
    <li>To analyze website traffic and user behavior.</li>
    <li>To provide social media features and integrations.</li>
  </ul>

  <h4>Managing Cookies</h4>
  <p>
    You can control or delete cookies through your browser settings. Disabling some cookies may affect the functionality of certain features on our website.
  </p>

  <h4>Third-Party Cookies</h4>
  <p>
    We may use trusted third-party services, such as analytics or embedded videos, which may set their own cookies. These are subject to their own privacy policies.
  </p>

  <h4>Changes to This Policy</h4>
  <p>
    We may update this Privacy & Cookie Policy from time to time. Any changes will be posted on this page with an updated effective date.
  </p>

  <h4>Contact Us</h4>
  <p>
    For any questions regarding our policies, please contact us at 
    <a href="mailto:info@foodfusion.com">info@foodfusion.com</a>.
  </p>
</main>

<?php include("footer_1.php"); ?>

<script>
  // Set active navigation based on current page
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