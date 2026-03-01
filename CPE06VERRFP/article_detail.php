<?php
session_start();

// --- Dummy Data for ALL Articles ---
$all_articles_data = [
    'optimize-windows-11' => [
        'title' => 'Optimize Your Windows 11 for Gaming (2025)',
        'tagline' => 'Unlock better FPS and system response by adjusting these hidden settings in Windows 11.',
        'author' => 'Roji Yu',
        'date' => '01 Mar 2025',
        'main_image' => 'img/article-1.jpeg',
        'content_sections' => [
            [
                'heading' => 'Introduction to Optimization',
                'paragraph' => 'Windows 11, while visually appealing, can sometimes have background processes and settings that hinder gaming performance. This guide focuses on identifying and tweaking those elements to give you a noticeable boost in frames per second (FPS) and overall system responsiveness. Whether you\'re a casual gamer or an esports enthusiast, optimizing your OS is a crucial step to getting the most out of your hardware.'
            ],
            [
                'heading' => 'Power Plan Adjustments',
                'paragraph' => 'One of the quickest wins for gaming performance is adjusting your power plan. By default, Windows 11 might be set to a "Balanced" plan, which conserves energy but limits CPU and GPU power. Switching to "High Performance" or "Ultimate Performance" will ensure your components run at their maximum potential during gaming sessions.',
            ],
            [
                'heading' => 'Disabling Unnecessary Background Apps',
                'paragraph' => 'Many pre-installed or silently running applications can consume valuable CPU cycles and RAM. We\'ll walk through how to identify and disable these background apps via Task Manager and Privacy settings, freeing up resources specifically for your games.',
            ],
            [
                'heading' => 'Game Mode and Graphics Settings',
                'paragraph' => 'Windows 11 includes a "Game Mode" designed to prioritize gaming. While sometimes controversial, ensuring it\'s correctly configured, along with optimizing individual game graphics settings within Windows, can make a difference. We\'ll explore how to set preferred GPU for specific applications and ensure your drivers are up to date.',
            ],
        ],
        'external_links' => [
            ['label' => 'How to Optimize Windows 11 for Gaming (2025)', 'url' => 'https://www.youtube.com/watch?v=rBMvowAqGLE'],
            ['label' => 'Change These SETTINGS to OPTIMIZE Windows 10/11 for GAMING & Performance', 'url' => 'https://www.youtube.com/watch?v=Q_jNtG3AoP8']
        ],
        'profile_img' => 'https://placehold.co/40x40/cccccc/ffffff?text=RY' // Placeholder for Roji Yu
    ],
    'rtx4060-vs-rx7600' => [
        'title' => 'RTX 4060 vs RX 7600: Best Budget GPU 2025?',
        'tagline' => 'Battle of the budget GPUs: Find out which card offers better performance per dollar in modern games.',
        'author' => 'Kyrie Irving',
        'date' => '08 Mar 2025',
        'main_image' => 'img/article-2.jpeg',
        'content_sections' => [
            [
                'heading' => 'The Budget GPU Landscape',
                'paragraph' => 'In 2025, the mid-range GPU market remains highly competitive, with NVIDIA\'s RTX 4060 and AMD\'s RX 7600 vying for the top spot for budget-conscious gamers. Both offer compelling features and performance, but which one truly delivers the best value for your hard-earned money?'
            ],
            [
                'heading' => 'Performance Benchmarks (1080p & 1440p)',
                'paragraph' => 'We put both cards through a rigorous series of benchmarks across popular AAA titles like Cyberpunk 2077, Starfield, and Valorant, as well as esports favorites. Our tests cover both 1080p and 1440p resolutions to give you a comprehensive understanding of their real-world gaming capabilities.',
            ],
            [
                'heading' => 'Feature Set Comparison (Ray Tracing, Upscaling)',
                'paragraph' => 'Beyond raw frame rates, features like Ray Tracing, DLSS (NVIDIA), and FSR (AMD) play a significant role. We deep-dive into how each card handles these advanced technologies and which one offers a better experience in terms of visual fidelity and performance scaling.',
            ],
        ],
        'external_links' => [
            ['label' => 'AMD RX 7600 vs RTX 4060 Gaming Test | 1080p and 1440p Benchmarks', 'url' => 'https://www.youtube.com/watch?v=6BF0B9M9dmY'],
            ['label' => 'RTX 5060 vs RTX 4060 vs RX 7600 vs ARC B580 Test in 20 Games', 'url' => 'https://www.youtube.com/watch?v=V1xRnEp1ckM']
        ],
        'profile_img' => 'https://placehold.co/40x40/cccccc/ffffff?text=KI' // Placeholder for Kyrie Irving
    ],
    'speed-up-old-laptop' => [
        'title' => 'Speed Up Your Old Laptop for Gaming & Streaming',
        'tagline' => 'Turn your old laptop into a capable gaming and streaming device with these upgrade and tweak suggestions that won’t break the bank.',
        'author' => 'Kyrie Irving',
        'date' => '12 Mar 2025',
        'main_image' => 'img/article-3.jpeg',
        'content_sections' => [
            [
                'heading' => 'Introduction: Breathing New Life into Old Tech',
                'paragraph' => 'Many people have older laptops gathering dust that still have potential. With a few smart upgrades and software tweaks, you can significantly improve their performance for light gaming, streaming, and everyday productivity without investing in a brand new machine. This guide will show you how.'
            ],
            [
                'heading' => 'Crucial Hardware Upgrades',
                'paragraph' => 'The two most impactful hardware upgrades for an old laptop are usually replacing the HDD with an SSD and increasing RAM. We\'ll guide you through identifying compatible parts and the steps for installation, even if you\'ve never opened a laptop before.',
            ],
            [
                'heading' => 'Software Optimizations for Gaming/Streaming',
                'paragraph' => 'Beyond hardware, software plays a huge role. We\'ll cover how to optimize Windows (similar to our desktop guide but with laptop specifics), manage startup programs, update drivers, and choose lightweight streaming software to minimize resource drain.',
            ],
        ],
        'external_links' => [
            ['label' => 'I Unlocked 10x Faster Windows Performance For GAMING! (Full Optimization Guide)', 'url' => 'https://www.youtube.com/watch?v=9PI7xf44sFE'],
            ['label' => 'The ONLY Windows PC OPTIMIZATION Guide You Will EVER Need In 2024', 'url' => 'https://www.youtube.com/watch?v=iBiNfa32AnE']
        ],
        'profile_img' => 'img/profile3.jpg'
    ],
    'rgb-vs-clean-setup' => [
        'title' => 'RGB or Not? Designing a Clean Setup in 2025',
        'tagline' => 'Want a minimalist setup that still looks futuristic? Here\'s how to design your PC station with or without RGB flair.',
        'author' => 'Kyrie Irving',
        'date' => '15 Mar 2025',
        'main_image' => 'img/article-4.jpeg',
        'content_sections' => [
            [
                'heading' => 'The Aesthetics of a PC Setup',
                'paragraph' => 'Your PC setup is more than just a collection of hardware; it\'s your personal space, a reflection of your style. In 2025, the debate between vibrant RGB lighting and sleek, minimalist designs continues. This article helps you navigate these choices to create a setup that\'s both functional and visually stunning.',
            ],
            [
                'heading' => 'Embracing the RGB Trend',
                'paragraph' => 'RGB lighting can transform your setup into a dynamic, immersive environment. We\'ll discuss tips for tasteful RGB implementation, from syncing components to creating custom lighting profiles that enhance your gaming or work mood without being overwhelming.',
            ],
            [
                'heading' => 'The Allure of a Clean, Minimalist Look',
                'paragraph' => 'For those who prefer understated elegance, a clean setup offers tranquility and focus. Learn about cable management techniques, choosing subtle materials, and incorporating indirect lighting to achieve a sophisticated, clutter-free aesthetic.',
            ],
        ],
        'external_links' => [
            ['label' => 'Ultimate Cable Management Tips for a Clean Gaming Setup (TikTok)', 'url' => 'https://www.tiktok.com/@g.film/video/7494341129375157526'],
            ['label' => 'Ultimate Cable Management Guide (2018) ~ How To Clean Up Your PC Setup!', 'url' => 'https://www.youtube.com/watch?v=c0qzTWsq_HQ']
        ],
        'profile_img' => 'img/profile4.jpg'
    ],
    'ddr4-vs-ddr5' => [
        'title' => 'DDR4 vs DDR5: Which RAM Should You Buy?',
        'tagline' => 'Confused between DDR4 and DDR5? We test performance, compatibility, and real-world gains to help you decide your next RAM upgrade.',
        'author' => 'Roji Yu',
        'date' => '18 Mar 2025',
        'main_image' => 'img/article-5.jpeg',
        'content_sections' => [
            [
                'heading' => 'The RAM Evolution',
                'paragraph' => 'RAM is a critical component for PC performance, and the transition from DDR4 to DDR5 marks a significant leap in memory technology. But does upgrading to DDR5 make sense for everyone in 2025? This article breaks down the key differences, performance gains, and compatibility considerations.',
            ],
            [
                'heading' => 'Performance Benchmarks Across Applications',
                'paragraph' => 'We put DDR4 and DDR5 memory kits through their paces in various scenarios, including gaming, video editing, and everyday multitasking. Discover how much of a real-world performance uplift DDR5 offers and where DDR4 still holds its own.',
            ],
            [
                'heading' => 'Compatibility and Cost Considerations',
                'paragraph' => 'DDR5 requires a compatible motherboard and CPU, which can add to the overall upgrade cost. We\'ll discuss how to check your system\'s compatibility and help you weigh the performance benefits against the investment required.',
            ],
        ],
        'external_links' => [
            ['label' => 'i5 12400F - DDR4 vs DDR5 Ram - 10 Games Tested', 'url' => 'https://m.youtube.com/watch?v=Ce74z8N6yas'],
            ['label' => 'DDR4 vs. DDR5, Gaming Performance (1080p, 1440p & 4K Benchmarks)', 'url' => 'https://www.youtube.com/watch?v=OYqpr4Xpg6I']
        ],
        'profile_img' => 'img/profile5.jpg'
    ],
    'external-gpus' => [
        'title' => 'External GPUs in 2025: Are They Worth It?',
        'tagline' => 'We explore the pros and cons of eGPUs for laptops. Performance, compatibility, and value—everything you need to know before buying.',
        'author' => 'Roji Yu',
        'date' => '21 Mar 2025',
        'main_image' => 'img/article-6.jpeg',
        'content_sections' => [
            [
                'heading' => 'The Promise of External Graphics',
                'paragraph' => 'External GPUs (eGPUs) offer an intriguing solution for laptop users looking to boost gaming or professional application performance without buying a new desktop. But how far has the technology come in 2025, and are they a viable investment?',
            ],
            [
                'heading' => 'Performance Gains and Bottlenecks',
                'paragraph' => 'While eGPUs can significantly improve graphical performance, they are not without limitations. We examine the real-world performance gains you can expect, potential bottlenecks (like Thunderbolt bandwidth), and scenarios where an eGPU truly shines.',
            ],
            [
                'heading' => 'Compatibility, Cost, and Setup',
                'paragraph' => 'Setting up an eGPU involves more than just plugging it in. We cover compatibility requirements (primarily Thunderbolt 3/4), the overall cost of the enclosure and GPU, and walk you through the setup process to get you up and running.',
            ],
        ],
        'external_links' => [
            ['label' => 'External GPUs Kinda Suck (But This One Doesn\'t)', 'url' => 'https://www.youtube.com/watch?v=wsmFcbWMCDU']
        ],
        'profile_img' => 'https://placehold.co/40x40/cccccc/ffffff?text=RY'
    ],
    'silent-build' => [
        'title' => 'The Silent Build: Noise-Free PC Setup Ideas',
        'tagline' => 'A guide for those who value peace—how to choose fans, cases, and components for a whisper-quiet computing experience.',
        'author' => 'Roji Yu',
        'date' => '23 Mar 2025',
        'main_image' => 'img/article-7.jpeg',
        'content_sections' => [
            [
                'heading' => 'The Quest for Quiet',
                'paragraph' => 'A noisy PC can be a major distraction, especially during intense gaming sessions or focused focused work. Building a silent PC is entirely possible with the right component choices and careful assembly. This guide explores the key areas to focus on for a whisper-quiet computing experience.',
            ],
            [
                'heading' => 'Choosing Quiet Components',
                'paragraph' => 'From low-RPM fans and efficient CPU coolers to fanless power supplies and silent hard drives (or SSDs!), every component contributes to the overall noise level. We provide recommendations for the quietest parts without sacrificing performance.',
            ],
            [
                'heading' => 'Case Selection and Noise Dampening',
                'paragraph' => 'The PC case plays a crucial role in containing noise. We look at cases designed with sound-dampening materials and optimal airflow to keep temperatures low and noise levels minimal. Tips on cable management for better airflow are also included.',
            ],
        ],
        'external_links' => [
            ['label' => 'How To Build A Silent PC', 'url' => 'https://m.youtube.com/watch?v=LFmXfcy1pJc'],
            ['label' => 'How to Build a Silent Creator or Gaming PC', 'url' => 'https://www.youtube.com/watch?v=8XjVmPnIu1g']
        ],
        'profile_img' => 'https://placehold.co/40x40/cccccc/ffffff?text=RY'
    ],
    '10-must-have-apps' => [
        'title' => '10 Must-Have Apps for PC Gamers in 2025',
        'tagline' => 'Whether you\'re monitoring temps or boosting frames, these essential apps are tools every gamer should install this year.',
        'author' => 'Roji Yu',
        'date' => '25 Mar 2025',
        'main_image' => 'img/article-8.jpeg',
        'content_sections' => [
            [
                'heading' => 'Enhancing Your Gaming Experience',
                'paragraph' => 'Beyond your hardware, the right software can significantly enhance your PC gaming experience. From performance monitoring to communication and customization, these 10 applications are essential tools for any serious PC gamer in 2025.',
            ],
            [
                'heading' => 'Performance Monitoring & Overlays',
                'paragraph' => 'Keep an eye on your FPS, CPU/GPU temperatures, and usage with tools like MSI Afterburner and RTSS. Understanding your system\'s performance in real-time is key to troubleshooting and optimization.',
            ],
            [
                'heading' => 'Communication & Social Apps',
                'paragraph' => 'Stay connected with your teammates and gaming communities. We highlight essential communication platforms that integrate seamlessly with your gaming sessions.',
            ],
            [
                'heading' => 'Game Launchers & Libraries',
                'paragraph' => 'Manage your game collection across various platforms. We cover launchers that offer convenience and additional features for gamers.',
            ],
        ],
        'external_links' => [
            ['label' => '4 MUST-HAVE APPS for Your PC!!', 'url' => 'https://www.youtube.com/watch?v=zMvxfrW927g'],
            ['label' => '15 gaming pc MUST HAVE programs to have a cleaner desktop', 'url' => 'https://www.youtube.com/watch?v=piSp2zlc6Cs']
        ],
        'profile_img' => 'img/profile8.jpg'
    ],
    'best-desk-accessories' => [
        'title' => 'Best Desk Accessories for Gamers (Budget-Friendly)',
        'tagline' => 'From cable organizers to RGB stands, we list affordable desk accessories that level up both function and aesthetics for your gaming setup.',
        'author' => 'Roji Yu',
        'date' => '27 Mar 2025',
        'main_image' => 'img/article-9.jpeg',
        'content_sections' => [
            [
                'heading' => 'The Perfect Gaming Environment',
                'paragraph' => 'A well-equipped gaming desk goes beyond just the PC itself. The right accessories can improve ergonomics, declutter your space, and even add a touch of personal flair without costing a fortune. Here are our top budget-friendly picks for 2025.',
            ],
            [
                'heading' => 'Cable Management Solutions',
                'paragraph' => 'Tangled cables are an eyesore and a hazard. Discover affordable cable management tools like velcro ties, cable sleeves, and under-desk trays that will transform your setup into a clean, organized battle station.',
            ],
            [
                'heading' => 'Ergonomic Enhancements',
                'paragraph' => 'Comfort is key for long gaming sessions. We suggest budget-friendly ergonomic accessories like monitor risers, wrist rests, and footrests that can significantly improve your posture and reduce strain.',
            ],
            [
                'heading' => 'Aesthetic Touches & Gadgets',
                'paragraph' => 'Add personality and convenience with accessories like headphone stands, RGB light strips (tastefully applied!), and USB hubs. These small additions can make a big difference in both looks and functionality.',
            ],
        ],
        'external_links' => [
            ['label' => 'Best Gaming Setup Accessories Under $20! Top 5 Budget Gaming Gear', 'url' => 'https://www.youtube.com/watch?v=qhAELVWodgU'],
            ['label' => '6 Desk Setup Accessories that are CHEAP and Useful!', 'url' => 'https://www.youtube.com/watch?v=t4-HGXxtbW0']
        ],
        'profile_img' => 'https://placehold.co/40x40/cccccc/ffffff?text=RY'
    ],
];

$article_id = $_GET['article'] ?? 'optimize-windows-11'; 
$article_data = $all_articles_data[$article_id] ?? null;

if (empty($article_data)) {
    // Redirect to a 404 page listing if article not found
    header('Location: articles.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article_data['title']); ?> - PC Crafts</title>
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

    <!-- Article Detail Section -->
    <section class="article-detail-section container">
        <a href="articles.php" class="back-to-articles"><i class='bx bx-arrow-back'></i> Back to All Articles</a>

        <h1 class="article-title"><?php echo htmlspecialchars($article_data['title']); ?></h1>
        <p class="article-tagline"><?php echo htmlspecialchars($article_data['tagline']); ?></p>

        <div class="article-meta">
            <img src="<?php echo htmlspecialchars($article_data['profile_img']); ?>" alt="<?php echo htmlspecialchars($article_data['author']); ?>" class="profile-img">
            <span class="author-name"><?php echo htmlspecialchars($article_data['author']); ?></span>
            <span>|</span>
            <span class="article-date"><?php echo htmlspecialchars($article_data['date']); ?></span>
        </div>

        <div class="article-hero-image">
            <img src="<?php echo htmlspecialchars($article_data['main_image']); ?>" alt="<?php echo htmlspecialchars($article_data['title']); ?>">
        </div>

        <div class="article-content">
            <?php foreach ($article_data['content_sections'] as $section): ?>
                <h3><?php echo htmlspecialchars($section['heading']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($section['paragraph'])); ?></p>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($article_data['external_links'])): ?>
            <div class="external-links">
                <h3>Related Tutorials & Resources</h3>
                <ul>
                    <?php foreach ($article_data['external_links'] as $link): ?>
                        <li><a href="<?php echo htmlspecialchars($link['url']); ?>" target="_blank" rel="noopener noreferrer"><i class='bx bxl-youtube'></i> <?php echo htmlspecialchars($link['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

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

    <!-- Main JavaScript (if using external, otherwise place inline here as before) -->
    <script src="js/main.js"></script>
    <script>
        // --- Navigation Bar and Dropdown Logic (Copied from articles.php for consistency) ---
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
