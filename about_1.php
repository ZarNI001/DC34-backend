<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>About Us - FoodFusion</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
 
  <body>
    <?php include("headerindex.php"); ?>

<div class="about-hero">
    <div class="container">
        <h1>About FoodFusion</h1>
        <p class="hero-subtitle">Cultivating creativity, one kitchen at a time.</p>
    </div>
</div>

<div class="container main-content">
    <section class="story-section">
        <div class="story-text">
            <h2>Our Story</h2>
            <p>FoodFusion was born in 2015 from a simple idea: <strong>food brings people together.</strong> What started as a small blog sharing family recipes has grown into a global sanctuary for food lovers. We believe every recipe tells a story, and every meal creates a memory.</p>
        </div>
        <div class="story-image">
    <img 
        src="https://images.unsplash.com/photo-1512152272829-e3139592d56f?auto=format&fit=crop&w=800&q=80" 
        alt="Korean Fried Chicken Bao"/> 
        </div>
    </section>

    <div class="values-grid">
        <div class="value-card">
            <i class="fas fa-bullseye"></i>
            <h3>Our Mission</h3>
            <p>To make cooking accessible and enjoyable for everyone, uncovering the chef inside every home cook.</p>
        </div>
        <div class="value-card">
            <i class="fas fa-heart"></i>
            <h3>Our Philosophy</h3>
            <p>Cooking is love made visible. We focus on sustainable, sharing-centered community experiences.</p>
        </div>
        <div class="value-card">
            <i class="fas fa-globe"></i>
            <h3>Global Cuisine</h3>
            <p>Exploring flavors from every corner of the world to celebrate cultural traditions through food.</p>
        </div>
    </div>

    <h2 class="section-title center">The Faces Behind the Flavors</h2>
<div class="team-grid">
    <div class="team-card">
        <div class="member-img">
            <img src="https://images.unsplash.com/photo-1581299894007-aaa50297cf16?auto=format&fit=crop&w=400&h=400&q=80" alt="Maria Lopez">
        </div>
        <h4>Maria Lopez</h4>
        <span>Founder & Head Chef</span>
    </div>

    <div class="team-card">
        <div class="member-img">
            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=400&h=400&q=80" alt="John Smith">
        </div>
        <h4>John Smith</h4>
        <span>Content Director</span>
    </div>

    <div class="team-card">
        <div class="member-img">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&h=400&q=80" alt="Sophia Chen">
        </div>
        <h4>Sophia Chen</h4>
        <span>Community Manager</span>
    </div>

    <div class="team-card">
        <div class="member-img">
            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=400&h=400&q=80" alt="Emma Wilson">
        </div>
        <h4>Emma Wilson</h4>
        <span>Food Photographer</span>
    </div>
</div>

    <div class="cta-banner">
        <h2>Join 1 Million+ Home Cooks</h2>
        <p>Share your creations and connect with fellow food enthusiasts today.</p>
        <button class="btn-primary" onclick="location.href='login.php'">Join FoodFusion Today</button>
    </div>
</div>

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
