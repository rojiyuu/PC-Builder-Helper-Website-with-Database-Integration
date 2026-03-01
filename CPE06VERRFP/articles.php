<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles - PC Crafts</title>
    <!-- Link To CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <!-- BoxIcons -->
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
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
    <!-- Heading -->
     <br><br><br><br>
<h2 class="heading">Articles</h2>
<!-- Post Filter -->
<div class="post-filter container">
    <span class="filter-item active-filter" data-filter='all'>All</span>
    <span class="filter-item" data-filter='design'>PC Building Guides</span>
    <span class="filter-item" data-filter='tech'>Trending Tech & Comparisons</span>
    <span class="filter-item" data-filter='mobile'>Optimization & Upgrades</span>
</div>
<!-- Posts -->
<section class="post container">
    <!-- Post Box 1 -->
    <div class="post-box mobile">
        <img src="img/article-1.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Optimization</h2>
            <a href="article_detail.php?article=optimize-windows-11" class="post-title">
                Optimize Your Windows 11 for Gaming (2025)
            </a>
            <span class="post-date">01 Mar 2025</span>
            <p class="post-decription">Unlock better FPS and system response by adjusting these hidden settings in Windows 11. A complete guide for gamers wanting more from their hardware.</p>
            <div class="profile">
                <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                <span class="profile-name">Roji Yu</span>
            </div>
        </div>
    </div>
    <!-- Post Box 2 -->
    <div class="post-box tech">
        <img src="img/article-2.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Tech</h2>
            <a href="article_detail.php?article=rtx4060-vs-rx7600" class="post-title">
                RTX 4060 vs RX 7600: Best Budget GPU 2025?
            </a>
            <span class="post-date">08 Mar 2025</span>
            <p class="post-decription">Battle of the budget GPUs: Find out which card offers better performance per dollar in modern games like Starfield and Cyberpunk 2077.</p>
            <div class="profile">
                <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                <span class="profile-name">Kyrie Irving</span>
            </div>
        </div>
    </div>
    <!-- Post Box 3 -->
    <div class="post-box mobile">
        <img src="img/article-3.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Optimization</h2>
            <a href="article_detail.php?article=speed-up-old-laptop" class="post-title">
                Speed Up Your Old Laptop for Gaming & Streaming
            </a>
            <span class="post-date">12 Mar 2025</span>
            <p class="post-decription">Turn your old laptop into a capable gaming and streaming device with these upgrade and tweak suggestions that won’t break the bank.</p>
            <div class="profile">
                <img src="img/profile3.jpg" alt="" class="profile-img">
                <span class="profile-name">Kyrie Irving</span>
            </div>
        </div>
    </div>
    <!-- Post Box 4 -->
    <div class="post-box design">
        <img src="img/article-4.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Design</h2>
            <a href="article_detail.php?article=rgb-vs-clean-setup" class="post-title">
                RGB or Not? Designing a Clean Setup in 2025
            </a>
            <span class="post-date">15 Mar 2025</span>
            <p class="post-decription">Want a minimalist setup that still looks futuristic? Here's how to design your PC station with or without RGB flair.</p>
            <div class="profile">
                <img src="img/profile4.jpg" alt="" class="profile-img">
                <span class="profile-name">Kyrie Irving</span>
            </div>
        </div>
    </div>
    <!-- Post Box 5 -->
    <div class="post-box tech">
        <img src="img/article-5.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Tech</h2>
            <a href="article_detail.php?article=ddr4-vs-ddr5" class="post-title">
                DDR4 vs DDR5: Which RAM Should You Buy?
            </a>
            <span class="post-date">18 Mar 2025</span>
            <p class="post-decription">Confused between DDR4 and DDR5? We test performance, compatibility, and real-world gains to help you decide your next RAM upgrade.</p>
            <div class="profile">
                <img src="img/profile5.jpg" alt="" class="profile-img">
                <span class="profile-name">Roji Yu</span>
            </div>
        </div>
    </div>
    <!-- Post Box 6 -->
    <div class="post-box mobile">
        <img src="img/article-6.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Tech</h2>
            <a href="article_detail.php?article=external-gpus" class="post-title">
                External GPUs in 2025: Are They Worth It?
            </a>
            <span class="post-date">21 Mar 2025</span>
            <p class="post-decription">We explore the pros and cons of eGPUs for laptops. Performance, compatibility, and value—everything you need to know before buying.</p>
            <div class="profile">
                <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                <span class="profile-name">Roji Yu</span>
            </div>
        </div>
    </div>
    <!-- Post Box 7 -->
    <div class="post-box design">
        <img src="img/article-7.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Tech</h2>
            <a href="article_detail.php?article=silent-build" class="post-title">
                The Silent Build: Noise-Free PC Setup Ideas
            </a>
            <span class="post-date">23 Mar 2025</span>
            <p class="post-decription">A guide for those who value peace—how to choose fans, cases, and components for a whisper-quiet computing experience.</p>
            <div class="profile">
                <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                <span class="profile-name">Roji Yu</span>
            </div>
        </div>
    </div>
    <!-- Post Box 8 -->
    <div class="post-box tech">
        <img src="img/article-8.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Tech</h2>
            <a href="article_detail.php?article=10-must-have-apps" class="post-title">
                10 Must-Have Apps for PC Gamers in 2025
            </a>
            <span class="post-date">25 Mar 2025</span>
            <p class="post-decription">Whether you're monitoring temps or boosting frames, these essential apps are tools every gamer should install this year.</p>
            <div class="profile">
                <img src="img/profile8.jpg" alt="" class="profile-img">
                <span class="profile-name">Roji Yu</span>
            </div>
        </div>
    </div>
    <!-- Post Box 9 -->
    <div class="post-box design">
        <img src="img/article-9.jpeg" alt="" class="post-img">
        <div class="post-text-content">
            <h2 class="category">Tech</h2>
            <a href="article_detail.php?article=best-desk-accessories" class="post-title">
                Best Desk Accessories for Gamers (Budget-Friendly)
            </a>
            <span class="post-date">27 Mar 2025</span>
            <p class="post-decription">From cable organizers to RGB stands, we list affordable desk accessories that level up both function and aesthetics for your gaming setup.</p>
            <div class="profile">
                <img src="https://placehold.co/40x40/cccccc/ffffff?text=PC" alt="Author" class="profile-img">
                <span class="profile-name">Roji Yu</span>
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
    
    <!-- Inline JavaScript for filtering and navigation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Articles Filtering Logic ---
            const filterItems = document.querySelectorAll('.filter-item');
            const postBoxes = document.querySelectorAll('.post-box');

            filterItems.forEach(item => {
                item.addEventListener('click', () => {
                    filterItems.forEach(filter => {
                        filter.classList.remove('active-filter');
                    });
                    item.classList.add('active-filter');

                    const selectedFilter = item.dataset.filter;

                    postBoxes.forEach(post => {
                        if (selectedFilter === 'all') {
                            post.style.display = 'block'; // Or 'flex' or 'grid' if your CSS layout uses it
                        } else {
                            if (post.classList.contains(selectedFilter)) {
                                post.style.display = 'block'; // Show the post
                            } else {
                                post.style.display = 'none';
                            }
                        }
                    });
                });
            });

            // Trigger the 'all' filter on page load
            const allFilter = document.querySelector('.filter-item[data-filter="all"]');
            if (allFilter) {
                allFilter.click();
            }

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
