<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - PC Crafts</title>
    <!-- Link To Main CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <!-- BoxIcons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <!-- Fav Icon -->
    <link rel="shortcut icon" href="img/fav-icon.png" type="image/x-icon" />
   
</head>
<body>
    <!-- Header -->
    <header>
      <!-- Nav -->
      <div class="nav container">
        <!-- Logo -->
        <a href="home.php" class="logo"> PC <span>Crafts</span> </a>

        <!-- Menu Icon for Mobile (Hamburger) -->
        <div class="menu-icon">
            <i class='bx bx-menu'></i>
        </div>

        <!-- Nav Links -->
        <div class="navbar">
          <li><a href="home.php" class="nav-link">Home</a></li>
          <li><a href="builds.php" class="nav-link">PC Builds</a></li>
          <li><a href="articles.php" class="nav-link">Articles</a></li>
          <li><a href="guides.php" class="nav-link">Guides</a></li>
        </div>
      </div>
    </header>

    <!-- About Us Section -->
    <section class="about-section container">
        <h1>About PC Crafts</h1>
        <p>Welcome to <strong>PC Crafts</strong>, your dedicated resource for everything related to personal computer builds. Founded in 2024, our mission is to demystify PC building, making it accessible and enjoyable for everyone, from absolute beginners to seasoned enthusiasts.</p>

        <p>We believe that building your own PC should be a rewarding experience, not a daunting task. That's why we provide comprehensive guides, insightful articles, and curated build recommendations to help you navigate the ever-evolving world of PC hardware.</p>

        <p>Our team is composed of passionate PC builders, gamers, and tech enthusiasts who are committed to providing accurate, up-to-date, and easy-to-understand information. We rigorously test components, explore new technologies, and share our collective knowledge to empower you to make informed decisions about your next build.</p>

        <p>At PC Crafts, we are committed to:</p>
        <ul>
            <li><span class="highlight">Empowering Users:</span> Providing clear, step-by-step guides for every stage of PC building.</li>
            <li><span class="highlight">Delivering Value:</span> Curating PC build recommendations that offer the best performance for various budgets and needs.</li>
            <li><span class="highlight">Staying Current:</span> Keeping you informed about the latest trends, technologies, and innovations in the PC hardware market through our articles.</li>
            <li><span class="highlight">Building Community:</span> Fostering a supportive environment where enthusiasts can learn, share, and connect.</li>
        </ul>

        <p>Thank you for choosing PC Crafts as your trusted guide. We look forward to helping you craft your perfect PC!</p>
    </section>

    <!-- Footer -->
    <footer class="footer container">
      <div class="footer-box">
        <a href="home.php" class="footer-logo">PC <span>Crafts</span></a>
        <p>Your guide to the right PC build for every purpose.</p>
        <div class="social">
          <a href="#"><i class='bx bxl-facebook'></i></a>
          <a href="#"><i class='bx bxl-youtube'></i></a>
        </div>
      </div>
      <div class="footer-box">
        <h2 class="footer-title">PC Builds</h2>
        <a href="builds.php">Gaming (₱100,000+)</a>
        <a href="builds.php">Editing (₱60,000+)</a>
        <a href="builds.php">Streaming (₱200,000+)</a>
        <a href="builds.php">Office & Study (₱20,000+)</a>
      </div>
      <div class="footer-box">
        <h2 class="footer-title">Company</h2>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact</a>
      </div>
    </footer>

    <!-- Copyright -->
    <div class="copyright container">
      <p>&#169; 2025 PC Crafts | All rights reserved</p>
    </div>

    <!-- Main JavaScript (for navigation) -->
    <script src="js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Navigation Bar and Dropdown Logic ---
            let loginBtn = document.querySelector(".login-btn");
            let dropLogin = document.querySelector(".drop-login");

            if (loginBtn && dropLogin) {
                loginBtn.onclick = () => {
                    dropLogin.classList.toggle("drop-login-open");
                };
            }

            let menu = document.querySelector(".menu-icon");
            let navbar = document.querySelector(".navbar");

            if (menu && navbar) {
                menu.onclick = () => {
                    menu.classList.toggle("move");
                    navbar.classList.toggle("open-menu");
                };
            }

            window.onscroll = () => {
                if (menu) menu.classList.remove("move");
                if (navbar) navbar.classList.remove("open-menu");
                if (dropLogin) dropLogin.classList.remove("drop-login-open");
            };

            let header = document.querySelector("header");
            if (header) {
                window.addEventListener("scroll", () => {
                    header.classList.toggle("shadow", window.scrollY > 0);
                });
            }
        });
    </script>
</body>
</html>
