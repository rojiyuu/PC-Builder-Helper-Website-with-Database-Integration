<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PC Crafts</title>
    <link rel="stylesheet" href="css/style.css" />
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <link rel="shortcut icon" href="img/fav-icon.png" type="image/x-icon" />
  </head>
  <body>
    <header>
      <div class="nav container">
        <a href="home.php" class="logo"> PC <span>Crafts</span> </a>

        <div class="navbar">
          <li><a href="home.php" class="nav-link">Home</a></li>
          <li><a href="builds.php" class="nav-link">PC Builds</a></li>
          <li><a href="articles.php" class="nav-link">Articles</a></li>
          <li><a href="guides.php" class="nav-link">Guides</a></li>

        

          <div class="nav-icons">
              <?php if (isset($_SESSION['id'])): // Check if user is logged in ?>
                  <a href="profiles.php" class="nav-link">
                      <i class='bx bxs-user-circle'></i> </a>
                  <a href="logout.php" class="nav-link">Logout</a>
              <?php else: // If not logged in ?>
                  <a href="login.html" class="nav-link">Login</a>
              <?php endif; ?>
          </div>

          <div class="menu-icon">
            <div class="line1"></div>
            <div class="line2"></div>
            <div class="line3"></div>
          </div>
        </div> </div> </header>

    <section class="hero-section">
        <div class="container">
            <div class="hero-text">
                <br><br><br><br><br>
                <h1 class="hero-headline">Build Your Dream PC</h1>
                <h2 class="hero-subheadline">High-Performance Builds for Gaming, Editing, and More</h2>
                <a href="builds.php" class="hero-button">See Builds</a>
            </div>
        </div>
    </section>
    <div class="swiper-pagination"></div>
    </section>
    <section class="services container" id="services">
        <h2 class="heading">Our Services</h2>
        <div class="services-content">
            <div class="ser-box">
                <i class='bx bx-cloud-drizzle' ></i>
                <h2 class="ser-box-title">Build Guides</h2>
                <p>Top builds for 1080p, 1440p, and 4K gaming. Get the best performance per dollar at every budget level.</p>
            </div>
            <div class="ser-box">
                <i class='bx bx-shield-quarter' ></i>
                <h2 class="ser-box-title">Productivity Builds</h2>
                <p>Perfect rigs for content creation, editing, 3D rendering, and more. Built to handle intensive workloads.</p>
            </div>
            <div class="ser-box">
                <i class='bx bxs-joystick' ></i>
                <h2 class="ser-box-title">Budget Builds</h2>
                <p>Powerful setups that don’t break the bank. We balance cost and performance for every user.</p>
            </div>
            <div class="ser-box">
                <i class='bx bx-support' ></i>
                <h2 class="ser-box-title">Component Reviews</h2>
                <p>Honest reviews of trending GPUs, CPUs, motherboards, and more. Check benchmarks, thermal tests, and price to performance analysis</p>
            </div>
            <div class="ser-box">
                <i class='bx bx-timer' ></i>
                <h2 class="ser-box-title">Tutorials & News</h2>
                <p>We link to the best tutorials from trusted tech creators. These step by step guides walk you through your first build and beyond.</p>
            </div>
            <div class="ser-box">
                <i class='bx bx-server' ></i>
                <h2 class="ser-box-title">Stay Updated</h2>
                <p>Stay updated on GPU launches, CPU benchmark leaks, new PC cases, and next-gen memory standards like DDR5 and PCIe 5.0.</p>
            </div>
        </div>
    </section>
    <section class="games container" id="games">
        <h2 class="heading">Build for your Purpose</h2>
        <div class="games-content">
                    <div class="game-box">
                        <img src="img/game-6.webp" alt="High-End Workstation" class="game-box-img">
                        <div class="game-text">
                            <h2 class="game-box-title">High-End Workstation</h2>
                            <h3 class="game-price">Price <span>₱150,000+</span></h3>
                            <p>Unleash maximum power for demanding professional tasks. Seamless multitasking for 3D rendering, video editing, and simulations. Top-tier components for stability and performance.</p>
                            <a href="#" class="game-btn">Get Started</a>
                        </div>
                    </div>

            <div class="game-box">
                <img src="img/game-1.jpg" alt="Gaming PC" class="game-box-img">
                <div class="game-text">
                    <h2 class="game-box-title">Gaming PC</h2>
                    <h3 class="game-price">Price <span>₱100,000</span></h3>
                    <p>High FPS and resolution for AAA titles and competitive gaming. Exceptional performance and visual fidelity.</p>
                    <a href="#" class="game-btn">View Specifications</a>
                </div>
            </div>

            <div class="game-box">
                <img src="img/game-3.jpg" alt="Streaming Build" class="game-box-img">
                <div class="game-text">
                    <h2 class="game-box-title">Streaming Build</h2>
                    <h3 class="game-price">Price <span>₱150,000</span></h3>
                    <p>Simultaneous streaming and gaming without frame drops. Encoder-ready for professional-quality broadcasts.</p>
                    <a href="#" class="game-btn">View Specifications</a>
                </div>
            </div>

            <div class="game-box">
                <img src="img/game-2.jpg" alt="Editing Rig" class="game-box-img">
                <div class="game-text">
                    <h2 class="game-box-title">Editing Rig</h2>
                    <h3 class="game-price">Price <span>₱60,000</span></h3>
                    <p>Optimized for fast rendering and smooth multitasking with Adobe Creative Suite and other professional software.</p>
                    <a href="#" class="game-btn">View Specifications</a>
                </div>
            </div>

            <div class="game-box">
                <img src="img/game-5.webp" alt="Budget Gaming PC" class="game-box-img">
                <div class="game-text">
                    <h2 class="game-box-title">Budget Gaming PC</h2>
                    <h3 class="game-price">Price <span>₱50,000 - ₱70,000</span></h3>
                    <p>1080p gaming at medium-high settings. Balances performance and affordability for smooth gameplay.</p>
                    <a href="#" class="game-btn">View Specifications</a>
                </div>
            </div>

            <div class="game-box">
                <img src="img/game-6.webp" alt="Office & Productivity PC" class="game-box-img">
                <div class="game-text">
                    <h2 class="game-box-title">Office & Productivity PC</h2>
                    <h3 class="game-price">Price <span>₱30,000</span></h3>
                    <p>Quiet and efficient for multitasking, web Browse, and document work.</p>
                    <a href="#" class="game-btn">View Specifications</a>
                </div>
            </div>
        </div>
    </section>
 <h2 class="heading">Articles</h2>
<div class="post-filter container">
    <span class="filter-item active-filter" data-filter='all'>All</span>
    <span class="filter-item" data-filter='design'>PC Building Guides</span>
    <span class="filter-item" data-filter='tech'>Trending Tech & Comparisons</span>
    <span class="filter-item" data-filter='mobile'>Optimization & Upgrades</span>
</div>
<section class="post container">
    <div class="post-box mobile">
        <img src="img/article-1.jpeg" alt="" class="post-img">
        <h2 class="category">Optimization</h2>
        <a href="article1.php" class="post-title">
            Optimize Your Windows 11 for Gaming (2025)
        </a>
        <span class="post-date">01 Mar 2025</span>
        <p class="post-decription">Unlock better FPS and system response by adjusting these hidden settings in Windows 11. A complete guide for gamers wanting more from their hardware.</p>
        <div class="profile">
            <img src="" alt="" class="profile-img">
            <span class="profile-name">Roji Yu</span>
        </div>
    </div>
    <div class="post-box tech">
        <img src="img/article-2.jpeg" alt="" class="post-img">
        <h2 class="category">Tech</h2>
        <a href="article2.php" class="post-title">
            RTX 4060 vs RX 7600: Best Budget GPU 2025?
        </a>
        <span class="post-date">08 Mar 2025</span>
        <p class="post-decription">Battle of the budget GPUs: Find out which card offers better performance per dollar in modern games like Starfield and Cyberpunk 2077.</p>
        <div class="profile">
            <img src="" alt="" class="profile-img">
            <span class="profile-name">Kyrie Irving</span>
        </div>
    </div>
    <div class="post-box mobile">
        <img src="img/article-3.jpeg" alt="" class="post-img">
        <h2 class="category">Mobile</h2>
        <a href="article3.php" class="post-title">
            Speed Up Your Old Laptop for Gaming & Streaming
        </a>
        <span class="post-date">12 Mar 2025</span>
        <p class="post-decription">Turn your old laptop into a capable gaming and streaming device with these upgrade and tweak suggestions that won’t break the bank.</p>
        <div class="profile">
            <img src="img/profile3.jpg" alt="" class="profile-img">
            <span class="profile-name">Kyrie Irving</span>
        </div>
    </div>
    <div class="post-box design">
        <img src="img/article-4.jpeg" alt="" class="post-img">
        <h2 class="category">Design</h2>
        <a href="article4.php" class="post-title">
            RGB or Not? Designing a Clean Setup in 2025
        </a>
        <span class="post-date">15 Mar 2025</span>
        <p class="post-decription">Want a minimalist setup that still looks futuristic? Here's how to design your PC station with or without RGB flair.</p>
        <div class="profile">
            <img src="img/profile4.jpg" alt="" class="profile-img">
            <span class="profile-name">Kyrie Irving</span>
        </div>
    </div>
    <div class="post-box tech">
        <img src="img/article-5.jpeg" alt="" class="post-img">
        <h2 class="category">Tech</h2>
        <a href="article5.php" class="post-title">
            DDR4 vs DDR5: Which RAM Should You Buy?
        </a>
        <span class="post-date">18 Mar 2025</span>
        <p class="post-decription">Confused between DDR4 and DDR5? We test performance, compatibility, and real-world gains to help you decide your next RAM upgrade.</p>
        <div class="profile">
            <img src="img/profile5.jpg" alt="" class="profile-img">
            <span class="profile-name">Roji Yu</span>
        </div>
    </div>
    <div class="post-box mobile">
        <img src="img/article-6.jpeg" alt="" class="post-img">
        <h2 class="category">Tech</h2>
        <a href="article6.php" class="post-title">
            External GPUs in 2025: Are They Worth It?
        </a>
        <span class="post-date">21 Mar 2025</span>
        <p class="post-decription">We explore the pros and cons of eGPUs for laptops. Performance, compatibility, and value—everything you need to know before buying.</p>
        <div class="profile">
            <img src="" alt="" class="profile-img">
            <span class="profile-name">Roji Yu</span>
        </div>
    </div>
    <div class="post-box design">
        <img src="img/article-7.jpeg" alt="" class="post-img">
        <h2 class="category">Tech</h2>
        <a href="article7.php" class="post-title">
            The Silent Build: Noise-Free PC Setup Ideas
        </a>
        <span class="post-date">23 Mar 2025</span>
        <p class="post-decription">A guide for those who value peace—how to choose fans, cases, and components for a whisper-quiet computing experience.</p>
        <div class="profile">
            <img src="" alt="" class="profile-img">
            <span class="profile-name">Roji Yu</span>
        </div>
    </div>
    <div class="post-box tech">
        <img src="img/article-8.jpeg" alt="" class="post-img">
        <h2 class="category">Tech</h2>
        <a href="article8.php" class="post-title">
            10 Must-Have Apps for PC Gamers in 2025
        </a>
        <span class="post-date">25 Mar 2025</span>
        <p class="post-decription">Whether you're monitoring temps or boosting frames, these essential apps are tools every gamer should install this year.</p>
        <div class="profile">
            <img src="img/profile8.jpg" alt="" class="profile-img">
            <span class="profile-name">Roji Yu</span>
        </div>
    </div>
    <div class="post-box design">
        <img src="img/article-9.jpeg" alt="" class="post-img">
        <h2 class="category">Tech</h2>
        <a href="article9.php" class="post-title">
            Best Desk Accessories for Gamers (Budget-Friendly)
        </a>
        <span class="post-date">27 Mar 2025</span>
        <p class="post-decription">From cable organizers to RGB stands, we list affordable desk accessories that level up both function and aesthetics for your gaming setup.</p>
        <div class="profile">
            <img src="" alt="" class="profile-img">
            <span class="profile-name">Roji Yu</span>
        </div>
    </div>
</section>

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

    <div class="copyright container">
      <p>&#169; 2025 PC Crafts | All rights reserved</p>
    </div>
    <script src="main.js"></script>
  </body>
</html>