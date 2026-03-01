<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Builds - PC Crafts</title>
    <!-- Link To CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <!-- BoxIcons -->
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <!-- Fav Icon -->
    <link rel="shortcut icon" href="img/fav-icon.png" type="image/x-icon" />

    <style>
     

    </style>
</head>
<body>
    <!-- Header -->
    <header>
      <!-- Nav -->
      <div class="nav container">
        <!-- Logo -->
        <a href="home.php" class="logo"> PC <span>Crafts</span> </a>

       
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

    <h2 class="heading">Explore our latest PC Builds</h2>

    <section class="games container" id="games">
        <br><br>
        <div class="games-content">
            <!-- Box 1: High-End Workstation -->
            <div class="game-box">
                <img src="img/game-6.webp" alt="High-End Workstation" class="game-box-img">
                <div class="game-text">
                    <h2 class="build-category">Workstation Build</h2> <!-- Added category element -->
                    <a href="build_detail.php?build=workstation" class="game-box-title">High-End Workstation</a> <!-- Link with title -->
                    <h3 class="game-price">Price <span>₱150,000+</span></h3>
                    <p>Unleash maximum power for demanding professional tasks. Seamless multitasking for 3D rendering, video editing, and simulations. Top-tier components for stability and performance.</p>
                    <div class="profile"> <!-- Added profile section -->
                        <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                        <span class="profile-name">PC Crafts Team</span>
                    </div>
                    <a href="build_detail.php?build=workstation" class="game-btn">View Specifications</a>
                </div>
            </div>

            <!-- Box 2: Gaming PC -->
            <div class="game-box">
                <img src="img/game-1.jpg" alt="Gaming PC" class="game-box-img">
                <div class="game-text">
                    <h2 class="build-category">Gaming Build</h2>
                    <a href="build_detail.php?build=gaming-pc" class="game-box-title">Gaming PC</a>
                    <h3 class="game-price">Price <span>₱100,000</span></h3>
                    <p>High FPS and resolution for AAA titles and competitive gaming. Exceptional performance and visual fidelity.</p>
                    <div class="profile">
                        <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                        <span class="profile-name">PC Crafts Team</span>
                    </div>
                    <a href="build_detail.php?build=gaming-pc" class="game-btn">View Specifications</a>
                </div>
            </div>

            <!-- Box 3: Streaming Build -->
            <div class="game-box">
                <img src="img/game-3.jpg" alt="Streaming Build" class="game-box-img">
                <div class="game-text">
                    <h2 class="build-category">Streaming Build</h2>
                    <a href="build_detail.php?build=streaming" class="game-box-title">Streaming Build</a>
                    <h3 class="game-price">Price <span>₱150,000</span></h3>
                    <p>Simultaneous streaming and gaming without frame drops. Encoder-ready for professional-quality broadcasts.</p>
                    <div class="profile">
                        <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                        <span class="profile-name">PC Crafts Team</span>
                    </div>
                    <a href="build_detail.php?build=streaming" class="game-btn">View Specifications</a>
                </div>
            </div>

            <!-- Box 4: Editing Rig -->
            <div class="game-box">
                <img src="img/game-2.jpg" alt="Editing Rig" class="game-box-img">
                <div class="game-text">
                    <h2 class="build-category">Editing Build</h2>
                    <a href="build_detail.php?build=editing-rig" class="game-box-title">Editing Rig</a>
                    <h3 class="game-price">Price <span>₱60,000</span></h3>
                    <p>Optimized for fast rendering and smooth multitasking with Adobe Creative Suite and other professional software.</p>
                    <div class="profile">
                        <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                        <span class="profile-name">PC Crafts Team</span>
                    </div>
                    <a href="build_detail.php?build=editing-rig" class="game-btn">View Specifications</a>
                </div>
            </div>

            <!-- Box 5: Budget Gaming PC -->
            <div class="game-box">
                <img src="img/game-5.webp" alt="Budget Gaming PC" class="game-box-img">
                <div class="game-text">
                    <h2 class="build-category">Budget Gaming</h2>
                    <a href="build_detail.php?build=budget-gaming" class="game-box-title">Budget Gaming PC</a>
                    <h3 class="game-price">Price <span>₱50,000 - ₱70,000</span></h3>
                    <p>1080p gaming at medium-high settings. Balances performance and affordability for smooth gameplay.</p>
                    <div class="profile">
                        <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                        <span class="profile-name">PC Crafts Team</span>
                    </div>
                    <a href="build_detail.php?build=budget-gaming" class="game-btn">View Specifications</a>
                </div>
            </div>

            <!-- Box 6: Office & Productivity PC -->
            <div class="game-box">
                <img src="img/game-6.webp" alt="Office & Productivity PC" class="game-box-img">
                <div class="game-text">
                    <h2 class="build-category">Office Build</h2>
                    <a href="build_detail.php?build=office-productivity" class="game-box-title">Office & Productivity PC</a>
                    <h3 class="game-price">Price <span>₱30,000</span></h3>
                    <p>Quiet and efficient for multitasking, web browsing, and document work.</p>
                    <div class="profile">
                        <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                        <span class="profile-name">PC Crafts Team</span>
                    </div>
                    <a href="build_detail.php?build=office-productivity" class="game-btn">View Specifications</a>
                </div>
            </div>
        </div>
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

    <!-- Inline JavaScript for navigation and dropdown -->
    <script src="main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
